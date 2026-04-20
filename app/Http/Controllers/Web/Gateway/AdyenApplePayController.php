<?php

namespace App\Http\Controllers\Web\Gateway;

use App\Http\Controllers\BaseController;
use App\Http\Requests\Web\Payment\CreatePaymentAdyenGooglePayAndApplePayRequest;
use App\Services\BillingInfoService;
use App\Services\MakePaymentService;
use App\Services\OrderService;
use App\Services\Payment\GatewayService;
use App\Services\Payment\PaymentGateway\AdyenService;
use App\Services\Payment\PaymentGateway\AirwallexService;
use App\Services\Payment\PaymentGateway\GatewayTransactionService;
use App\Traits\CreditCardTrait;
use App\Traits\HttpTrait;
use App\Traits\JWTTokenTrait;
use App\Traits\LoggerTrait;
use App\Traits\SessionTrait;
use App\Traits\SiteTrait;
use App\Utils\GatewayKey;
use App\Utils\InfoStatus;
use App\Utils\OrderStatus;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Log;

class AdyenApplePayController extends BaseController
{
    use JWTTokenTrait, CreditCardTrait, HttpTrait, SessionTrait, SiteTrait;
    use LoggerTrait;
    private $gatewayKey = GatewayKey::ADYEN_APPLE_PAY;

    private $gatewayService;
    private $orderService;
    private $makePaymentService;
    private $airwallexService;

    private $adyenService;
    private $gatewayTransactionService;
    private $billingInfoService;

    public function __construct(AirwallexService $airwallexService,
                                AdyenService $adyenService,
                                GatewayTransactionService $gatewayTransactionService,
                                GatewayService $gatewayService,
                                OrderService $orderService,
                                MakePaymentService $makePaymentService,
                                BillingInfoService $billingInfoService
    ){
        $this->gatewayService            = $gatewayService;
        $this->orderService              = $orderService;
        $this->makePaymentService        = $makePaymentService;
        $this->airwallexService          = $airwallexService;
        $this->adyenService              = $adyenService;
        $this->gatewayTransactionService = $gatewayTransactionService;
        $this->billingInfoService        = $billingInfoService;
    }

