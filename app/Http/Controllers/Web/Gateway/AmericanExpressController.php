<?php

namespace App\Http\Controllers\Web\Gateway;

use App\Http\Controllers\Controller;
use App\Http\Requests\Web\Payment\CreatePaymentAmericanExpressRequest;
use App\Services\BillingInfoService;
use App\Services\MakePaymentService;
use App\Services\OrderService;
use App\Services\Payment\GatewayService;
use App\Services\Payment\PaymentGateway\AmericanExpressService;
use App\Services\Payment\PaymentGateway\GatewayTransactionService;
use App\Traits\CreditCardTrait;
use App\Traits\HttpTrait;
use App\Traits\JWTTokenTrait;
use App\Traits\SessionTrait;
use App\Traits\SiteTrait;
use App\Utils\GatewayKey;
use App\Utils\InfoStatus;
use App\Utils\OrderStatus;
use Illuminate\Http\Request;

class AmericanExpressController extends Controller
{
    use JWTTokenTrait, CreditCardTrait, HttpTrait, SessionTrait, SiteTrait;

    private $gatewayKey = GatewayKey::AMEX;

    private $amexService;
    private $gatewayService;
    private $makePaymentService;
    private $orderService;
    private $gatewayTransactionService;
    private $billingInfoService;

    public function __construct(AmericanExpressService $amexService,
                                GatewayTransactionService $gatewayTransactionService,
                                GatewayService $gatewayService,
                                MakePaymentService $makePaymentService,
                                OrderService $orderService,
                                BillingInfoService $billingInfoService
    ){
        $this->amexService               = $amexService;
        $this->gatewayService            = $gatewayService;
        $this->makePaymentService        = $makePaymentService;
        $this->orderService              = $orderService;
        $this->gatewayTransactionService = $gatewayTransactionService;
        $this->billingInfoService        = $billingInfoService;
    }
    public function createPayment(CreatePaymentAmericanExpressRequest $req)
    {
        $validated   = $req->validated();
        $gvcToken    = $req->input('gvctoken');
        $decodeValue = $this->decode($gvcToken);

        $this->setCrossDomainSession($req->input('_gl'));

        $gateway = $this->gatewayService->findGatewayByKey($this->gatewayKey);

        if (!$gateway) {
            $errMessage = "Gateway not support";
            return $this->redirectResponse($decodeValue, $this->gatewayKey, InfoStatus::ERROR, OrderStatus::FAIL, $errMessage);
        }

        $data['card_number']       = $validated["{$this->gatewayKey}_card_number"];
        $data['card_expiry_year']  = $validated["{$this->gatewayKey}_card_expiry_year"];
        $data['card_expiry_month'] = $validated["{$this->gatewayKey}_card_expiry_month"];
        $data['card_cvv']          = $validated["{$this->gatewayKey}_card_cvv"];
        $data['card_first_name']   = $validated["{$this->gatewayKey}_card_first_name"];
        $data['card_last_name']    = $validated["{$this->gatewayKey}_card_last_name"];

        $data['address_line_1'] = $validated["{$this->gatewayKey}_address"];
        $data['address_line_2'] = $validated["{$this->gatewayKey}_address"];
        $data['admin_area_1']   = $validated["{$this->gatewayKey}_state"];
        $data['admin_area_2']   = $validated["{$this->gatewayKey}_city"];
        $data['postal_code']    = $validated["{$this->gatewayKey}_zipcode"];
        $data['country_code']   = $validated["{$this->gatewayKey}_country"];

        $data['type_payment'] = $decodeValue['type'];
        $data['total']        = $decodeValue['total'];
        $data['order_id']     = $decodeValue['order_id'];
        $data['order_f_id']   = $decodeValue['f_order_id'];
        $data['currency']     = config('gateway.currency.default');

        $data['ip']        = $req->ip();
        $data['site_id']   = $decodeValue['site_id'];
        $data['site_code'] = ReturnSiteCode($decodeValue['site_id']);

        $data['payment_gateway_key']  = $this->gatewayKey;
        $data['payment_gateway_id']   = $gateway->gateway_id;
        $data['payment_gateway_name'] = $gateway->gateway_name;

        $data['process3d_url'] = route('payment.amex.process3d', [ 'gvctoken' => $validated['gvctoken'] ]);

        $type        = $decodeValue['type'];
        $user_id = 0;
        switch ($type){
            case config('generate.type_payment.apply') :
                $user_id = $this->orderService->getUserId($decodeValue['site_id'], $decodeValue['order_id']);
                if($this->orderService->checkOrderIsAdmin($decodeValue['site_id'], $decodeValue['order_id'])){
                    $data['total'] = 0.01;
                }

                $this->orderService->setViewedStep4($data['site_id'], $data['order_id']);
                break;
            case config('generate.type_payment.make_payment') :
                $user_id = $this->makePaymentService->getUserId($decodeValue['site_id'], $decodeValue['order_id']);
                $this->makePaymentService->setViewedStep4($data['site_id'], $data['order_id']);
                break;
        }

        if(CheckExistColumn($decodeValue['site_id'], 'visa_order', 'order_billing_id') &&
           CheckExistColumn($decodeValue['site_id'], 'visa_payment', 'payment_billing_id')) {
            if($user_id) {
                $this->billingInfoService->workingBilling(
                    $decodeValue['type'],
                    $this->genSiteInfo($decodeValue['site_id']),
                    $decodeValue['order_id'],
                    $decodeValue['site_id'],
                    $user_id,
                    $data['card_first_name'],
                    $data['card_last_name'],
                    $data['country_code'],
                    $data['admin_area_1'],
                    $data['address_line_1'],
                    $data['admin_area_2'],
                    $data['postal_code']);
            }
        }

        $create = $this->amexService->createOrder($data);

        if($create['status']){
            $this->gatewayTransactionService->createGatewayTransaction($data, $create['data']['amex_order_id']);

            $this->setTransactionSession($this->gatewayKey, $create['data']['amex_order_id'], $data, 'billing_info');

            $data['source_of_funds']   = $create['data']['source_of_funds'];
            $data['redirect_html']     = $create['data']['redirect_html'];
            $data['amex_order_id']     = $create['data']['amex_order_id'];
            $data['is_enrolled']       = $create['data']['is_enrolled'];
            $data['card_type']         = $create['data']['card_type'];
            $data['card_first_number'] = substr($data['card_number'], 0, 4);
            $data['card_middle_number'] = substr($data['card_number'], 4, 4);
            $data['card_last_number']  = substr($data['card_number'], strlen($data['card_number']) - 4);

            $this->setTransactionDetailSession($data, $create['data']['amex_order_id']);
            return redirect()->route('payment.amex.process3d', [ 'gvctoken' => $gvcToken ]);
        }

        return $this->redirectResponse($decodeValue, $this->gatewayKey, InfoStatus::ERROR, OrderStatus::FAIL, $create['message']);

    }

