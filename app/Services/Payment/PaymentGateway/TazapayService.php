<?php

namespace App\Services\Payment\PaymentGateway;

use App\Libraries\Tazapay\TazapayApi;
use App\Libraries\Tazapay\TazapayStatus;
use Illuminate\Support\Str;
use App\Traits\LoggerTrait;

class TazapayService
{
    use LoggerTrait;

    /**
     * @param int $siteId
     * @return TazapayApi
     */
    private function getTazapayApi($siteId)
    {
        return new TazapayApi((int)$siteId);
    }

    public function createPayin(array $params): array
    {
        try{
            $orderId = $params['order_id'];
            $amount   = (int) ($params['total'] * 100);

            $payload = [
                'amount'   => $amount,
                'invoice_currency' => config('gateway.currency.default'),
                'idempotency_key' => (string) $orderId,
                'customer_details' => [
                    'name'   => $params['user_infor']['name'],
                    'email'  => $params['user_infor']['email'],
                    'country'=>  $params['user_infor']['country'],
                ],
                'transaction_description' => $params['transaction_description'],
                'reference_id' => "{$params['order_f_id']}",
                'success_url' => route('payment.tazapay-card.retrieve') . '?gvctoken=' . $params['gvcToken'],
                'cancel_url' => route('payment.tazapay-card.retrieve') . '?gvctoken=' . $params['gvcToken'],
                'metadata'    => [
                    "site_id" => $params['site_id'],
                    "type" => $params['description_type'] == 'Payment' ? 'payment' : 'apply',
                    "id" => $params['order_id']
                ],
            ];

            $this->loggerTazapayCard(['type' => 'createPayin', 'payload' => $payload]);

            $api = $this->getTazapayApi($params['site_id'] ?? 0);
            $res = $api->createPayin($payload);
            
            $this->loggerTazapayCard(['type' => 'createPayinResponse', 'response' => $res]);

            $clientToken = data_get($res, 'data.client_token') ?? data_get($res, 'client_token');
            
            if (!$clientToken) {
                $this->loggerTazapayCard(['type' => 'createPayinError', 'error' => [
                    'message' => 'Missing client_token',
                ]]);
                return [
                    'status'    => false,
                    'message'   => 'Missing client_token',
                ];
            }

            return [
                'status'    => true,
                'data'      => $clientToken,
                'payin'     => $res['data'] ?? $res,
                'order_id'  => $orderId,
            ];
        }catch(\Exception $e){
            $this->loggerTazapayCard([
                'type' => 'createPayinError',
                'error' => [
                    'message' => $e->getMessage(),
                    'code' => $e->getCode(),
                    'file' => $e->getFile(),
                    'line' => $e->getLine(),
                    'previous' => $e->getPrevious() ? [
                        'message' => $e->getPrevious()->getMessage(),
                        'code' => $e->getPrevious()->getCode(),
                        'file' => $e->getPrevious()->getFile(),
                        'line' => $e->getPrevious()->getLine()
                    ] : null
                ],
                'params' => $params ?? []
            ]);

            return [
                'status'    => false,
                'message'   => $e->getMessage(),
            ];
        }
    }

