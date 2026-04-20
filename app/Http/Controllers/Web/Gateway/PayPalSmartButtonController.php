<?php

namespace App\Http\Controllers\Web\Gateway;

use App\Http\Controllers\BaseController;
use App\Http\Requests\Web\Payment\CreatePaymentPayPalSmartButtonRequest;
use App\Services\BillingInfoService;
use App\Services\MakePaymentService;
use App\Services\OrderService;
use App\Services\Payment\GatewayService;
use App\Services\Payment\PaymentGateway\AdyenService;
use App\Services\Payment\PaymentGateway\AirwallexService;
use App\Services\Payment\PaymentGateway\GatewayTransactionService;
use App\Services\Payment\PaymentGateway\PayPalSmartButtonService;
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

class PayPalSmartButtonController extends BaseController
{
    use JWTTokenTrait, CreditCardTrait, HttpTrait, SessionTrait, SiteTrait;
    use LoggerTrait;
    private $gatewayKey = GatewayKey::PAYPAL_SMART_BUTTON;

    private $gatewayService;
    private $orderService;
    private $makePaymentService;

    private $adyenService;
    private $gatewayTransactionService;
    private $billingInfoService;
    private $payPalSmartButtonService;

    public function __construct(
                                AdyenService $adyenService,
                                GatewayTransactionService $gatewayTransactionService,
                                GatewayService $gatewayService,
                                OrderService $orderService,
                                MakePaymentService $makePaymentService,
                                BillingInfoService $billingInfoService,
                                PayPalSmartButtonService $payPalSmartButtonService
    ){
        $this->gatewayService            = $gatewayService;
        $this->orderService              = $orderService;
        $this->makePaymentService        = $makePaymentService;
        $this->adyenService              = $adyenService;
        $this->gatewayTransactionService = $gatewayTransactionService;
        $this->billingInfoService        = $billingInfoService;
        $this->payPalSmartButtonService  = $payPalSmartButtonService;
    }

