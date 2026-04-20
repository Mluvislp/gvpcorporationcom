<?php

namespace App\Http\Controllers\Web\Gateway;

use App\Http\Controllers\Controller;
use App\Http\Requests\Web\Payment\CreatePaymentPayPalDirectRequest;
use App\Services\BillingInfoService;
use App\Services\MakePaymentService;
use App\Services\OrderService;
use App\Services\Payment\GatewayService;
use App\Services\Payment\PaymentGateway\GatewayTransactionService;
use App\Services\Payment\PaymentGateway\PayPalDirectService;
use App\Traits\CreditCardTrait;
use App\Traits\JWTTokenTrait;
use App\Traits\HttpTrait;
use App\Traits\SessionTrait;
use App\Traits\SiteTrait;
use App\Utils\GatewayKey;
use App\Utils\InfoStatus;
use App\Utils\OrderStatus;
use Illuminate\Http\Request;

class PayPalDirectController extends Controller
{
    use JWTTokenTrait, CreditCardTrait, HttpTrait, SessionTrait, SiteTrait;

    private $gatewayKey = GatewayKey::PAYPAL_DIRECT;

    private $payPalDirectService;
    private $gatewayService;
    private $orderService;
    private $makePaymentService;
    private $gatewayTransactionService;
    private $billingInfoService;

    public function __construct(PayPalDirectService $payPalDirectService,
                                GatewayTransactionService $gatewayTransactionService,
                                GatewayService $gatewayService,
                                OrderService $orderService,
                                MakePaymentService $makePaymentService,
                                BillingInfoService $billingInfoService
    ){
        $this->gatewayService            = $gatewayService;
        $this->orderService              = $orderService;
        $this->makePaymentService        = $makePaymentService;
        $this->payPalDirectService       = $payPalDirectService;
        $this->gatewayTransactionService = $gatewayTransactionService;
        $this->billingInfoService        = $billingInfoService;
    }

    public function createPayment3DS(CreatePaymentPayPalDirectRequest $req)
    {
        try {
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

            $data['return_url'] = route('payment.handle.capture-paypal-direct', [ 'gvctoken' => $validated['gvctoken'] ]);
            $data['cancel_url'] = route('payment.handle.cancel-paypal-direct', [ 'gvctoken' => $validated['gvctoken'] ]);

            $type = $decodeValue['type'];
            $descriptionType = "Order";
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
                    $descriptionType = "Payment";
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

            $create = $this->payPalDirectService->createOrder3Ds($data, $descriptionType);

            if($create['status']){
                $path          = $create['data']['link_otp'];
                $this->gatewayTransactionService->createGatewayTransaction($data, $create['data']['paypal_order_id']);

                $data['card_first_number']  = substr($data['card_number'], 0, 4);
                $data['card_middle_number'] = substr($data['card_number'], 4, 2);
                $data['card_last_number']   = substr($data['card_number'], strlen($data['card_number']) - 4);
                $data['paypal_request_id']  = $create['data']['paypal_request_id'];
                $this->setTransactionDetailSession($data, $create['data']['paypal_order_id']);
                return redirect()->to($path);
            }
            
            return $this->redirectResponse($decodeValue, $this->gatewayKey, InfoStatus::ERROR, OrderStatus::FAIL, $create['message']);
        } catch (\Exception $th) {
            return $this->redirectResponse($decodeValue, $this->gatewayKey, InfoStatus::ERROR, OrderStatus::FAIL, $th->getMessage());
        }
    }