    public function process3d(Request $req){
        $terminalUrl  = null;
        $redirectHtml = null;

        $gvcToken      = $req->input('gvctoken');
        $decodeValue   = $this->decode($gvcToken);

        $findCondition = [
            'transaction_site_id'  => $decodeValue['site_id'],
            'transaction_order_id' => $decodeValue['order_id'],
            'transaction_type'     => $decodeValue['type'],
        ];

        $findTransaction = $this->gatewayTransactionService->findFirstTransaction($findCondition);

        if(!$findTransaction){
            $err_message = "Can not get Amex order";

            return $this->redirectResponse($decodeValue, $this->gatewayKey, InfoStatus::ERROR, OrderStatus::FAIL, $err_message);
        }

        $amexOrderId = $findTransaction->transaction_reference;

        if($req->method() == "POST"){
            $terminalUrl = route('payment.amex.validate3d', ['gvctoken' => $gvcToken]);
        }else{
            $amexSessionData = $this->getTransactionSession($this->gatewayKey, $amexOrderId);

            if(empty($amexSessionData)){
                return $this->redirectError($decodeValue);
            }

            if(!existAndNotEmpty($amexSessionData , 'extendData')){
                return $this->redirectError($decodeValue);
            }

            if(!existAndNotEmpty($amexSessionData['extendData'] , 'sourceOfFunds')
            && !existAndNotEmpty($amexSessionData['extendData'] , 'redirectHtml')){
                return $this->redirectError($decodeValue);
            }

            $redirectHtml    = $amexSessionData['extendData']['redirectHtml'];
            $amexSessionData['payment_gateway_key'] = $this->gatewayKey;
            $amexSessionData['source_of_funds'] = $amexSessionData['extendData']['sourceOfFunds'];
            $amexSessionData['redirect_html'] = $amexSessionData['extendData']['redirectHtml'];

            $this->setTransactionDetailSession($amexSessionData, $amexOrderId);
        }

        return view('payment.page.process3damex', compact(['redirectHtml' ,'terminalUrl']));
    }

