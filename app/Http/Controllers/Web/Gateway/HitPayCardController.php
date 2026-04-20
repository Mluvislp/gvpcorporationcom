<?php

namespace App\Http\Controllers\Web\Gateway;

use App\Http\Controllers\BaseController;
use App\Http\Requests\Web\Payment\CreateHitPayPaymentRequest;
use App\Services\BillingInfoService;
use App\Services\MakePaymentService;
use App\Services\OrderService;
use App\Services\Payment\GatewayService;
use App\Services\Payment\PaymentGateway\GatewayTransactionService;
use App\Services\Payment\PaymentGateway\HitPayService;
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
use Illuminate\Support\Facades\Log;

class HitPayCardController extends BaseController
{
    use JWTTokenTrait, CreditCardTrait, HttpTrait, SessionTrait, SiteTrait;
    use LoggerTrait;

    private $gatewayKey = GatewayKey::HITPAY_CARD;

    private $gatewayService;
    private $orderService;
    private $makePaymentService;
    private $gatewayTransactionService;
    private $billingInfoService;
    private $hitPayService;

    public function __construct(
        GatewayService $gatewayService,
        OrderService $orderService,
        MakePaymentService $makePaymentService,
        GatewayTransactionService $gatewayTransactionService,
        BillingInfoService $billingInfoService,
        HitPayService $hitPayService
    ) {
        $this->gatewayService = $gatewayService;
        $this->orderService   = $orderService;
        $this->makePaymentService = $makePaymentService;
        $this->gatewayTransactionService = $gatewayTransactionService;
        $this->billingInfoService = $billingInfoService;
        $this->hitPayService = $hitPayService;
    }

    public function createPayment(CreateHitPayPaymentRequest $req)
    {
        $validated   = $req->validated();
        $gvcToken    = $validated['gvctoken'];
        $decodeValue = $this->decode($gvcToken);

        if (!empty($validated['_gl'])) {
            $this->setCrossDomainSession($validated['_gl']);
        }

        $gateway = $this->gatewayService->findGatewayByKey($this->gatewayKey);
        if (!$gateway) {
            $errMessage = "Gateway not support";
            return $this->redirectResponse($decodeValue, $this->gatewayKey, InfoStatus::ERROR, OrderStatus::FAIL, $errMessage);
        }

        $data = [];
        foreach ($validated as $keyValidated => $dataValidated){
            $data[$keyValidated]   = $dataValidated;
        }
        $data['gvctoken']             = $gvcToken;
        $data['type_payment']         = $decodeValue['type'];
        $data['total']                = $decodeValue['total'];
        $data['order_id']             = $decodeValue['order_id'];
        $data['order_f_id']           = $decodeValue['f_order_id'];
        $data['currency']             = config('gateway.currency.default');
        $data['ip']                   = $req->ip();
        $data['site_id']              = $decodeValue['site_id'];
        $data['site_code']            = ReturnSiteCode($decodeValue['site_id']);
        $data['payment_gateway_key']  = $this->gatewayKey;
        $data['payment_gateway_id']   = $gateway->gateway_id;
        $data['payment_gateway_name'] = $gateway->gateway_name;
        $data['redirect_url']         = route('payment.capture.hitpay-card');
        $data['payment_methods']      = ['card'];
        $data['name']                 = $validated['card_first_name'] . ' ' . $validated['card_last_name'];
        $data['billing_data']         = [
                'line1' => $validated['address'] ?? '',
                'city' => $validated['city'] ?? '',
                'country' => $validated['country_code'] ?? '',
                'state' => $validated['state'] ?? '',
                'postal_code' => $validated['zipcode'] ?? '',
        ];

        $type = $decodeValue['type'];
        $descriptionType = "Order";
        switch ($type) {
            case config('generate.type_payment.apply'):
                if ($this->orderService->checkOrderIsAdmin($decodeValue['site_id'], $decodeValue['order_id'])) {
                    $data['total'] = 1;
                }
                $user_id = $this->orderService->getUserId($decodeValue['site_id'], $decodeValue['order_id']);
                $data['transaction_type'] = config('generate.type_transaction.apply');
                $this->orderService->setViewedStep4($data['site_id'], $data['order_id']);
                $orderUserEmail = $this->orderService->getUserEmail($decodeValue['site_id'], $decodeValue['order_id']);
                if ($orderUserEmail && !empty($orderUserEmail)) {
                    $data['user_email'] = $orderUserEmail;
                }
                break;
            case config('generate.type_payment.make_payment'):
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

    public function capturePayment(Request $req)
    {
        $gvcToken    = $req->input('gvctoken');
        $decodeValue = $this->decode($gvcToken);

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

    public function webhook(Request $req)
    {
        $payload = $req->all();
        $hmac = $payload['hmac'] ?? '';
        if (!$hmac || !$this->hitPayService->verifyWebhook($payload, $hmac)) {
            return response()->json(['status' => 'invalid'], 400);
        }

        // reference_number format: siteId-orderId-type
        $reference = $payload['reference_number'] ?? '';
        $parts = explode('-', (string) $reference);
        if (count($parts) !== 3) {
            return response()->json(['status' => 'ignored']);
        }
        [$siteId, $orderId, $type] = $parts;

        $findCondition = [
            'transaction_site_id'  => $siteId,
            'transaction_order_id' => $orderId,
            'transaction_type'     => $type,
        ];

        $findTransaction = $this->gatewayTransactionService->findFirstTransaction($findCondition);
        if (!$findTransaction) {
            return response()->json(['status' => 'not_found'], 404);
        }

        $status = strtolower((string) ($payload['status'] ?? ''));
        if (in_array($status, ['completed','succeeded','success'])) {
            $dataInput = [
                'transaction_status' => 'Success',
                'transaction_response' => json_encode($payload),
                'transaction_pay_date' => time(),
            ];
        } else {
            $dataInput = [
                'transaction_fail_reason' => ($findTransaction->transaction_fail_reason ?? '') . ($payload['message'] ?? ''),
                'transaction_fail_count'  => $findTransaction->transaction_fail_count + 1,
            ];
            if ($findTransaction->transaction_status !== 'Success') {
                $dataInput['transaction_status'] = 'Fail';
            }
        }

        $this->gatewayTransactionService->updateTransaction($findCondition, $dataInput);
        return response()->json(['status' => 'ok']);
    }
}

