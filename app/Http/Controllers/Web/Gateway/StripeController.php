<?php

namespace App\Http\Controllers\Web\Gateway;

use App\Http\Controllers\BaseController;
use App\Http\Requests\Web\Payment\CreatePaymentStripeRequest;
use App\Services\MakePaymentService;
use App\Services\OrderService;
use App\Services\Payment\GatewayService;
use App\Services\Payment\PaymentGateway\GatewayTransactionService;
use App\Services\Payment\PaymentGateway\StripeService;
use App\Traits\CreditCardTrait;
use App\Traits\HttpTrait;
use App\Traits\JWTTokenTrait;
use App\Traits\SessionTrait;
use App\Utils\GatewayKey;
use App\Utils\InfoStatus;
use App\Utils\OrderStatus;
use Illuminate\Http\Request;

class StripeController extends BaseController
{
    use JWTTokenTrait, CreditCardTrait, HttpTrait, SessionTrait;

    private $gatewayKey = GatewayKey::STRIPE;

    private $stripeService;
    private $gatewayService;
    private $orderService;
    private $makePaymentService;
    private $gatewayTransactionService;

    public function __construct(StripeService $stripeService,
                                GatewayTransactionService $gatewayTransactionService,
                                GatewayService $gatewayService,
                                OrderService $orderService,
                                MakePaymentService $makePaymentService
    ){
        $this->gatewayService            = $gatewayService;
        $this->orderService              = $orderService;
        $this->makePaymentService        = $makePaymentService;
        $this->stripeService             = $stripeService;
        $this->gatewayTransactionService = $gatewayTransactionService;
    }

    public function createPayment3Ds(CreatePaymentStripeRequest $req){
        $validated   = $req->validated();
        $gvcToken    = $req->input('gvctoken');
        $decodeValue = $this->decode($gvcToken);

        $gateway = $this->gatewayService->findGatewayByKey($this->gatewayKey);

        if (!$gateway) {
            $errMessage = "Gateway not support";
            return $this->redirectResponse($decodeValue, $this->gatewayKey, InfoStatus::ERROR, OrderStatus::FAIL, $errMessage);
        }

        $data['payment_method_id'] = $validated["payment_method_id"];

        $data['card_first_name']   = $validated["card_first_name"];
        $data['card_last_name']    = $validated["card_last_name"];
        $data['card_last_number']  = $validated["card_last_number"];
        $data['card_last_number']  = $validated["card_last_number"];
        $data['card_type']         = $validated["card_type"];

        $data['address_line_1'] = $validated["address"];
        $data['address_line_2'] = $validated["address"];
        $data['admin_area_1']   = $validated["state"];
        $data['admin_area_2']   = $validated["city"];
        $data['postal_code']    = $validated["zipcode"];
        $data['country_code']   = $validated["country"];
        $data['country_name']   = $validated["country_name"];

        $data['type_payment']   = $decodeValue['type'];
        $data['total']          = $decodeValue['total'];
        $data['total_stripe_f'] = round($data['total'] * config('currency.usd.rate') * 100, 0);
        $data['order_id']       = $decodeValue['order_id'];
        $data['order_f_id']     = $decodeValue['f_order_id'];
        $data['currency']       = config('gateway.currency.default');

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

        $create = $this->stripeService->createPaymentIntent($data, $descriptionType);

        if($create['status']){
            $payIID = $create['data']['payment_intent_id'];
            $clientSecret = $create['data']['client_secret'];
            $msg = $create['message'];

            $this->gatewayTransactionService->createGatewayTransaction($data, $payIID);
            $this->setTransactionDetailSession($data, $create['data']['payment_intent_id']);

            $responseCreate = [
                'message'       => $msg,
                'client_secret' => $clientSecret,
                'redirect_link' => route('payment.handle.hook', [
                    'payment_intent' => $payIID,
                    'gvctoken'       => $gvcToken,
                ]),
            ];

            return $this->sendResponse($responseCreate);
        }
        $payMsg = [
            'type'    => InfoStatus::ERROR,
            'cancel'  => false,
            'message' => $create['message'],
        ];

        $tokenResponse          = $this->encodeData($decodeValue, $this->gatewayKey, $payMsg, OrderStatus::FAIL);
        $hookSttArr['hook_stt'] = $this->runHookFunc($decodeValue['hook_url'], $tokenResponse, $decodeValue);

        if(!$hookSttArr['hook_stt']){
            //if false -> call again
            $hookSttArr['hook_stt'] = $this->runHookFunc($decodeValue['hook_url'], $tokenResponse, $decodeValue);
        }

        $encodeHookStt          = $this->encode($hookSttArr);
        $url_redirect_error     = $this->getRedirectResponseURL($tokenResponse, InfoStatus::ERROR, $decodeValue, $this->gatewayKey, $encodeHookStt);

        $responseCreate     = [
            'redirect_link' => $url_redirect_error,
        ];

        return $this->sendError($payMsg['message'], $responseCreate, 400 );
    }