    public function createPayment(CreatePaymentPayPalSmartButtonRequest $req){
        $validated   = $req->validated();
        $gvcToken    = $req->input('gvctoken');
        $decodeValue = $this->decode($gvcToken);

        $this->setCrossDomainSession($req->input('_gl'));

        $gateway = $this->gatewayService->findGatewayByKey($this->gatewayKey);
        if (!$gateway) {
            $errMessage = "Gateway not support";
            return $this->redirectResponse($decodeValue, $this->gatewayKey, InfoStatus::ERROR, OrderStatus::FAIL, $errMessage);
        }

        foreach ($validated as $keyValidated => $dataValidated){
            $data[$keyValidated]   = $dataValidated;
        }
        $data['gvctoken']          = $gvcToken;
        $data['type_payment']      = $decodeValue['type'];
        $data['total']             = $decodeValue['total'];
        $data['order_id']          = $decodeValue['order_id'];
        $data['order_f_id']        = $decodeValue['f_order_id'];
        $data['currency']          = config('gateway.currency.default');

        $data['ip']        = $req->ip();
        $data['site_id']   = $decodeValue['site_id'];
        $data['site_code'] = ReturnSiteCode($decodeValue['site_id']);

        $data['payment_gateway_key']  = $this->gatewayKey;
        $data['payment_gateway_id']   = $gateway->gateway_id;
        $data['payment_gateway_name'] = $gateway->gateway_name;
        $data['shipping_preference']  = 'NO_SHIPPING';
        $data['return_url'] = route('payment.create.paypal-smart-button');
        $data['cancel_url'] = route('payment.capture.paypal-smart-button');

        if (isset($_SERVER['HTTP_CF_IPCOUNTRY'])) {
            if (!empty($_SERVER['HTTP_CF_IPCOUNTRY'])) {
                $data['payer'] = [
                    'address' => [
                        'country_code' => $_SERVER['HTTP_CF_IPCOUNTRY'],
                    ],
                ];
            }
        }

        $type = $decodeValue['type'];
        $descriptionType = "Order";

        switch ($type){
            case config('generate.type_payment.apply') :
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

        $create = $this->payPalSmartButtonService->createOrderPaypal($data, $descriptionType);

        if(!$create['success']){
            return $this->sendError($create['message'], [],500);
        }

        $this->gatewayTransactionService->createGatewayTransaction($data, $create['id']);
        $this->loggerDebug($data);
        $this->setTransactionDetailSession($data, $create['id']);

        return $this->sendResponse($create['id']);
    }

    public function capturePayment(Request $req) {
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

        $payPalOrderId  = $findTransaction->transaction_reference;
        $paymentDetail = $this->getTransactionSession($this->gatewayKey, $payPalOrderId);

        if(empty($paymentDetail) || !$findTransaction || !$payPalOrderId) {
            return $this->redirectError($decodeValue);
        }

        $retrieve = $this->payPalSmartButtonService->captureOrder($decodeValue['order_id'], $payPalOrderId, $decodeValue['site_id']);

        if($retrieve['success']) {
            $paymentDetail['transactionID']    = $retrieve['capture']['id'];
            $paymentDetail['transactionDate']  = $retrieve['capture']['update_time'];
            $paymentDetail['cardType']         = "PayPal E-Wallet/Visa/Master";
            $paymentStatus = OrderStatus::SUCCESS;
            $statusInfo    = InfoStatus::SUCCESS;
            $messageError  = '';

            $dataInput = [
                'transaction_status' => 'Success',
                'transaction_response' => json_encode($retrieve['raw']),
                'transaction_pay_date' => time(),
            ];
            
            $type = $decodeValue['type'];

            switch ($type){
                case config('generate.type_payment.apply') :
                    $user_id = $this->orderService->getUserId($decodeValue['site_id'], $decodeValue['order_id']);
                    break;
                case config('generate.type_payment.make_payment') :
                    $user_id = $this->makePaymentService->getUserId($decodeValue['site_id'], $decodeValue['order_id']);
                    break;
            }

            if(CheckExistColumn($decodeValue['site_id'], 'visa_order', 'order_billing_id') &&
                CheckExistColumn($decodeValue['site_id'], 'visa_payment', 'payment_billing_id')) {
                if($user_id) {
                    $cardFirstName = isset($retrieve['payer']['name']['given_name']) ? $retrieve['payer']['name']['given_name'] : '';
                    $cardLastName = isset($retrieve['payer']['name']['surname']) ? $retrieve['payer']['name']['surname'] : '';

                    $countryCode = isset($retrieve['payer']['address']['country_code']) ? $retrieve['payer']['address']['country_code'] : '';
                    $state = isset($retrieve['shipping']['address']['admin_area_1']) ? $retrieve['shipping']['address']['admin_area_1'] : '';
                    $address = isset($retrieve['shipping']['address']['address_line_1']) ? $retrieve['shipping']['address']['address_line_1'] : '';
                    $city = isset($retrieve['shipping']['address']['admin_area_2']) ? $retrieve['shipping']['address']['admin_area_2'] : '';
                    $zipcode = isset($retrieve['shipping']['address']['postal_code']) ? $retrieve['shipping']['address']['postal_code'] : '';

                    $this->billingInfoService->workingBilling(
                        $decodeValue['type'],
                        $this->genSiteInfo($decodeValue['site_id']),
                        $decodeValue['order_id'],
                        $decodeValue['site_id'],
                        $user_id,
                        $cardFirstName,
                        $cardLastName,
                        $countryCode,
                        $state,
                        $address,
                        $city,
                        $zipcode);
                }
            }
        } else {
            $paymentStatus = OrderStatus::FAIL;
            $statusInfo    = InfoStatus::ERROR;
            $messageError  = $retrieve['message'];
            
            $paymentDetail['cardType']         = "PayPal E-Wallet/Visa/Master";

            $dataInput = [
                'transaction_fail_reason' => $findTransaction->transaction_fail_reason.$retrieve['message'],
                'transaction_fail_count'  => $findTransaction->transaction_fail_count + 1,
            ];

            $findTransaction = $this->gatewayTransactionService->findFirstTransaction($findCondition);

            if ($findTransaction->transaction_status !== "Success") {
                $dataInput['transaction_status'] = 'Fail';
            }
        }

        $type = $decodeValue['type'];
        switch ($type){
            case config('generate.type_payment.apply') :
                $user_id = $this->orderService->getUserId($decodeValue['site_id'], $decodeValue['order_id']);
                break;
       
            case config('generate.type_payment.make_payment') :
                $user_id = $this->makePaymentService->getUserId($decodeValue['site_id'], $decodeValue['order_id']);
       
                break;
        }
        
        if($user_id == 871223){
            dd("Stop the process to test webhook", "Payment Status : ".$paymentStatus , "Transaction ID : ".$paymentDetail['transactionID'] , "Message Error : ".$messageError);
        }

        $this->gatewayTransactionService->updateTransaction($findCondition, $dataInput);
        $this->removeTransactionSession($this->gatewayKey, $payPalOrderId);
        return $this->redirectResponse($decodeValue, $this->gatewayKey, $statusInfo, $paymentStatus, $messageError, $paymentDetail);
    }
}
