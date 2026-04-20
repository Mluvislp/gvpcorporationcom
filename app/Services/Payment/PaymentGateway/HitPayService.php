<?php

namespace App\Services\Payment\PaymentGateway;

use App\Traits\LoggerTrait;
use Illuminate\Support\Facades\Http;

class HitPayService
{
    use LoggerTrait;

    const LOG_FOLDER = 'hitpay_logs';

    protected function getApiBaseUrl(): string
    {
        $env = config('gateway.hitpay.environment', 'sandbox');
        $map = config('gateway.hitpay.api_base_url');
        return ($env === 'live' ? $map['live'] : $map['sandbox']);
    }

    protected function getJsSrc(): string
    {
        $env = config('gateway.hitpay.environment', 'sandbox');
        $map = config('gateway.hitpay.js_src');
        return ($env === 'live' ? $map['live'] : $map['sandbox']);
    }

    public function getClientJsSrc(): string
    {
        return $this->getJsSrc();
    }

    protected function sign(array $payload): string
    {
        ksort($payload);
        $query = http_build_query($payload);
        $salt = (string) config('gateway.hitpay.salt');
        return hash_hmac('sha256', $query, $salt);
    }

    public function createPayment(array $payload, $description_type): array
    {
        $apiKey = (string) config('gateway.hitpay.api_key');
        $endpoint = rtrim($this->getApiBaseUrl(), '/') . '/v1/payment-requests';

        $signPayload = [
            'amount' => number_format((float)$payload['total'], 2, '.', ''),
            'currency' => $payload['currency'],
            'email' => $payload['user_email'],
        ];

        if (isset($payload['payment_methods'])) {
            $signPayload['payment_methods'] = $payload['payment_methods'];
        }

        $signPayload['reference_number'] = "{$payload['site_code']}_{$description_type} #{$payload['order_f_id']}";
        $signPayload['redirect_url'] = $payload['redirect_url'];

        if (!empty($payload['billing_data'])) {
            $signPayload['billing_data'] = $payload['billing_data'];
        }

        if (!empty($payload['name'])) {
            $signPayload['name'] = $payload['name'];
        }

        if (!empty($payload['user_email'])) {
            $signPayload['email'] = $payload['user_email'];
        }

        $signature = $this->sign($signPayload);
        $body = array_merge($signPayload, [ 'signature' => $signature ]);

        try {
            $this->loggerHitPayPayment($payload['order_id'], 'createPayment_request', [ 'endpoint' => $endpoint, 'body' => $body ]);

            $res = Http::withHeaders([
                'X-BUSINESS-API-KEY' => $apiKey,
                'Accept' => 'application/json',
            ])->asForm()->post($endpoint, $body);

            $json = $res->json();
            $this->loggerHitPayPayment($payload['order_id'], 'createPayment_response', [ 'status' => $res->status(), 'body' => $json ]);

            if ($res->successful() && isset($json['id'])) {
                return [ 
                    'status' => true,
                    'data' => $json 
                ];
            }

            return [ 
                'status' => false, 
                'message' => $json['message'] ?? 'Create payment failed' 
            ];
        } catch (\Throwable $e) {
            $this->loggerHitPayPayment($payload['order_id'], 'createPayment_exception', [
                'gateway' => 'hitpay', 'action' => 'createPayment_exception',
                'message' => $e->getMessage(), 'file' => $e->getFile(), 'line' => $e->getLine(),
            ]);
            
            return [ 
                'status' => false, 
                'message' => 'Unexpected error when creating payment' 
            ];
        }
    }

    public function verifyWebhook(array $payload, string $providedSignature): bool
    {
        if (isset($payload['hmac'])) {
            unset($payload['hmac']);
        }
        $calc = $this->sign($payload);
        return hash_equals($calc, $providedSignature);
    }