    public function createPayment3Ds(CreatePaymentAdyenGooglePayAndApplePayRequest $req){
        $checkCountDownSession = $this->checkCountDownSession('session_create_payment_'.$this->gatewayKey);

        if ($checkCountDownSession !== true) {
            return $this->sendError("Your previous payment is currently being processed. Please try again in ".$checkCountDownSession." seconds.", [], 500);
        }

        $this->setCountDownSession('session_create_payment_'.$this->gatewayKey, 5);

        $validated   = $req->validated();
        $gvcToken    = $req->input('gvctoken');
        $decodeValue = $this->decode($gvcToken);

        $this->setCrossDomainSession($req->input('_gl'));

        $gateway = $this->gatewayService->findGatewayByKey($this->gatewayKey);
        if (!$gateway) {
            $errMessage = "Gateway not support";
            return $this->redirectResponse($decodeValue, $this->gatewayKey, InfoStatus::ERROR, OrderStatus::FAIL, $errMessage);
        }

        $checkCountDownSession = $this->checkCountDownSession('session_count_down_'.$this->gatewayKey);
        if ($checkCountDownSession !== true) {
            return $this->sendError("Your previous payment is currently being processed. Please try again in ".$checkCountDownSession." seconds.", [], 500);
        }

        foreach ($validated as $keyValidated => $dataValidated){
            $data[$keyValidated]   = $dataValidated;
        }
        $data['gvctoken']          = $gvcToken;
        $data['type_payment']      = $decodeValue['type'];
        $data['total']             = $decodeValue['total'];
        $data['total_airwallex_f'] = round($data['total'] * config('currency.usd.rate') * 100, 0);
        $data['order_id']          = $decodeValue['order_id'];
        $data['order_f_id']        = $decodeValue['f_order_id'];
        $data['currency']          = config('gateway.currency.default');

        $data['ip']        = $req->ip();
        $data['site_id']   = $decodeValue['site_id'];
        $data['site_code'] = ReturnSiteCode($decodeValue['site_id']);

        $data['payment_gateway_key']  = $this->gatewayKey;
        $data['payment_gateway_id']   = $gateway->gateway_id;
        $data['payment_gateway_name'] = $gateway->gateway_name;
        if($_SERVER['REMOTE_ADDR']){
            $data['ip_cf'] = $_SERVER["REMOTE_ADDR"];
        }

        $type = $decodeValue['type'];
        $descriptionType = "Order";
        $user_id = 0;

        //3Ds adyen
        $turnOn3Ds = false;
        $getListCountry3Ds = GetAdyenCountry3Ds($decodeValue['site_id']);
        if($data['total'] > 500) $turnOn3Ds = true;

        if ($getListCountry3Ds == 'all') {
            $turnOn3Ds = true;
        }

        if(existAndNotEmpty($data, 'country_code')) {
            $billingCountryCode = $data['country_code'];

            if (is_array($getListCountry3Ds) && in_array($billingCountryCode, $getListCountry3Ds)) {
                $turnOn3Ds = true;
            }
        }

        switch ($type){
            case config('generate.type_payment.apply') :
                $user_id = $this->orderService->getUserId($decodeValue['site_id'], $decodeValue['order_id']);
                if($this->orderService->checkOrderIsAdmin($decodeValue['site_id'], $decodeValue['order_id'])){
                    $data['total'] = 0.01;
                }
                $data['transaction_type'] = config('generate.type_transaction.apply');

                $this->orderService->setViewedStep4($data['site_id'], $data['order_id']);
                $orderUserEmail = $this->orderService->getUserEmail($decodeValue['site_id'], $decodeValue['order_id']);
                if($orderUserEmail && !empty($orderUserEmail)){
                    $data['order_user_email'] = $orderUserEmail;
                }
                $orderUserTel = $this->orderService->getUserTelapiInternationalFormat($decodeValue['site_id'], $decodeValue['order_id']);
                if($orderUserTel && !empty($orderUserTel)){
                    $data['order_user_tel'] = $orderUserTel;
                }

                $orderData = $decodeValue['data'];
                if(count($orderData['applicants']) > 0){
                    foreach($orderData['applicants'] as $index => $applicant){
                        if ($index == 0 && existAndNotEmpty($applicant, 'country_code')) {
                            $firstApplicantCountryCode = $applicant['country_code'];

                            if ($getListCountry3Ds == false) {
                                continue;
                            } elseif (is_array($getListCountry3Ds) && in_array($firstApplicantCountryCode, $getListCountry3Ds)) {
                                $turnOn3Ds = true;
                            }
                        }
                    }
                }
                break;
            case config('generate.type_payment.make_payment') :
                $user_id = $this->makePaymentService->getUserId($decodeValue['site_id'], $decodeValue['order_id']);
                $descriptionType = "Payment";
                $data['transaction_type'] = config('generate.type_transaction.make_payment');
                $this->makePaymentService->setViewedStep4($data['site_id'], $data['order_id']);
                $orderUserEmail = $this->makePaymentService->getUserEmail($decodeValue['site_id'], $decodeValue['order_id']);
                if($orderUserEmail && !empty($orderUserEmail)){
                    $data['order_user_email'] = $orderUserEmail;
                }
                $orderUserTel = $this->makePaymentService->getUserTelapiInternationalFormat($decodeValue['site_id'], $decodeValue['order_id']);
                if($orderUserTel && !empty($orderUserTel)){
                    $data['order_user_tel'] = $orderUserTel;
                }
                break;
        }

        $data['turnOn3Ds'] = $turnOn3Ds;

        /*
        if(CheckExistColumn($decodeValue['site_id'], 'visa_order', 'order_billing_id') &&
           CheckExistColumn($decodeValue['site_id'], 'visa_payment', 'payment_billing_id')) {
            if($user_id && existAndNotEmpty($data, 'country_code') &&
                existAndNotEmpty($data, 'state') &&
                existAndNotEmpty($data, 'address') &&
                existAndNotEmpty($data, 'city') &&
                existAndNotEmpty($data, 'zipcode')) {
                $this->billingInfoService->workingBilling(
                    $decodeValue['type'],
                    $this->genSiteInfo($decodeValue['site_id']),
                    $decodeValue['order_id'],
                    $decodeValue['site_id'],
                    $user_id,
                    $data['card_first_name'],
                    $data['card_last_name'],
                    $data['country_code'],
                    $data['state'],
                    $data['address'],
                    $data['city'],
                    $data['zipcode']);
            }
        }
        */

        $create = $this->adyenService->createCheckoutPayment($data, $descriptionType);

        if(!$create['status']){
            return $this->sendError($create['message'], [],500);
        }

        if($create['is_success']){
            $data['is_passed_3d'] = false;
            if($create['data']['additionalData']['threeDAuthenticated'] == "true"
                && $create['data']['additionalData']['threeDAuthenticatedResponse'] == "Y"){
                $data['is_passed_3d'] = true;
            }

            $data['is_enrolled'] = false;
            if($create['data']['additionalData']['liabilityShift'] == "true"){
                $data['is_enrolled'] = true;
            }

            $data['three_d_support'] = false;
            if(isset($create['data']['additionalData']['threeDOffered'])){
                if($create['data']['additionalData']['threeDOffered'] == "true"){
                    $data['three_d_support'] = true;
                }
            }

            $cardType = mappingCardTypeAdyen($create['data']['paymentMethod']['brand']);

            $data['card_type']            = $cardType;
            $data['card_first_number']    = '';
            $data['card_middle_number']   = '';
            $data['card_last_number']     = isset($create['data']['additionalData']['cardSummary']) ? $create['data']['additionalData']['cardSummary'] : '';
            $data['card_name']            = "";
            $data['transaction_id']       = $create['data']['pspReference'];
            $data['transaction_date']     = Carbon::now()->format('Y-m-d\TH:i:sO');
            $data['transaction_pay_date'] = time();
            $data['transaction_response'] = json_encode($create['data']);
            $data['transaction_status']   = "Success";
        }else{
            $this->setCountDownSession('session_count_down_'.$this->gatewayKey, 120);
        }

        $this->gatewayTransactionService->createGatewayTransaction($data, $create['data']['pspReference']);
        $this->setTransactionDetailSession($data, $create['data']['pspReference']);

        return $this->sendResponse($create['data']);
    }