    public function capturePayment3Ds(Request $req){
        $gvcToken      = $req->input('gvctoken');
        $payIID        = $req->input('payment_intent');
        $decodeValue   = $this->decode($gvcToken);

        $findCondition = [
            'transaction_site_id'  => $decodeValue['site_id'],
            'transaction_order_id' => $decodeValue['order_id'],
            'transaction_type'     => $decodeValue['type'],
        ];
        $findTransaction = $this->gatewayTransactionService->findFirstTransaction($findCondition);

        if(!$findTransaction){
            $err_message = 'Can not get PayPal order';
            return $this->redirectResponse($decodeValue, $this->gatewayKey, InfoStatus::ERROR, OrderStatus::FAIL, $err_message);
        }

        $payIReferID = $findTransaction->transaction_reference;
        $orderId     = $findTransaction->transaction_order_id;

        if($payIReferID !== $payIID){
            return $this->redirectError($decodeValue);
        }

        $paymentDetail = $this->getTransactionSession($this->gatewayKey, $payIReferID);

        if(empty($paymentDetail)){
            return $this->redirectError($decodeValue);
        }

        $authorizeAndCapture = $this->stripeService->confirmPayment($payIReferID, $orderId, $decodeValue['type']);

        if($authorizeAndCapture['status']){
            $paymentDetail['transactionDate'] = $authorizeAndCapture['data']['transactionDate'];
            $paymentDetail['cardLastNumber']  = $authorizeAndCapture['data']['cardLastNumber'];
            $paymentDetail['isEnrolled']      = $authorizeAndCapture['data']['isEnrolled'];
            $paymentDetail['isPassed3d']      = $authorizeAndCapture['data']['isPassed3d'];
            $paymentDetail['cardType']        = $authorizeAndCapture['data']['cardType'];

            $paymentStatus = OrderStatus::SUCCESS;

            $statusInfo = InfoStatus::SUCCESS;
            $messageError = '';

            $dataInput = [
                'transaction_status' => 'Success',
                'transaction_response' => json_encode($authorizeAndCapture['api_response']),
                'transaction_pay_date' => time(),
            ];
        }else{
            $paymentStatus = OrderStatus::FAIL;

            $statusInfo = InfoStatus::ERROR;
            $messageError = $authorizeAndCapture['message'];

            $dataInput = [
                'transaction_fail_reason' => $findTransaction->transaction_fail_reason.$authorizeAndCapture['message'],
                'transaction_fail_count'  => $findTransaction->transaction_fail_count + 1,
            ];

            $findTransaction = $this->gatewayTransactionService->findFirstTransaction($findCondition);

            if ($findTransaction->transaction_status !== "Success") {
                $dataInput['transaction_status'] = 'Fail';
            }
        }

        $this->gatewayTransactionService->updateTransaction($findCondition, $dataInput);
        $this->removeTransactionSession($this->gatewayKey, $payIReferID);

        return $this->redirectResponse($decodeValue, $this->gatewayKey, $statusInfo, $paymentStatus, $messageError, $paymentDetail);

    }
}