    public function fetchPayin(string $payinId, $siteId = 0): array
    {
        try{
            $result = [
                'status'          => false,
                'threeDSupport'   => false,
                'isEnrolled'      => false,
                'isPassed3d'      => false,
                'transactionID'   => '',
                'transactionDate' => '',
                'cardFirstNumber' => '',
                'cardMiddleNumber' => '',
                'cardLastNumber'  => '',
                'cardName'        => '',
                'cardType'        => '',
                'message'         => '',
                'api_response'    => '',
                'billing_data'    => '',
                'customer_details'=> '',
            ];

            $this->loggerTazapayCard(['type' => 'fetchPayin', 'payinId' => $payinId]);

            $api = $this->getTazapayApi($siteId);
            $res = $api->fetchPayin($payinId);

            $this->loggerTazapayCard(['type' => 'fetchPayin', 'response' => $res]);

            $data = $res['data'] ?? [];
            $status = $data['status'] ?? '';
            
            $result['transactionID']   = $data['id'] ?? '';
            $result['transactionDate'] = $data['created_at'] ?? '';
            $result['billing_data']    = $data['billing_details'] ?? '';
            $result['customer_details'] = $data['customer_details'] ?? '';
            $result['api_response']    = $res['data'] ?? $res;
            $paymentAttempts = $data['payment_attempts'] ?? [];
            $paymentMethodDetailsGeneral = $data['payment_method_details'] ?? [];
 
            $lastAttempt = end($paymentAttempts);

            if(!empty($lastAttempt)){
                $paymentMethodDetails = $lastAttempt['payment_method_details'] ?? [];
            }

            $paymentMethodDetails = $lastAttempt['payment_method_details'] ?? [];
            $cardDetails = $paymentMethodDetails['card'] ?? [];

            $result['cardFirstNumber'] = substr($cardDetails['first6'] ?? '', 0, 4);
            $result['cardMiddleNumber'] = substr($cardDetails['first6'] ?? '', -2);
            $result['cardLastNumber']  = $cardDetails['last4'] ?? '';
            $result['cardType']        = ucfirst($cardDetails['scheme'] ?? '');

            if (empty($result['cardType'])) {
                $cardGeneralDetails = $paymentMethodDetailsGeneral['card'] ?? [];
                if (!empty($cardGeneralDetails)) {
                    $result['cardType'] = ucfirst($cardGeneralDetails['card_scheme'] ?? '');
                }
            }
            
            $result['cardName']        = $cardDetails['cardholder_name'] ?? '';

            $threeDSecure = $cardDetails['three_d_secure'] ?? [];
            $result['isEnrolled']    = !empty($threeDSecure);
            $result['threeDSupport'] = !empty($threeDSecure['version']);

            switch($status){
                case TazapayStatus::SUCCEEDED:
                    $result['isPassed3d'] = !empty($threeDSecure['eci']) ? true : (!empty($threeDSecure['authentication_flow']) ? true : false);
                    $result['status'] = true;
                    break;
                default:
                    $result['message'] = (is_array($lastAttempt) && existAndNotEmpty($lastAttempt, 'status_description')) ? $lastAttempt['status_description'] : 'An error occurred while processing your payment.';
                    break;
            }

            return $result;
        }catch(\Exception $e){
            $this->loggerTazapayCard(['type' => 'fetchPayinError', 'error' => [
                'message' => $e->getMessage(),
                'code' => $e->getCode(),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
                'previous' => $e->getPrevious() ? [
                    'message' => $e->getPrevious()->getMessage(),
                    'code' => $e->getPrevious()->getCode(),
                    'file' => $e->getPrevious()->getFile(),
                    'line' => $e->getPrevious()->getLine()
                ] : null
            ]]);

            return [
                'status'  => false,
                'message' => $e->getMessage(),
            ];
        }
    }

    public function createSession(array $params): array
    {
        try{
            $orderId = $params['order_id'];
            $amount   = (int) ($params['total'] * 100);

            $payload = [
                'amount'   => $amount,
                'invoice_currency' => config('gateway.currency.default'),
                'idempotency_key' => (string) $orderId,
                'customer_details' => [
                    'name'   => $params['order_user_name'] ?? "",
                    'email'  => $params['order_user_email'] ?? "",
                    'country'=>  $params['order_user_country'] ?? "US",
                ],
                'transaction_description' => "{$params['site_code']}_{$params['description_type']} #{$params['order_f_id']}",
                'success_url' => route('payment.tazapay.retrieve') . '?gvctoken=' . $params['gvcToken'],
                'cancel_url' => route('payment.tazapay.retrieve') . '?gvctoken=' . $params['gvcToken'],
                'metadata' => [
                    "site_id" => $params['site_id'],
                    "type" => $params['description_type'] == 'Payment' ? 'payment' : 'apply',
                    "id" => $params['order_id']
                ],
            ];
            
            $this->loggerTazapayCheckout(['type' => 'createCheckout', 'payload' => $payload]);

            $api = $this->getTazapayApi($params['site_id'] ?? 0);
            $res = $api->createCheckout($payload);

            $this->loggerTazapayCheckout(['type' => 'createCheckoutResponse', 'response' => $res]);

            $token = data_get($res, 'data.token') ?? data_get($res, 'data.client_token');
            if (!$token) {
                return [
                    'status'    => false,
                    'message'   => 'Missing SDK token',
                ];
            }

            return [
                'status'    => true,
                'data'     => $token,
                'session'   => $res['data'] ?? $res,
                'order_id'  => $orderId,
            ];
        }catch(\Exception $e){
            $this->loggerTazapayCheckout([
                'type' => 'createCheckoutError',
                'error' => [
                    'message' => $e->getMessage(),
                    'code' => $e->getCode(),
                    'file' => $e->getFile(),
                    'line' => $e->getLine(),
                    'previous' => $e->getPrevious() ? [
                        'message' => $e->getPrevious()->getMessage(),
                        'code' => $e->getPrevious()->getCode(),
                        'file' => $e->getPrevious()->getFile(),
                        'line' => $e->getPrevious()->getLine()
                    ] : null
                ],
                'params' => $params ?? []
            ]);

            return [
                'status'    => false,
                'message'   => $e->getMessage(),
            ];
        }
    }
    