    public function validate3d(Request $req){
        $gvcToken      = $req->input('gvctoken');
        $decodeValue   = $this->decode($gvcToken);

        $findCondition = [
            'transaction_site_id'  => $decodeValue['site_id'],
            'transaction_order_id' => $decodeValue['order_id'],
            'transaction_type'     => $decodeValue['type'],
        ];

        $findTransaction = $this->gatewayTransactionService->findFirstTransaction($findCondition);

        if(!$findTransaction){
            $err_message = 'Can not get Amex order';
            return $this->redirectResponse($decodeValue, $this->gatewayKey, InfoStatus::ERROR, OrderStatus::FAIL, $err_message);
        }

        $amexOrderId = $findTransaction->transaction_reference;

        $amexSessionData = $this->getTransactionSession($this->gatewayKey, $amexOrderId);
        $amexBillingSessionData = $this->getTransactionSession($this->gatewayKey, $amexOrderId, 'billing_info');

        if(empty($amexBillingSessionData)
            || empty($amexSessionData)
        ){
            return $this->redirectError($decodeValue);
        }

        $captureOrder = $this->amexService->captureOrder($decodeValue['site_id'], $amexBillingSessionData, $amexSessionData);

        $amexSessionData['isPassed3d'] = $captureOrder['isPassed3d'];
        if($captureOrder['status']){
            $amexSessionData['transactionDate'] = $captureOrder['payment_date'];
            $paymentStatus = OrderStatus::SUCCESS;

            $statusInfo = InfoStatus::SUCCESS;
            $messageError = '';

            $dataInput = [
                'transaction_status' => 'Success',
                'transaction_response' => json_encode($captureOrder['api_response']),
                'transaction_pay_date' => time(),
            ];
        }else{
            $paymentStatus = OrderStatus::FAIL;

            $statusInfo = InfoStatus::ERROR;
            $messageError = $captureOrder['message'];

            $dataInput = [
                'transaction_fail_reason' => $findTransaction->transaction_fail_reason.$captureOrder['message'],
                'transaction_fail_count'  => $findTransaction->transaction_fail_count + 1,
            ];

            $findTransaction = $this->gatewayTransactionService->findFirstTransaction($findCondition);

            if ($findTransaction->transaction_status !== "Success") {
                $dataInput['transaction_status'] = 'Fail';
            }
        }

        $this->gatewayTransactionService->updateTransaction($findCondition, $dataInput);
        $this->removeTransactionSession($this->gatewayKey, $amexOrderId);

        return $this->redirectResponse($decodeValue, $this->gatewayKey, $statusInfo, $paymentStatus, $messageError , $amexSessionData);
    }
}
