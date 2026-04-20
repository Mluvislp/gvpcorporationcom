<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\VisaCorp\UserAds;
use App\Repositories\CommunicationChannelRepository;
use App\Repositories\UserAdsRepository;
use App\Services\CountryService;
use App\Services\MakePaymentService;
use App\Services\OrderService;
use App\Services\Payment\GatewayVisibilityResolver;
use App\Services\Payment\PaymentService;
use App\Services\PrivacyRightsService;
use App\Services\SiteConfigService;
use App\Traits\HttpTrait;
use App\Traits\JWTTokenTrait;
use App\Traits\MailTrait;
use App\Traits\SessionTrait;
use App\Traits\SiteTrait;
use App\Utils\GatewayKey;
use App\Utils\IpApi;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class PaymentController extends Controller
{
    use JWTTokenTrait, HttpTrait, MailTrait, SiteTrait, SessionTrait;

    private $gatewayPaypalDirectKey = GatewayKey::PAYPAL_DIRECT;

    private $paymentService;
    private $countryService;
    private $siteConfigService;
    private $makePaymentService;
    private $orderService;
    private $privacyRightsService;
    private $gatewayVisibilityResolver;

    public function __construct(PaymentService $paymentService, SiteConfigService $siteConfigService, CountryService $countryService, MakePaymentService $makePaymentService, OrderService $orderService, PrivacyRightsService $privacyRightsService, GatewayVisibilityResolver $gatewayVisibilityResolver)
    {
        $this->makePaymentService = $makePaymentService;
        $this->orderService       = $orderService;
        $this->paymentService    = $paymentService;
        $this->countryService    = $countryService;
        $this->siteConfigService = $siteConfigService;
        $this->privacyRightsService = $privacyRightsService;
        $this->gatewayVisibilityResolver = $gatewayVisibilityResolver;
    }

    public function index(){
        return redirect()->route('notfound');
    }

    public function payment(Request $request)
    {
        $userAgent = $request->userAgent();
        \Illuminate\Support\Facades\View::share('isMobile', preg_match("/(android|avantgo|blackberry|bolt|boost|cricket|docomo|fone|hiptop|mini|mobi|palm|phone|pie|tablet|up\.browser|up\.link|webos|wos)/i", $userAgent));
        $userBrowserInfo = $this->getBrowser();
        $gvcToken        = $request->input('gvctoken');
        $decodeValue     = $this->decode($gvcToken);

        $orderTotal   = $decodeValue['total'];
        $type = $decodeValue['type'];
        if($type == config('generate.type_payment.apply')){
            if($this->orderService->checkOrderIsAdmin($decodeValue['site_id'], $decodeValue['order_id'])){
                $orderTotal = 0.01;
            }
        }

        $localSiteUrl = $decodeValue['iss'];
        $localSiteUrl = config('generate.site_environment') == 'sandbox' ? ReturnUrlSiteSandbox($decodeValue['site_id']) : ReturnUrlSite($decodeValue['site_id']);

        $orderData               = [];
        $makepaymentData         = [];
        $urlLocalSite['urlHome'] = $localSiteUrl;
        $userGaClientId          = '';
        $getGateWayCondition     = [];

        $haveInsurance = false;
        $addMethodNameDetailPayPalSmartButtonsCard = true;
        $addMethodNameDetailAirwallexTazapayCard = true;
        
        $extraServiceData = data_get($decodeValue, 'data.visa_extra_service', false);
        if ($extraServiceData) {
            foreach ($extraServiceData as $extraService) {
                if (
                    isset($extraService['name']) &&
                    stripos($extraService['name'], 'insurance') !== false
                ) {
                    $haveInsurance = true;
                    break;
                }
            }
        }
        $insuranceFee = data_get($decodeValue, 'data.insurranceFee', 0);
        if($insuranceFee > 0){
            $haveInsurance = true;
        }

        $ipCountry = isset($_SERVER['HTTP_CF_IPCOUNTRY']) ? strtoupper((string)$_SERVER['HTTP_CF_IPCOUNTRY']) : '';
        $visibility = $this->gatewayVisibilityResolver->resolve([
            'site_id' => (int)$decodeValue['site_id'],
            'type' => $type,
            'browser_name' => $userBrowserInfo['name'] ?? '',
            'ip_country' => $ipCountry,
            'have_insurance' => $haveInsurance,
        ]);

        $addMethodNameDetailAirwallex = (bool)$visibility['addMethodNameDetailAirwallex'];
        $addMethodNameDetailPayPalDirect = (bool)$visibility['addMethodNameDetailPayPalDirect'];
        $addMethodNameDetailPayPalSmartButtonsCard = (bool)$visibility['addMethodNameDetailPayPalSmartButtonsCard'];
        $addMethodNameDetailTazapayCard = (bool)$visibility['addMethodNameDetailTazapayCard'];
        $addMethodNameDetailWorldPayCard = (bool)$visibility['addMethodNameDetailWorldPayCard'];

        $allowedGatewayKeys = $visibility['allowed_gateway_keys'] ?? [];
        if (!empty($allowedGatewayKeys)) {
            $getGateWayCondition[] = [ 'gateway_key', 'in', $allowedGatewayKeys ];
        }
        $customSort = $visibility['custom_sort'] ?? [];

        $utmKeys = ['utm_id', 'utm_source', 'utm_medium', 'utm_campaign'];
        $utmTrackingSet = array_intersect_key($_GET, array_flip($utmKeys));

        if($request->input('utm_id') || $request->input('utm_source') || $request->input('utm_medium') || $request->input('utm_campaign')) {
            $this->setUtmTrackingSession([
                'utm_id'       => trim(preg_replace('/[^\00-\255]+/u', '', $request->input('utm_id'))),
                'utm_source'   => trim(preg_replace('/[^\00-\255]+/u', '', $request->input('utm_source'))),
                'utm_medium'   => trim(preg_replace('/[^\00-\255]+/u', '', $request->input('utm_medium'))),
                'utm_campaign' => trim(preg_replace('/[^\00-\255]+/u', '', $request->input('utm_campaign')))
            ]);
        }

        switch ($type){
            case config('generate.type_payment.apply') :
                $user_email = $this->orderService->getUserEmail($decodeValue['site_id'], $decodeValue['order_id']);
                $user_id    = $this->orderService->getUserId($decodeValue['site_id'], $decodeValue['order_id']);
                $user_telapi_international_format = $this->orderService->getUserTelapiInternationalFormat($decodeValue['site_id'], $decodeValue['order_id']);

                $userAds = UserAdsRepository::findFirstBySiteIdOrIdAndEmail($decodeValue['site_id'], $user_id, $user_email);

                if($userAds) {
                    UserAdsRepository::updateUserAdsStep($decodeValue['site_id'], $user_id, $user_email, UserAds::USER_STEP_3);
                }

                $order = $this->orderService->findOrderById($this->genSiteInfo($decodeValue['site_id']), $decodeValue['order_id']);

                $userCommunication = CommunicationChannelRepository::findUserCommunicationChannelByID($decodeValue['site_id'], $order->order_communication_id);
                if($userCommunication) {
                    $user_telapi_international_format = $userCommunication->communication_user_phone;
                }

                if($order) {
                    $userGaClientId             = $order->order_ga_client_id;
                    $consentAnalyticsStorage    = ($order->order_analytics_storage  == 'unspecified' ? ($order->order_cookie_default_analytics_storage ?: 'granted') : $order->order_analytics_storage);
                    $consentAdStorage           = ($order->order_ad_storage         == 'unspecified' ? ($order->order_cookie_default_ad_storage ?: 'granted') : $order->order_ad_storage);
                    $consentAdUserData          = ($order->order_ad_user_data       == 'unspecified' ? ($order->order_cookie_ip_country_code == 'US' ? 'granted' : ($order->order_cookie_default_ad_user_data ?: 'granted')) : $order->order_ad_user_data);
                    $consentAdPersonalization   = ($order->order_ad_personalization == 'unspecified' ? ($order->order_cookie_ip_country_code == 'US' ? 'granted' : ($order->order_cookie_default_ad_personalization ?: 'granted')) : $order->order_ad_personalization);
                }

                if (array_reduce($utmKeys, function ($carry, $column) use ($decodeValue) {
                    return $carry && CheckExistColumn($decodeValue['site_id'], 'visa_order', 'order_' . $column);
                }, true)) {
                    if ($order && !empty($utmTrackingSet)) {
                        foreach ($utmKeys as $key) {
                            $orderField = 'order_' . $key;
                            $order->$orderField = $utmTrackingSet[$key] ?? null;
                        }
                        $order->update();
                    }
                }

                $urlLocalSite['urlStep1']    = $localSiteUrl . '/apply-visa?action=step1';
                $urlLocalSite['urlStep2']    = $localSiteUrl . '/apply-visa?action=step2';
                $urlLocalSite['urlVisaFees'] = $localSiteUrl . '/visa-fees';

                $gatewayMethod = $this->paymentService->getPaymentGateWayActiveV2($getGateWayCondition, $customSort);
                $orderData     = $decodeValue['data'];
                $viewName      = 'payment.payment_applyvisa';
                break;
            default:
                $user_email                       = $this->makePaymentService->getUserEmail($decodeValue['site_id'], $decodeValue['order_id']);
                $user_telapi_international_format = $this->makePaymentService->getUserTelapiInternationalFormat($decodeValue['site_id'], $decodeValue['order_id']);
                $user_id                          = $this->makePaymentService->getUserId($decodeValue['site_id'], $decodeValue['order_id']);

                $payment = $this->makePaymentService->findPaymentById($this->genSiteInfo($decodeValue['site_id']), $decodeValue['order_id']);

                if(CheckSiteNextjs($decodeValue['site_id']) && CheckExistColumn($decodeValue['site_id'], 'visa_payment', 'payment_communication_id')) {
                    $userCommunication = CommunicationChannelRepository::findUserCommunicationChannelByID($decodeValue['site_id'], $payment->payment_communication_id);
                    if($userCommunication) {
                        $user_telapi_international_format = $userCommunication->communication_user_phone;
                    }
                }

                if($payment) {
                    $userGaClientId             = $payment->payment_ga_client_id;
                    $consentAnalyticsStorage    = ($payment->payment_analytics_storage  == 'unspecified' ? ($payment->payment_cookie_default_analytics_storage ?: 'granted') : $payment->payment_analytics_storage);
                    $consentAdStorage           = ($payment->payment_ad_storage         == 'unspecified' ? ($payment->payment_cookie_default_ad_storage  ?: 'granted') : $payment->payment_ad_storage);
                    $consentAdUserData          = ($payment->payment_ad_user_data       == 'unspecified' ? ($payment->payment_cookie_ip_country_code == 'US' ? 'granted' : ($payment->payment_cookie_default_ad_user_data  ?: 'granted')) : $payment->payment_ad_user_data);
                    $consentAdPersonalization   = ($payment->payment_ad_personalization == 'unspecified' ? ($payment->payment_cookie_ip_country_code == 'US' ? 'granted' : ($payment->payment_cookie_default_ad_personalization  ?: 'granted')) : $payment->payment_ad_personalization);
                }

                if (array_reduce($utmKeys, function ($carry, $column) use ($decodeValue) {
                    return $carry && CheckExistColumn($decodeValue['site_id'], 'visa_payment', 'payment_' . $column);
                }, true)) {
                    if ($payment && !empty($utmTrackingSet)) {
                        foreach ($utmKeys as $key) {
                            $paymentField = 'payment_' . $key;
                            $payment->$paymentField = $utmTrackingSet[$key] ?? null;
                        }
                        $payment->update();
                    }
                }

                $urlLocalSite['urlMakePayment'] = $localSiteUrl . '/make-payment';

                $getGateWayCondition[] = [ 'gateway_is_offline', "=", "N" ];

                $gatewayMethod = $this->paymentService->getPaymentGateWayActiveV2($getGateWayCondition, $customSort);
                $makepaymentData = $decodeValue['data'];
                $viewName      = 'payment.payment_makepayment';
        }
        $gatewayMethodDescription = $gatewayMethod->pluck('gateway_content');

        $config = $this->siteConfigService->getSiteConfig($decodeValue['site_id'], $type);

        if (!$config['status']) {
           return $this->redirectError($decodeValue);
        }

        $configData                      = $config['data'];
        $configData['user_ga_client_id'] = $userGaClientId;
        $configData['user_consent'] = [
            'analytics_storage'  => $consentAnalyticsStorage,
            'ad_storage'         => $consentAdStorage,
            'ad_user_data'       => $consentAdUserData,
            'ad_personalization' => $consentAdPersonalization
        ];
        $configData['version_menu_mobile'] = CheckVersionMenuMobile($decodeValue['site_id']);
        $gtmURL = 'https://www.googletagmanager.com';
        switch(CheckGTMCloudflare($decodeValue['site_id'])) {
            case 1:
                $gtmURL = ReturnUrlSite($decodeValue['site_id']) . '/ggmetrics';
                break;
            case 2:
                $gtmURL = '/' . str_replace(['.', '-'], ['', ''], ReturnDomain($decodeValue['site_id'])). 'ggmetrics';
                break;
             default:
                 break;
        }
        $configData['gtm_url'] = $gtmURL;

        $stripePublishableKey = config('gateway.stripe.publishable_key');
        $paypalPublishableClientId = config('gateway.paypal_smart_buttons.client_id');
        $allCountry           = $this->countryService->getAllCountryGeneral();

        $oldSs = session()->has('_old_input') ? session('_old_input', []) : [];
        $oldCountry = '';

        if (!empty($oldSs)) {
            foreach ($oldSs as $key => $val){
                if(Str::contains($key, '_country')){
                    $oldCountry = old($key);
                }
            }
        }

        $comboCountry         = $this->countryService->getComboCountryOrState($allCountry, 'country_iso_alpha2', 'country_name', $oldCountry);

        $isSftoken = isset($decodeValue['data']['pay_by_sftoken']) && $decodeValue['data']['pay_by_sftoken'];

        $isTextInsurance = CheckTextInsurance($decodeValue['site_id']);
        $siteId = $decodeValue['site_id'];

        $rdpCheck = $this->privacyRightsService->getRdpStatus($siteId, $user_email);

        $ipInfo         = IpApi::info_ip($_SERVER['REMOTE_ADDR']);
        $ipCountryCode  = strtoupper($ipInfo->countryCode);
        $region         = $ipInfo->region;

        $rdp_status = $ipCountryCode === 'US' &&  in_array($region, config('constants.RDP_US_STATE')) && $rdpCheck;

        $region_traffic = $ipCountryCode === 'US' ? $ipCountryCode . '-' .$region . (in_array($region, config('constants.RDP_US_STATE')) ? '-RDP' : '') : 'NONE-US';

        return view($viewName,
            compact('gatewayMethod',
                'gatewayMethodDescription',
                'configData',
                'comboCountry',
                'orderData',
                'makepaymentData',
                'orderTotal',
                'urlLocalSite',
                'stripePublishableKey',
                'paypalPublishableClientId',
                'type',
                'gvcToken',
                'user_id',
                'user_email',
                'user_telapi_international_format',
                'isSftoken',
                'isTextInsurance',
                'siteId',
                'rdp_status',
                'region_traffic',
                'ipCountryCode',
                'addMethodNameDetailAirwallex',
                'addMethodNameDetailPayPalDirect',
                'addMethodNameDetailTazapayCard',
                'addMethodNameDetailPayPalSmartButtonsCard',
                'addMethodNameDetailWorldPayCard'
            )
        );

    }
}