    public function capturePayment3Ds(Request $req) {
        $gvcToken    = $req->input('gvctoken');
        $decodeValue = $this->decode($gvcToken);

        $findCondition = [
            'transaction_site_id'  => $decodeValue['site_id'],
            'transaction_order_id' => $decodeValue['order_id'],
            'transaction_type'     => $decodeValue['type'],
        ];

        $findTransaction = $this->gatewayTransactionService->findFirstTransaction($findCondition);

        if(!$findTransaction) {
            Log::error("capturePayment3Ds_error", $findCondition);
            return $this->redirectError($decodeValue);
        }

        $adyenReferId  = $findTransaction->transaction_reference;
        $paymentDetail = $this->getTransactionSession($this->gatewayKey, $adyenReferId);

        if(empty($paymentDetail) || !$findTransaction || !$adyenReferId) {
            return $this->redirectError($decodeValue);
        }

        $redirectResult = [];

        if($req->has('redirectResult')) {
            $redirectResult = [
                'redirectResult' => $req->input('redirectResult')
            ];
        }

        $orderDataInput = [
            'order_id'     => $decodeValue['order_id'],
            'order_f_id'   => $decodeValue['f_order_id'],
            'type_payment' => $decodeValue['type']
        ];

        $retrieve = $this->adyenService->retrievePaymentIntent($orderDataInput, $redirectResult);

        if($retrieve['status']) {
            $paymentDetail['transactionDate']  = $retrieve['transactionDate'];
            $paymentDetail['cardFirstNumber']  = $retrieve['cardFirstNumber'];
            $paymentDetail['cardMiddleNumber'] = $retrieve['cardMiddleNumber'];
            $paymentDetail['cardLastNumber']   = $retrieve['cardLastNumber'];
            $paymentDetail['isEnrolled']       = $retrieve['isEnrolled'];
            $paymentDetail['isPassed3d']       = $retrieve['isPassed3d'];
            $paymentDetail['cardType']         = $retrieve['cardType'];
            $paymentDetail['cardName']         = "";

            $paymentStatus = OrderStatus::SUCCESS;
            $statusInfo    = InfoStatus::SUCCESS;
            $messageError  = '';

            $dataInput = [
                'transaction_status' => 'Success',
                'transaction_response' => json_encode($retrieve['api_response']),
                'transaction_pay_date' => time(),
            ];
        } else {
            $paymentDetail['cardType'] = existAndNotEmpty($retrieve['result'], 'cardType') ? $retrieve['result']['cardType'] : "";

            $paymentStatus = OrderStatus::FAIL;
            $statusInfo    = InfoStatus::ERROR;
            $messageError  = $retrieve['message'];

            $dataInput = [
                'transaction_fail_reason' => $findTransaction->transaction_fail_reason.$retrieve['message'],
                'transaction_fail_count'  => $findTransaction->transaction_fail_count + 1,
            ];

            $findTransaction = $this->gatewayTransactionService->findFirstTransaction($findCondition);

            if ($findTransaction->transaction_status !== "Success") {
                $dataInput['transaction_status'] = 'Fail';
            }
        }

        $this->gatewayTransactionService->updateTransaction($findCondition, $dataInput);
        $this->removeTransactionSession($this->gatewayKey, $adyenReferId);

        return $this->redirectResponse($decodeValue, $this->gatewayKey, $statusInfo, $paymentStatus, $messageError, $paymentDetail);
    }

