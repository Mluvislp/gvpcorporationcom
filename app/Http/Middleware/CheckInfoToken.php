<?php

namespace App\Http\Middleware;

use App\Repositories\PaymentGateway\SiteConfigRepository;
use App\Services\MakePaymentService;
use App\Services\OrderService;
use App\Services\ShortenlinkService;
use App\Services\UserService;
use App\Traits\LoggerTrait;
use Closure;
use Firebase\JWT\JWT;
use Firebase\JWT\Key;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use Symfony\Component\HttpFoundation\Response;
use App\Traits\SiteTrait;

class CheckInfoToken
{
    private $orderService;
    private $makePaymentService;
    private $userService;
    private $siteConfigRepository;
    private $shortenlinkService;

    use SiteTrait, LoggerTrait;

    public function __construct(OrderService $orderService, MakePaymentService $makePaymentService, UserService $userService, SiteConfigRepository $siteConfigRepository, ShortenlinkService $shortenlinkService)
    {
        $this->orderService         = $orderService;
        $this->makePaymentService   = $makePaymentService;
        $this->userService          = $userService;
        $this->siteConfigRepository = $siteConfigRepository;
        $this->shortenlinkService   = $shortenlinkService;
    }
    /**
     * Handle an incoming request.
     *
     * @param \Illuminate\Http\Request $request
     * @param \Closure(\Illuminate\Http\Request): (\Illuminate\Http\Response|\Illuminate\Http\RedirectResponse)  $next
     * @return \Illuminate\Http\Response|\Illuminate\Http\RedirectResponse
     */
    public function handle(Request $request, Closure $next)
    {
        if(!$request->has('gvctoken') &&
           !$request->has('sftoken') &&
           !$request->has('paymentagaintoken')) {
            return redirect()->route('notfound');
        }

        if(empty($request->input('gvctoken')) &&
           empty($request->input('sftoken')) &&
           empty($request->input('paymentagaintoken'))) {
            return redirect()->route('notfound');
        }

        $gvcToken      = $request->input('gvctoken');
        $sfToken       = $request->input('sftoken');
        $payAgainToken = $request->input('paymentagaintoken');

        $secret_key = config('paymentjwt.app_key');

        if($gvcToken) {
            try {
                JWT::$leeway = 60;
                $decodeValue = JWT::decode($gvcToken, new Key($secret_key, 'HS256'));
                
                if (!propertyExistsMul($decodeValue, [ 'site_id', 'data', 'type', 'order_id', 'total' ])) {
                    return $this->redirect($decodeValue);
                }

                $type        = $decodeValue->type;
                switch ($type){
                    case config('generate.type_payment.apply') :
                        $checkExist = $this->orderService->checkOrderForToken($decodeValue->site_id, $decodeValue->order_id, $decodeValue->total);
                        $actionIfError = 'apply-visa?action=step1';
                        break;
                    case config('generate.type_payment.make_payment') :
                        $checkExist = $this->makePaymentService->checkPaymentForToken($decodeValue->site_id, $decodeValue->order_id, $decodeValue->total);
                        $actionIfError = 'make-payment';
                        break;
                    default:
                        $checkExist = false;
                        break;
                }

                if(!$checkExist){
                    return $this->redirect($decodeValue, $actionIfError);
                }

                if ($type == config('generate.type_payment.apply') && $decodeValue->site_id == 84) {
                    $localDomain = generateDomainName($decodeValue->site_id);
                    return redirect()->to($localDomain."/apply-visa?action=step1&message=txt_noti_payment");
                }

                return $next($request);
            } catch (\Exception $e){
                dd($e);
                $this->loggerMiddleWare([
                    'gvcToken'   => $gvcToken,
                    'message' => $e->getMessage(),
                    'line'    => $e->getLine(),
                    'trace'   => $e->getTraceAsString(),
                ]);
                return redirect()->route('notfound');
            }
        } else if($sfToken) {
            try {
                JWT::$leeway = 60;
                $decodeValue = JWT::decode($sfToken, new Key(config('paymentjwt.salesforce_jwt_key'), 'HS256'));

                if(isset($decodeValue->order) && $decodeValue->order == 'apply') {
                    $domain           = $decodeValue->domain;
                    $website_order_id = $decodeValue->website_order_id;
                    $site             = $this->siteConfigRepository->getSiteIdBySiteName($domain);
                    if(CheckSiteNextjs($site->site_id)) {
                        $decodeValue->site_id  = $site->site_id;
                        $decodeValue->order_id = $decodeValue->website_order_id;
                        $sessionFromSfToken = $this->orderService->generateSessionApplyNewSite($decodeValue);
                    } else {
                        $sessionFromSfToken = $this->orderService->generateSessionApply($site->site_id, $website_order_id);
                    }
                    $sessionFromSfToken['data']['data']['pay_by_sftoken'] = true;
                    if($sessionFromSfToken['status']) {
                        $getSiteInfo = $this->genSiteInfo($site->site_id);
                        $order = $this->orderService->findOrderById($getSiteInfo, $website_order_id);
                        $order->order_salesforce_token = $sfToken;
                        $order->save();
                    }
                } else if (isset($decodeValue->payment) && $decodeValue->payment == 'payment') {
                    $domain           = $decodeValue->domain;
                    $site             = $this->siteConfigRepository->getSiteIdBySiteName($domain);
                    $sessionFromSfToken = $this->makePaymentService->generateSessionMakePayment($site->site_id, $sfToken, $decodeValue);
                    $sessionFromSfToken['data']['data']['pay_by_sftoken'] = true;
                } else {
                    return redirect()->route('notfound');
                }
                $encodedAlg  = config('paymentjwt.encoded_alg');
                $appId       = config('paymentjwt.app_id');
                if($sessionFromSfToken['status']) {
                    $privateKey = config('paymentjwt.app_key');
                    $ext = JWT::encode($sessionFromSfToken['data'], $privateKey, $encodedAlg, $appId);
                    $endpoint = "payment?gvctoken=".$ext;
                    foreach ($_GET as $key => $item) {
                        if($key !== 'sftoken') {
                            $endpoint = $this->shortenlinkService->addParamToUrl($endpoint, $key, $item);
                        }
                    }
                    return redirect($endpoint);
                } else {
                    $localDomain = generateDomainName($site->site_id);
                    if(isset($decodeValue->order) && $decodeValue->order == 'apply') {
                        return redirect()->to($localDomain.'/apply-visa?action=step1&message='.base64_encode($sessionFromSfToken['message']));
                    } else {
                        return redirect()->to($localDomain.'/make-payment?message='.base64_encode($sessionFromSfToken['message']));
                    }
                }
            } catch (\Exception $e){
                dd($e);
                $this->loggerMiddleWare([
                    'sfToken'   => $sfToken,
                    'message' => $e->getMessage(),
                    'line'    => $e->getLine(),
                    'trace'   => $e->getTraceAsString(),
                ]);
                return redirect()->route('notfound');
            }
        } else if($payAgainToken) {
            try {
                JWT::$leeway = 60;
                $decodeValue = JWT::decode($payAgainToken, new Key($secret_key, 'HS256'));
                if (!propertyExistsMul($decodeValue, [ 'site_id', 'type', 'order_id' ])) {
                    return $this->redirect($decodeValue);
                }
                if(CheckSiteNextjs($decodeValue->site_id)) {
                    $sessionFromPayAgainToken = $this->orderService->generateSessionApplyNewSite($decodeValue);
                } else {
                    $sessionFromPayAgainToken = $this->orderService->generateSessionApply($decodeValue->site_id, $decodeValue->order_id);
                }
                $encodedAlg  = config('paymentjwt.encoded_alg');
                $appId       = config('paymentjwt.app_id');
                if($sessionFromPayAgainToken['status']) {
                    $privateKey = config('paymentjwt.app_key');
                    $ext = JWT::encode($sessionFromPayAgainToken['data'], $privateKey, $encodedAlg, $appId);
                    $endpoint = "payment?gvctoken=".$ext;
                    if($request->input('_gl')) {
                        $endpoint .= '&_gl=' . $request->input('_gl');
                    }
                    foreach ($_GET as $key => $item) {
                        if($key !== 'paymentagaintoken') {
                            $endpoint = $this->shortenlinkService->addParamToUrl($endpoint, $key, $item);
                        }
                    }
                    return redirect($endpoint);
                } else {
                    $localDomain = generateDomainName($decodeValue->site_id);
                    return redirect()->to($localDomain.'/apply-visa?action=step1&message='.base64_encode($sessionFromPayAgainToken['message']));
                }
            } catch (\Exception $e){
                dd($e);
                $this->loggerMiddleWare([
                    'payAgainToken'   => $payAgainToken,
                    'message' => $e->getMessage(),
                    'line'    => $e->getLine(),
                    'trace'   => $e->getTraceAsString(),
                ]);
                return redirect()->route('notfound');
            }
        }
    }

    public function redirect($decodeValue , $type = null){
        if(property_exists($decodeValue, 'iss')){
            if(!empty($type)){
                return redirect()->to($decodeValue->iss . '/' . $type);
            }
            return redirect()->to($decodeValue->iss);
        }else{
            return redirect()->route('notfound');
        }
    }
}