    public function getPaymentRequestDetail(string $requestId): array
    {
        $apiKey = (string) config('gateway.hitpay.api_key');
        $base   = rtrim($this->getApiBaseUrl(), '/');

        try {
            $chargesUrl = $base . '/v1/charges';
            $paymentRequestUrl = $base . '/v1/payment-requests/' . urlencode($requestId);

            $query = [ 'payment_request_id' => $requestId, 'per_page' => 10 ];
            $this->loggerHitPayPayment($requestId, 'parallel_request_start', [ 'charges' => $chargesUrl, 'payment_request' => $paymentRequestUrl, 'query' => $query ]);

            $responses = Http::pool(function ($pool) use ($apiKey, $chargesUrl, $paymentRequestUrl, $query) {
                return [
                    $pool->withHeaders([
                        'X-BUSINESS-API-KEY' => $apiKey,
                        'Accept' => 'application/json',
                    ])->get($chargesUrl, $query),

                    $pool->withHeaders([
                        'X-BUSINESS-API-KEY' => $apiKey,
                        'Accept' => 'application/json',
                    ])->get($paymentRequestUrl),
                ];
            });

            $chargesRes = $responses[0];
            $paymentReqRes = $responses[1];

            $chargesJson = $chargesRes->json();
            $paymentReqJson = $paymentReqRes->json();

            $this->loggerHitPayPayment($requestId, 'parallel_response', [
                'charges' => $chargesJson,
                'payment_request' => $paymentReqJson,
            ]);

            $firstCharge = (is_array($chargesJson) && isset($chargesJson['data'][0])) ? $chargesJson['data'][0] : null;

            $paymentMethod = $firstCharge && isset($firstCharge['payment_method']) ? $firstCharge['payment_method'] : [];
            $pmData = isset($paymentMethod['data']) ? $paymentMethod['data'] : [];
            $closedAt = isset($firstCharge['closed_at']) ? $firstCharge['closed_at'] : null;

            $mappedCharge = $firstCharge ? [
                'charge_id'           => isset($firstCharge['id']) ? $firstCharge['id'] : null,
                'status'              => isset($firstCharge['status']) ? strtolower((string) $firstCharge['status']) : null,
                'amount'              => isset($firstCharge['amount']) ? $firstCharge['amount'] : null,
                'currency'            => isset($firstCharge['currency']) ? strtoupper((string) $firstCharge['currency']) : null,
                'payment_request_id'  => isset($firstCharge['payment_request_id']) ? $firstCharge['payment_request_id'] : null,
                'brand'               => isset($pmData['brand']) ? $pmData['brand'] : (isset($paymentMethod['name']) ? $paymentMethod['name'] : null),
                'last4'               => isset($pmData['last4']) ? $pmData['last4'] : null,
                'country_code'        => isset($pmData['country_code']) ? $pmData['country_code'] : null,
                'transaction_date'    => $closedAt ? date('Y-m-d H:i:s', strtotime($closedAt)) : null,
                'customer'            => [
                    'name'  => isset($firstCharge['customer']['name']) ? $firstCharge['customer']['name'] : null,
                    'email' => isset($firstCharge['customer']['email']) ? $firstCharge['customer']['email'] : null,
                    'phone' => isset($firstCharge['customer']['phone_number']) ? $firstCharge['customer']['phone_number'] : null,
                ],
            ] : null;

            // Determine final status: prefer charge status; fallback to payment-request status
            $chargeStatus = $mappedCharge['status'] ?? null;
            $prStatus = isset($paymentReqJson['status']) ? strtolower((string) $paymentReqJson['status']) : null;
            $finalStatus = $chargeStatus ?? $prStatus;

            $isSuccess = in_array((string) $finalStatus, ['succeeded','completed','success','paid'], true);

            $data = [
                'charge_id'          => $mappedCharge['charge_id'] ?? null,
                'status'             => $finalStatus,
                'amount'             => $mappedCharge['amount'] ?? ($paymentReqJson['amount'] ?? null),
                'currency'           => $mappedCharge['currency'] ?? ($paymentReqJson['currency'] ?? null),
                'payment_request_id' => $requestId,
                'brand'              => $mappedCharge['brand'] ?? null,
                'last4'              => $mappedCharge['last4'] ?? null,
                'country_code'       => $mappedCharge['country_code'] ?? null,
                'customer'           => $mappedCharge['customer'] ?? null,
                'transaction_date'   => $mappedCharge['transaction_date'] ?? null,
                'raw'                => [
                    'charge'           => $firstCharge,
                    'payment_request'  => $paymentReqJson,
                ],
            ];

            return [ 'status' => true, 'data' => $data, 'is_success' => $isSuccess ];
        } catch (\Throwable $e) {
            $this->loggerHitPayPayment($requestId, 'parallel_exception', [
                'message' => $e->getMessage(), 'file' => $e->getFile(), 'line' => $e->getLine(),
            ]);
            return [ 'status' => false, 'message' => 'Unexpected error when retrieving payment detail' ];
        }
    }
}