    public function fetchCheckout(string $checkoutId, $siteId = 0): array
    {
        try{
            $result = [
                'status'          => false,
                'transactionID'   => '',
                'transactionDate' => '',
                'cardLastNumber'  => 'xxxx',
                'message'         => '',
                'api_response'    => '',
                'billing_data'    => '',
                'customer_details'=> '',
                'payment_method'  => '',
            ];

            $this->loggerTazapayCheckout(['type' => 'fetchCheckout', 'checkoutId' => $checkoutId]);

            $api = $this->getTazapayApi($siteId);
            $res = $api->fetchCheckout($checkoutId);

            $this->loggerTazapayCheckout(['type' => 'fetchCheckoutResponse', 'response' => $res]);

            $data = $res['data'] ?? [];
            $status = $data['payment_status'] ?? '';
            
            $result['transactionID']   = $data['id'] ?? '';
            $result['transactionDate'] = $data['created_at'] ?? '';
            $result['customer_details'] = $data['customer_details'] ?? '';
            $result['payment_method'] = $data['payment_method'] ?? '';
            $result['api_response']    = $res['data'] ?? $res;

            $paymentAttempts = $data['payment_attempts'] ?? [];

            $lastAttempt = [];

            if (!empty($paymentAttempts)) {
                $succeededAttempts = array_filter($paymentAttempts, function($attempt) {
                    return isset($attempt['status']) && $attempt['status'] === 'succeeded';
                });

                if (!empty($succeededAttempts)) {
                    usort($succeededAttempts, function($a, $b) {
                        return strtotime($b['created_at']) <=> strtotime($a['created_at']);
                    });
                    $lastAttempt = $succeededAttempts[0];
                } else {
                    usort($paymentAttempts, function($a, $b) {
                        return strtotime($b['created_at']) <=> strtotime($a['created_at']);
                    });
                    $lastAttempt = $paymentAttempts[0];
                }
            }

            if(!empty($lastAttempt)){
                $paymentMethodDetails = $lastAttempt['payment_method_details'] ?? [];
                $cardDetails = $paymentMethodDetails['card'] ?? [];
    
                if(!empty($cardDetails)){
                    $result['cardFirstNumber'] = substr($cardDetails['first6'] ?? '', 0, 4);
                    $result['cardMiddleNumber'] = substr($cardDetails['first6'] ?? '', -2);
                    $result['cardLastNumber']  = $cardDetails['last4'] ?? '';
                    $result['cardType']        = ucfirst($cardDetails['scheme'] ?? '');
                    $result['cardName']        = $cardDetails['cardholder_name'] ?? '';
    
                    $threeDSecure = $cardDetails['three_d_secure'] ?? [];
                    $result['isEnrolled']    = !empty($threeDSecure);
                    $result['threeDSupport'] = !empty($threeDSecure);
                }
            }

            switch($status){
                case TazapayStatus::SUCCEEDED:
                case TazapayStatus::PAID:
                    if(!empty($cardDetails) && isset($threeDSecure)){
                        $result['isPassed3d'] = !empty($threeDSecure['eci']) ? true : (!empty($threeDSecure['authentication_flow']) ? true : false);
                    }
                    $result['status'] = true;
                    break;
                default:
                    $errorMsg = $data['payment_status_description'] ?? '';
                    if (empty($errorMsg)) {
                        $failedAttempts = array_filter($paymentAttempts, function($attempt) {
                            return isset($attempt['status']) && $attempt['status'] === 'failed';
                        });
                        if (!empty($failedAttempts)) {
                            usort($failedAttempts, function($a, $b) {
                                return strtotime($b['created_at']) <=> strtotime($a['created_at']);
                            });
                            $latestFailed = $failedAttempts[0];
                            $errorMsg = $latestFailed['status_description'] ?? '';
                        }
                    }
                    if (empty($errorMsg)) {
                        $errorMsg = 'An error occurred while processing your payment.';
                    }
                    $result['message'] = $errorMsg;
                    break;
            }

            return $result;
        }catch(\Exception $e){
            $this->loggerTazapayCheckout(['type' => 'fetchCheckoutError', 'error' => [
                'message' => $e->getMessage(),
                'code' => $e->getCode(),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
                'previous' => $e->getPrevious() ? [
                    'message' => $e->getPrevious()->getMessage(),
                    'code' => $e->getPrevious()->getCode(),
                    'file' => $e->getPrevious()->getFile(),
                    'line' => $e->getPrevious()->getLine()
                ] : null
            ]]);

            return [
                'status'  => false,
                'message' => $e->getMessage(),
            ];
        }
    }
}
