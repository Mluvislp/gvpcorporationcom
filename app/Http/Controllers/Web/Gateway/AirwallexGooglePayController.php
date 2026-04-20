<?php

namespace App\Http\Controllers\Web\Gateway;

use App\Http\Controllers\BaseController;
use App\Http\Requests\Web\Payment\CreatePaymentAirwallexGoogleAndApplePayRequest;
use App\Services\BillingInfoService;
use App\Services\MakePaymentService;
use App\Services\OrderService;
use App\Services\Payment\GatewayService;
use App\Services\Payment\PaymentGateway\AirwallexService;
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
use Illuminate\Support\Facades\Log;

class AirwallexGooglePayController extends BaseController
{
    use JWTTokenTrait, CreditCardTrait, HttpTrait, SessionTrait, SiteTrait;

    private $gatewayKey = GatewayKey::AIRWALLEX_GOOGLE_PAY;

    private $gatewayService;
    private $orderService;
    private $makePaymentService;
    private $airwallexService;
    private $gatewayTransactionService;
    private $billingInfoService;

    public function __construct(AirwallexService $airwallexService,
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
        $this->gatewayTransactionService = $gatewayTransactionService;
        $this->billingInfoService        = $billingInfoService;
    }

    public function createPaymentGooglePay(CreatePaymentAirwallexGoogleAndApplePayRequest $req){
        $gvcToken    = $req->input('gvctoken');
        $decodeValue = $this->decode($gvcToken);

        $this->setCrossDomainSession($req->input('_gl'));

        $gateway = $this->gatewayService->findGatewayByKey($this->gatewayKey);

        if (!$gateway) {
            $errMessage = "Gateway not support";

            return $this->redirectResponse($decodeValue, $this->gatewayKey, InfoStatus::ERROR, OrderStatus::FAIL, $errMessage);
        }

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

        $type = $decodeValue['type'];
        $descriptionType = "Order";

        switch ($type){
            case config('generate.type_payment.apply') :
                if($this->orderService->checkOrderIsAdmin($decodeValue['site_id'], $decodeValue['order_id'])){
                    $data['total'] = 0.01;
                }

                $this->orderService->setViewedStep4($data['site_id'], $data['order_id']);

                break;
            case config('generate.type_payment.make_payment') :
                $descriptionType = "Payment";
                $this->makePaymentService->setViewedStep4($data['site_id'], $data['order_id']);

                break;
        }

        $create = $this->airwallexService->createPaymentIntent($data, $descriptionType);

        if($create['status']){
            $this->gatewayTransactionService->createGatewayTransaction($data, $create['data']['intent_id']);
            $this->setTransactionDetailSession($data, $create['data']['intent_id']);

            return $this->sendResponse($create['data']);
        }

        return $this->sendError($create['message']);
    }

    public function retrievePaymentGooglePay(Request $req) {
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

        $airwallexOrderId = $findTransaction->transaction_reference;

        $paymentDetail = $this->getTransactionSession($this->gatewayKey, $airwallexOrderId);

        if(empty($paymentDetail) || !$findTransaction || !$airwallexOrderId) {
            return $this->redirectError($decodeValue);
        }

        $orderDataInput = [
            'order_id'          => $decodeValue['order_id'],
            'order_f_id'        => $decodeValue['f_order_id'],
            'type_payment'      => $decodeValue['type'],
            'site_id'           => $decodeValue['site_id']
        ];

        $order = $this->airwallexService->retrievePaymentGoogleAndApplePay($airwallexOrderId, $orderDataInput);

        if($order['status']) {
            $paymentDetail['transactionDate'] = $order['transactionDate'];
            $paymentDetail['cardFirstNumber'] = $order['cardFirstNumber'];
            $paymentDetail['cardMiddleNumber'] = $order['cardMiddleNumber'];
            $paymentDetail['cardLastNumber']  = $order['cardLastNumber'];
            $paymentDetail['isEnrolled']      = $order['isEnrolled'];
            $paymentDetail['isPassed3d']      = $order['isPassed3d'];
            $paymentDetail['cardType']        = $order['cardType'];
            $paymentDetail['cardName']        = $order['cardName'];
            $paymentStatus = OrderStatus::SUCCESS;

            $statusInfo = InfoStatus::SUCCESS;
            $messageError = '';

            $dataInput = [
                'transaction_status' => 'Success',
                'transaction_response' => json_encode($order['api_response']),
                'transaction_pay_date' => time(),
            ];
        } else {
            $paymentDetail['cardType'] = existAndNotEmpty($order, 'cardType') ? $order['cardType'] : "";
            $paymentStatus = OrderStatus::FAIL;

            $statusInfo = InfoStatus::ERROR;
            $messageError = $order['message'];

            $dataInput = [
                'transaction_fail_reason' => $findTransaction->transaction_fail_reason.$order['message'],
                'transaction_fail_count'  => $findTransaction->transaction_fail_count + 1,
            ];

            $findTransaction = $this->gatewayTransactionService->findFirstTransaction($findCondition);

            if ($findTransaction->transaction_status !== "Success") {
                $dataInput['transaction_status'] = 'Fail';
            }
        }

        $this->gatewayTransactionService->updateTransaction($findCondition, $dataInput);
        $this->removeTransactionSession($this->gatewayKey, $airwallexOrderId);

        return $this->redirectResponse($decodeValue, $this->gatewayKey, $statusInfo, $paymentStatus, $messageError, $paymentDetail);
    }
}