    public function capturePayPalDirect(Request $req){
        $gvcToken      = $req->input('gvctoken');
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

        $payPalOrderId = $findTransaction->transaction_reference;

        $paymentDetail = $this->getTransactionSession($this->gatewayKey, $payPalOrderId);

        if(empty($paymentDetail)){
           return $this->redirectError($decodeValue);
        }

        $getOrder = $this->payPalDirectService->getOrder($decodeValue['site_id'], $decodeValue['order_id'], $payPalOrderId);

        $paymentDetail['isEnrolled'] = $getOrder['isEnrolled'];
        $paymentDetail['isPassed3d'] = $getOrder['isPassed3d'];
        $paymentDetail['cardType']   = $getOrder['cardType'];

        if(!$getOrder['status'] && !$getOrder['threeDSupport']){
            $this->gatewayTransactionService->updateFailTransaction($findTransaction, $findCondition, $getOrder['message']);

            return $this->redirectResponse($decodeValue, $this->gatewayKey, InfoStatus::ERROR, OrderStatus::FAIL, $getOrder['message'], $paymentDetail);
        }

        $descriptionType = ($decodeValue['type'] == config('generate.type_payment.make_payment')) ? "Payment" : "Order";

        if(existAndNotEmpty($getOrder, 'isSucceedAuthentication')){
            $authorizationID = $getOrder['authorizationID'];
            $capturePayment = $this->payPalDirectService->capturePayment($decodeValue['site_id'], $decodeValue['order_id'], $authorizationID, $paymentDetail['paypalRequestId'], $decodeValue , $descriptionType);
        }else{
            $authorizePayment = $this->payPalDirectService->authorizePayment($decodeValue['site_id'], $decodeValue['order_id'], $payPalOrderId, $paymentDetail['paypalRequestId']);

            if($authorizePayment['status']){
                $authorizationID = $authorizePayment['authorizationID'];
                $capturePayment = $this->payPalDirectService->capturePayment($decodeValue['site_id'], $decodeValue['order_id'], $authorizationID, $paymentDetail['paypalRequestId'], $decodeValue , $descriptionType);
            }else{
                $capturePayment = [
                    'status' => false,
                    'message' => $authorizePayment['message'],
                ];
            }
        }
       
        if($capturePayment['status']){
            $paymentDetail['transactionDate'] = $capturePayment['api_response']['create_time'];
            $paymentDetail['transactionID'] = $capturePayment['api_response']['id'];
            $paymentStatus = OrderStatus::SUCCESS;

            $statusInfo = InfoStatus::SUCCESS;
            $messageError = '';

            $dataInput = [
                'transaction_status' => 'Success',
                'transaction_response' => json_encode($capturePayment['api_response']),
                'transaction_pay_date' => time(),
            ];
        }else{
            $paymentStatus = OrderStatus::FAIL;

            $statusInfo = InfoStatus::ERROR;
            $messageError = $capturePayment['message'];

            $dataInput = [
                'transaction_fail_reason' => $findTransaction->transaction_fail_reason.$capturePayment['message'],
                'transaction_fail_count'  => $findTransaction->transaction_fail_count + 1,
            ];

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

    public function cancelPayPalDirect(Request $req)
    {
        $gvcToken    = $req->input('gvctoken');
        $decodeValue = $this->decode($gvcToken);
        $findCondition = [
            'transaction_site_id'  => $decodeValue['site_id'],
            'transaction_order_id' => $decodeValue['order_id'],
            'transaction_type'     => $decodeValue['type'],
        ];
        $findTransaction = $this->gatewayTransactionService->findFirstTransaction($findCondition);
        $this->loggerPaypalDirectPayment( $decodeValue['site_id'], $decodeValue['order_id'], 'cancelPayPalDirect', ['findTransaction' => $findTransaction]);
        if (!$findTransaction) {
            $dataInput = [
                'transaction_status'      => 'Fail',
                'transaction_fail_reason' => 'Can not get PayPal order',
            ];
            $this->gatewayTransactionService->updateTransaction($findCondition, $dataInput);

            return $this->redirectResponse($decodeValue, $this->gatewayKey, InfoStatus::ERROR, OrderStatus::FAIL, $dataInput['transaction_fail_reason']);
        }

        $message = "You canceled the payment.";

        $dataInput = [
            'transaction_status'      => 'Fail',
            'transaction_fail_reason' => $message,
            'transaction_fail_count'  => $findTransaction->transaction_fail_count + 1,
        ];
        $payPalOrderId = $findTransaction->transaction_reference;

        $this->gatewayTransactionService->updateTransaction($findCondition, $dataInput);
        $this->removeTransactionSession($this->gatewayKey, $payPalOrderId);
        $this->payPalDirectService->cancel($decodeValue);

        return $this->redirectResponse($decodeValue, $this->gatewayKey, InfoStatus::ERROR, OrderStatus::FAIL, $message ,[] ,true);

    }
}
