<?php

namespace App\Http\Controllers\Web\Gateway;

use App\Http\Controllers\BaseController;
use App\Http\Requests\Web\Payment\CreateHitPayPaymentRequest;
use App\Libraries\CurrencyApi\CurrencyApi;
use App\Libraries\CurrencyApi\Exceptions\CurrencyApiException;
use App\Services\BillingInfoService;
use App\Services\MakePaymentService;
use App\Services\OrderService;
use App\Services\Payment\GatewayService;
use App\Services\Payment\PaymentGateway\GatewayTransactionService;
use App\Services\Payment\PaymentGateway\HitPayService;
use App\Services\SiteConfigService;
use App\Traits\CreditCardTrait;
use App\Traits\HttpTrait;
use App\Traits\JWTTokenTrait;
use App\Traits\SessionTrait;
use App\Utils\GatewayKey;
use App\Utils\InfoStatus;
use App\Utils\OrderStatus;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class HitPayPayNowController extends BaseController
{
    use JWTTokenTrait, CreditCardTrait, HttpTrait, SessionTrait;

    private $gatewayKey = GatewayKey::HITPAY_PAY_NOW;

    private $hitPayService;
    private $gatewayService;
    private $orderService;
    private $makePaymentService;
    private $gatewayTransactionService;
    private $siteConfigService;
    private $billingInfoService;

    public function __construct(HitPayService $hitPayService,
                                GatewayTransactionService $gatewayTransactionService,
                                GatewayService $gatewayService,
                                OrderService $orderService,
                                SiteConfigService $siteConfigService,
                                MakePaymentService $makePaymentService,
                                BillingInfoService $billingInfoService
    ){
        $this->gatewayService            = $gatewayService;
        $this->orderService              = $orderService;
        $this->siteConfigService         = $siteConfigService;
        $this->makePaymentService        = $makePaymentService;
        $this->hitPayService             = $hitPayService;
        $this->gatewayTransactionService = $gatewayTransactionService;
        $this->billingInfoService        = $billingInfoService;
    }

    public function createPayment (CreateHitPayPaymentRequest $req){
        $validated   = $req->validated();
        $gvcToken    = $req->input('gvctoken');
        $decodeValue = $this->decode($gvcToken);

        $gateway = $this->gatewayService->findGatewayByKey($this->gatewayKey);

        if (!$gateway) {
            $errMessage = "Gateway not support";
            return $this->redirectResponse($decodeValue, $this->gatewayKey, InfoStatus::ERROR, OrderStatus::FAIL, $errMessage);
        }

        $data['gvctoken']     = $gvcToken;
        $data['type_payment'] = $decodeValue['type'];
        $data['order_id']     = $decodeValue['order_id'];
        $data['order_f_id']   = $decodeValue['f_order_id'];
        
        // Convert currency from USD to SGD
        $originalAmount = floatval($decodeValue['total']);
        $sourceCurrency = config('gateway.currency.default', 'USD');
        $targetCurrency = 'SGD';
        
        try {
            if ($sourceCurrency === $targetCurrency) {
                $data['total'] = $originalAmount;
                $data['currency'] = $targetCurrency;
            } else {
                $api = new CurrencyApi();
                $response = $api->getRates($sourceCurrency, [$targetCurrency]);

                $this->loggerCurrencyConversion([
                    'type' => 'API HitPay convert currency',
                    'response_currency_api' => $response->toArray(),
                ]);
                
                if (!$response->isSuccess()) {
                    throw new CurrencyApiException('Unable to get exchange rate');
                }
                
                $exchangeRate = $response->getRate($targetCurrency);
                
                if ($exchangeRate === null) {
                    throw new CurrencyApiException("Exchange rate not found for {$targetCurrency}");
                }
                
                $convertedAmount = $originalAmount * $exchangeRate;
                
                $data['total'] = round($convertedAmount, 2);
                $data['currency'] = $targetCurrency;
            }
        } catch (CurrencyApiException $e) {
            return $this->sendError($e->getMessage() ?? 'Currency conversion failed for using PayNow. Please select another payment method.', [], 500);
        }

        $data['ip']            = $req->ip();
        $data['site_id']       = $decodeValue['site_id'];
        $data['site_code']     = ReturnSiteCode($decodeValue['site_id']);

        $data['payment_gateway_key']  = $this->gatewayKey;
        $data['payment_gateway_id']   = $gateway->gateway_id;
        $data['payment_gateway_name'] = $gateway->gateway_name;
        $data['payment_methods']      = ['paynow_online'];
        
        $data['redirect_url']    = route('payment.capture.hitpay-pay-now');
        $data['name']            = $validated['card_first_name'] . ' ' . $validated['card_last_name'];
        $data['billing_data']         = [
            'line1' => $validated['address'] ?? '',
            'city' => $validated['city'] ?? '',
            'country' => $validated['country_code'] ?? '',
            'state' => $validated['state'] ?? '',
            'postal_code' => $validated['zipcode'] ?? '',
        ];

        $type = $decodeValue['type'];
        $descriptionType = "Order";
        switch ($type){
            case config('generate.type_payment.apply') :
                if($this->orderService->checkOrderIsAdmin($decodeValue['site_id'], $decodeValue['order_id'])){
                    $data['total'] = 0.01;
                }
                $user_id = $this->orderService->getUserId($decodeValue['site_id'], $decodeValue['order_id']);
                $data['transaction_type'] = config('generate.type_transaction.apply');
                $this->orderService->setViewedStep4($data['site_id'], $data['order_id']);
                $orderUserEmail = $this->orderService->getUserEmail($decodeValue['site_id'], $decodeValue['order_id']);
                if ($orderUserEmail && !empty($orderUserEmail)) {
                    $data['user_email'] = $orderUserEmail;
                }                break;
            case config('generate.type_payment.make_payment') :
                $data['type_description'] = "Payment";
                $user_id = $this->makePaymentService->getUserId($decodeValue['site_id'], $decodeValue['order_id']);
                $data['transaction_type'] = config('generate.type_transaction.make_payment');
                $this->makePaymentService->setViewedStep4($data['site_id'], $data['order_id']);
                $orderUserEmail = $this->makePaymentService->getUserEmail($decodeValue['site_id'], $decodeValue['order_id']);
                if ($orderUserEmail && !empty($orderUserEmail)) {
                    $data['user_email'] = $orderUserEmail;
                }
                $descriptionType = "Payment";
                break;
        }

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

        $create = $this->hitPayService->createPayment($data, $descriptionType);

        if (!$create['status']) {
            return $this->sendError($create['message'] ?? 'Create payment failed', [], 500);
        }

        $hp = $create['data'];
        $paymentRequestId = $hp['id'];

        $this->gatewayTransactionService->createGatewayTransaction($data, $paymentRequestId);

        $this->setTransactionDetailSession($data, $paymentRequestId);

        return $this->sendResponse([
            'payment_request_id' => $paymentRequestId,
        ]);
    }

    public function capturePayment(Request $req){
        $gvcToken      = $req->input('gvctoken');
        $decodeValue   = $this->decode($gvcToken);

        $findCondition = [
            'transaction_site_id'  => $decodeValue['site_id'],
            'transaction_order_id' => $decodeValue['order_id'],
            'transaction_type'     => $decodeValue['type'],
        ];
        $findTransaction = $this->gatewayTransactionService->findFirstTransaction($findCondition);
        if (!$findTransaction) {
            $this->loggerHitPayPayment($decodeValue['order_id'], 'capturePayment_findTransaction_error', $findCondition);
            return $this->redirectError($decodeValue);
        }

        $paymentRequestId = $findTransaction->transaction_reference;
        $paymentDetail = $this->getTransactionSession($this->gatewayKey, $paymentRequestId);
        if (empty($paymentDetail) || !$paymentRequestId) {
            $this->loggerHitPayPayment($decodeValue['order_id'], 'capturePayment_paymentDetail_empty', []);
            return $this->redirectError($decodeValue);
        }

        $detail = $this->hitPayService->getPaymentRequestDetail($paymentRequestId);

        if ($detail['status']) {
            $statusStr = strtolower((string) ($detail['data']['status'] ?? ''));
            $isSuccess = in_array($statusStr, ['succeeded','completed','success','paid'], true);

            if ($isSuccess) {
                $paymentDetail['transactionID']    = $detail['data']['charge_id'] ?? $paymentRequestId;
                $paymentDetail['transactionDate']  = $detail['data']['transaction_date'] ?? null;
                $paymentDetail['cardLastNumber']  = $detail['data']['last4'] ?? "xxxx";
                $paymentDetail['cardType']         = $detail['data']['brand'] ?? '';

                $paymentStatus = OrderStatus::SUCCESS;
                $statusInfo    = InfoStatus::SUCCESS;
                $messageError  = '';

                $dataInput = [
                    'transaction_status' => 'Success',
                    'transaction_response' => json_encode($detail['data']['raw']),
                    'transaction_pay_date' => time(),
                ];
            } else {
                $paymentStatus = OrderStatus::FAIL;
                $statusInfo    = InfoStatus::ERROR;
                $messageError  = $detail['data']['message'] ?? 'Payment not successful';

                $dataInput = [
                    'transaction_fail_reason' => ($findTransaction->transaction_fail_reason ?? '') . ($messageError ?: ''),
                    'transaction_fail_count'  => $findTransaction->transaction_fail_count + 1,
                    'transaction_status'      => 'Fail',
                ];
            }
        } else {
            $paymentStatus = OrderStatus::FAIL;
            $statusInfo    = InfoStatus::ERROR;
            $messageError  = $detail['message'] ?? 'Unable to retrieve payment status';

            $dataInput = [
                'transaction_fail_reason' => ($findTransaction->transaction_fail_reason ?? '') . ($messageError ?: ''),
                'transaction_fail_count'  => $findTransaction->transaction_fail_count + 1,
                'transaction_status'      => 'Fail',
            ];
        }

        $this->gatewayTransactionService->updateTransaction($findCondition, $dataInput);
        $this->removeTransactionSession($this->gatewayKey, $paymentRequestId);
        return $this->redirectResponse($decodeValue, $this->gatewayKey, $statusInfo, $paymentStatus, $messageError, $paymentDetail);
    }
}
