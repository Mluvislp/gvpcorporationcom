<?php

namespace App\Http\Controllers\Web\Gateway;

use App\Http\Controllers\Controller;
use App\Http\Requests\Web\Payment\CreatePaymentPayPalCheckout;
use App\Services\MakePaymentService;
use App\Services\OrderService;
use App\Services\Payment\GatewayService;
use App\Services\Payment\PaymentGateway\GatewayTransactionService;
use App\Services\Payment\PaymentGateway\PayPalCheckoutService;
use App\Services\Payment\PaymentGateway\PayPalDirectService;
use App\Services\SiteConfigService;
use App\Traits\CreditCardTrait;
use App\Traits\HttpTrait;
use App\Traits\JWTTokenTrait;
use App\Traits\SessionTrait;
use App\Utils\GatewayKey;
use App\Utils\InfoStatus;
use App\Utils\OrderStatus;
use Illuminate\Http\Request;

class PayPalCheckoutController extends Controller
{
    use JWTTokenTrait, CreditCardTrait, HttpTrait, SessionTrait;

    private $gatewayKey = GatewayKey::PAYPAL_CHECKOUT;

    private $payPalCheckoutService;
    private $gatewayService;
    private $orderService;
    private $makePaymentService;
    private $gatewayTransactionService;
    private $siteConfigService;

    public function __construct(PayPalCheckoutService $payPalCheckoutService,
                                GatewayTransactionService $gatewayTransactionService,
                                GatewayService $gatewayService,
                                OrderService $orderService,
                                SiteConfigService $siteConfigService,
                                MakePaymentService $makePaymentService
    ){
        $this->gatewayService            = $gatewayService;
        $this->orderService              = $orderService;
        $this->siteConfigService         = $siteConfigService;
        $this->makePaymentService        = $makePaymentService;
        $this->payPalCheckoutService     = $payPalCheckoutService;
        $this->gatewayTransactionService = $gatewayTransactionService;
    }

    public function checkout(CreatePaymentPayPalCheckout $req){
        $validated   = $req->validated();
        $gvcToken    = $req->input('gvctoken');
        $decodeValue = $this->decode($gvcToken);

        $gateway = $this->gatewayService->findGatewayByKey($this->gatewayKey);

        if (!$gateway) {
            $errMessage = "Gateway not support";
            return $this->redirectResponse($decodeValue, $this->gatewayKey, InfoStatus::ERROR, OrderStatus::FAIL, $errMessage);
        }

        $data['type_payment'] = $decodeValue['type'];
        $data['total']        = $decodeValue['total'];
        $data['order_id']     = $decodeValue['order_id'];
        $data['order_f_id']   = $decodeValue['f_order_id'];
        $data['currency']     = config('gateway.currency.default');

        $data['ip']            = $req->ip();
        $data['site_id']       = $decodeValue['site_id'];
        $data['site_timezone'] = $this->siteConfigService->getTimeZoneConfig($decodeValue['site_id']);
        $data['site_code']     = ReturnSiteCode($decodeValue['site_id']);

        $data['payment_gateway_key']  = $this->gatewayKey;
        $data['payment_gateway_id']   = $gateway->gateway_id;
        $data['payment_gateway_name'] = $gateway->gateway_name;

        $data['return_url'] = route('payment.checkout.review', [ 'gvctoken' => $validated['gvctoken'] ]);
        $data['cancel_url'] = route('payment.checkout.cancel', [ 'gvctoken' => $validated['gvctoken'] ]);

        $data['type_description'] = "Order";
        $data['type']             = config('gateway.paypal_checkout.type');

        $type = $decodeValue['type'];
        switch ($type){
            case config('generate.type_payment.apply') :
                if($this->orderService->checkOrderIsAdmin($decodeValue['site_id'], $decodeValue['order_id'])){
                    $data['total'] = 0.01;
                }

                $this->orderService->setViewedStep4($data['site_id'], $data['order_id']);
                break;
            case config('generate.type_payment.make_payment') :
                $data['type_description'] = "Payment";
                $this->makePaymentService->setViewedStep4($data['site_id'], $data['order_id']);
                break;
        }

        $checkout = $this->payPalCheckoutService->checkout($data);

        if($checkout['status']){
            $this->gatewayTransactionService->createGatewayTransaction($data, $checkout['token']);

            $path = $checkout['url'];
            $exRateData = $checkout['exRateData'];

            $data['pp_ex_rate_data']              = $exRateData['paypalExRateData'];
            $data['exchange_rate_timestamp']      = $exRateData['exchangeRateTimestamp'];
            $data['exchange_rate_date_formatted'] = $exRateData['exchangeRateDateFormatted'];
            $this->setTransactionDetailSession($data, $checkout['token']);

            return redirect()->to($path);
        }

        return $this->redirectResponse($decodeValue, $this->gatewayKey, InfoStatus::ERROR, OrderStatus::FAIL, $checkout['message']);
    }

    public function review(Request $req){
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

        $payPalToken = $findTransaction->transaction_reference;

        $paymentDetail = $this->getTransactionSession($this->gatewayKey, $payPalToken);

        if(empty($paymentDetail)){
            return $this->redirectError($decodeValue);
        }

        $currencyCodeType = $paymentDetail['paypalExRateData']['code'];
        $paymentType = config('gateway.paypal_checkout.type');

        $confirm = $this->payPalCheckoutService->confirmPayment($payPalToken, $paymentType, $currencyCodeType, $decodeValue['order_id'], $decodeValue['total']);

        if($confirm['status']){
            $paymentDetail['transactionDate'] = $confirm['create_time'];
            $paymentDetail['transactionID']   = $confirm['transaction_id'];
            $paymentDetail['payPalReceiptID'] = $confirm['receipt_id'];

            $paymentStatus = OrderStatus::SUCCESS;
            $statusInfo = InfoStatus::SUCCESS;

            $messageError = '';

            $dataInput = [
                'transaction_status' => 'Success',
                'transaction_response' => json_encode($confirm['api_response']),
                'transaction_pay_date' => time(),
            ];
        }else{
            $paymentStatus = OrderStatus::FAIL;
            $statusInfo = InfoStatus::ERROR;

            $messageError = $confirm['message'];

            $dataInput = [
                'transaction_fail_reason' => $findTransaction->transaction_fail_reason.$confirm['message'],
                'transaction_fail_count'  => $findTransaction->transaction_fail_count + 1,
            ];

            $findTransaction = $this->gatewayTransactionService->findFirstTransaction($findCondition);

            if ($findTransaction->transaction_status !== "Success") {
                $dataInput['transaction_status'] = 'Fail';
            }
        }

        $this->gatewayTransactionService->updateTransaction($findCondition, $dataInput);
        $this->removeTransactionSession($this->gatewayKey, $payPalToken);

        return $this->redirectResponse($decodeValue, $this->gatewayKey, $statusInfo, $paymentStatus, $messageError, $paymentDetail);
    }

    public function cancel(Request $req){
        $gvcToken    = $req->input('gvctoken');
        $decodeValue = $this->decode($gvcToken);
        $findCondition = [
            'transaction_site_id'  => $decodeValue['site_id'],
            'transaction_order_id' => $decodeValue['order_id'],
            'transaction_type'     => $decodeValue['type'],
        ];
        $findTransaction = $this->gatewayTransactionService->findFirstTransaction($findCondition);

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
        $this->payPalCheckoutService->cancel($decodeValue['order_id'], $decodeValue['type']);

        return $this->redirectResponse($decodeValue, $this->gatewayKey, InfoStatus::ERROR, OrderStatus::FAIL, $message ,[] ,true);

    }
}