    public function completePaymentNormal(Request $req) {
        $gvcToken    = $req->input('gvctoken');
        $decodeValue = $this->decode($gvcToken);

        $findCondition = [
            'transaction_site_id'  => $decodeValue['site_id'],
            'transaction_order_id' => $decodeValue['order_id'],
            'transaction_type'     => $decodeValue['type'],
        ];

        $findTransaction = $this->gatewayTransactionService->findFirstTransaction($findCondition);

        $this->loggerDebug([
            "type" => "adyen_complete",
            "find_transaction" => $findTransaction
        ]);

        if(!$findTransaction) {
            Log::error("capturePayment3Ds_error", $findCondition);
            return $this->redirectError($decodeValue);
        }

        if($findTransaction->transaction_status !== "Success") {
            Log::error("Status_error", $findCondition);
            return $this->redirectError($decodeValue);
        }

        $adyenReferId  = $findTransaction->transaction_reference;
        $paymentDetail = $this->getTransactionSession($this->gatewayKey, $adyenReferId);

        if(empty($paymentDetail) || !$findTransaction || !$adyenReferId) {
            return $this->redirectError($decodeValue);
        }

        $paymentStatus = OrderStatus::SUCCESS;
        $statusInfo    = InfoStatus::SUCCESS;
        $messageError  = '';

        $this->removeTransactionSession($this->gatewayKey, $adyenReferId);

        return $this->redirectResponse($decodeValue, $this->gatewayKey, $statusInfo, $paymentStatus, $messageError, $paymentDetail);
    }

    public function getMerchantIdMethodApplePay(Request $req) {
       $id = $this->adyenService->getMerchantIdMethodApplePay();
       return $this->sendResponse($id);
    }
}
