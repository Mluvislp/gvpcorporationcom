<?php

namespace App\Services\Payment\PaymentGateway;

use App\Libraries\Paypal\PayPalClient;
use App\Repositories\PaymentGateway\GatewayTransactionRepository;

use App\Traits\LoggerTrait;
use App\Traits\SendmailTrait;
use Illuminate\Support\Arr;

class PayPalSmartButtonService
{
    use LoggerTrait;
    use SendmailTrait;

    const logFolder = 'paypal_smart_buttons_logs';

    private $gatewayTransactionRepository;

    public function __construct(GatewayTransactionRepository $gatewayTransactionRepository)
    {
        $this->gatewayTransactionRepository = $gatewayTransactionRepository;
    }

    /**
     * @param int $siteId
     * @return PayPalClient
     */
    private function getPayPalClient($siteId)
    {
        return new PayPalClient((int)$siteId);
    }

    public function createOrderPaypal($data, $description_type){
        $purchaseUnit = [
            'amount' => [
                'currency_code' => $data['currency'],
                'value'         => $data['total'],
            ],
        ];

        if (existAndNotEmpty($data, 'reference_id')) {
            $purchaseUnit['reference_id'] = $data['reference_id'];
        }

        $customId = json_encode([
            'site_id'  => $data['site_id'] ?? null,
            'id' => $data['order_id'] ?? null,
            'format_id' => $data['order_f_id'] ?? null,
            'type' => $description_type,
        ]);

        $purchaseUnit = [
            [
                'description' => "{$data['site_code']}_{$description_type} #{$data['order_f_id']}",
                'amount'      => [
                    'currency_code' => $data['currency'],
                    'value'         => (string)$data['total']
                ],
                'custom_id'   => strlen($customId) <= 127 ? $customId : substr($customId, 0, 124) . '...',
            ]
        ];

        $appCtx = [];
        if (!empty($data['return_url'])) $appCtx['return_url']                   = $data['return_url'];
        if (!empty($data['cancel_url'])) $appCtx['cancel_url']                   = $data['cancel_url'];
        if (!empty($data['brand_name'])) $appCtx['brand_name']                   = $data['brand_name'];
        //if (!empty($data['locale'])) $appCtx['locale']                           = $data['locale'];
        if (!empty($data['user_action'])) $appCtx['user_action']                 = $data['user_action'];
        if (!empty($data['shipping_preference'])) $appCtx['shipping_preference'] = $data['shipping_preference'];

        $body = [
            'intent'         => 'CAPTURE',
            'purchase_units' => $purchaseUnit,
        ];

        if (!empty($appCtx)) $body['application_context'] = $appCtx;

        if (!empty($data['payer'])) {
            $body['payer'] = $data['payer'];
        }

        $this->loggerPaypalSmartButtonPayment($data['order_id'], 'createOrderPaypal', $body);

        try {
            $PayPalRequestId = salt() . '-' . salt() . '-' . salt();
            $headers['PayPal-Request-Id'] = $PayPalRequestId;

            $client = $this->getPayPalClient($data['site_id'] ?? 0);
            $responsePaypalAPI = $client->request('POST', 'v2/checkout/orders', $body, $headers);

            $this->loggerPaypalSmartButtonPayment($data['order_id'], 'responsePaypalAPICreate', $responsePaypalAPI);

            return $this->normalizeOrderResponse($responsePaypalAPI);
        } catch (\Throwable $e) {
            $logdata = [
                'message' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
                'trace' => $e->getTraceAsString(),
            ];
            $this->loggerPaypalSmartButtonPayment($data['order_id'], 'errorCreateOrderPaypal', $logdata);
            return $this->errorEnvelope($e);
        }
    }

    public function captureOrder(string $orderId, $payPalOrderId, $siteId, ?string $idempotencyKey = null): array
    {
        try {
            $headers = [];
            if ($idempotencyKey) {
                $headers['PayPal-Request-Id'] = $idempotencyKey;
            }

            $this->loggerPaypalSmartButtonPayment($orderId, 'captureOrder', $headers);

            $client = $this->getPayPalClient($siteId);
            $res = $client->request('POST', "v2/checkout/orders/{$payPalOrderId}/capture", [], $headers);
            $normalized = $this->normalizeCaptureResponse($res, $siteId);
            
            $normalized['message'] = $normalized['success']
                ? 'Payment captured successfully.'
                : 'Payment not completed.';
            $this->loggerPaypalSmartButtonPayment($orderId, 'captureOrderSuccess', $normalized);
            return $normalized;

        } catch (\Throwable $e) {
            $logdata = [
                'message' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
                'trace' => $e->getTraceAsString(),
            ];
            $this->loggerPaypalSmartButtonPayment($orderId, 'errorCaptureOrder', $logdata);
            return $this->errorEnvelope($e);
        }
    }

    protected function normalizeOrderResponse(array $res): array
    {
        $id     = $res['id']     ?? null;
        $status = $res['status'] ?? null;
        
        return [
            'success'     => in_array($status, ['CREATED','APPROVED'], true),
            'id'          => $id,
            'status'      => $status,
            'links'       => $res['links'] ?? [],
            'raw'         => $res,
        ];
    }

    protected function normalizeCaptureResponse(array $res, $siteId): array
{
    $id     = Arr::get($res, 'id');
    $status = Arr::get($res, 'status');

    $pu0 = Arr::get($res, 'purchase_units.0', []);

    $shipping = Arr::get($pu0, 'shipping');

    $capturesRaw = Arr::get($pu0, 'payments.captures', []);
    $captures = [];
    foreach ($capturesRaw as $c) {
        $captures[] = [
            'id'                             => Arr::get($c, 'id'),
            'status'                         => Arr::get($c, 'status'),
            'amount'                         => Arr::get($c, 'amount'),
            'final_capture'                  => Arr::get($c, 'final_capture'),
            'seller_protection'              => Arr::get($c, 'seller_protection'),
            'seller_receivable_breakdown'    => Arr::get($c, 'seller_receivable_breakdown'),
            'links'                          => Arr::get($c, 'links', []),
            'create_time'                    => Arr::get($c, 'create_time'),
            'update_time'                    => Arr::get($c, 'update_time'),
        ];
    }

    $firstCapture = Arr::get($captures, '0', null);
    $capture_id          = Arr::get($firstCapture, 'id');
    $capture_status      = Arr::get($firstCapture, 'status');
    $capture_amount      = Arr::get($firstCapture, 'amount');
    $capture_create_time = Arr::get($firstCapture, 'create_time');
    $capture_update_time = Arr::get($firstCapture, 'update_time');
    $seller_receivable_breakdown = Arr::get($firstCapture, 'seller_receivable_breakdown');

    $payer          = Arr::get($res, 'payer');
    $payment_source = Arr::get($res, 'payment_source');

    if($capture_status === 'PENDING') {
        $siteEmailSetup = ReturnSiteInfo($siteId);

        $sendTo = 'thamle@mobcec.com';
        $mailSubject = date('M/d/Y H:i:s', time() + ReturnSiteTimeZone($siteId))." IMPORTANT: CHECK TRANSACTION PENGING PAYPAL INFORMATION";
        $template_pending = "Transaction ID (PayPal): " . $capture_id . " is pending. Please check the transaction.";

        $sendFrom = [
            'from_email'      => $siteEmailSetup['from_email'],
            'from_brand_name' => $siteEmailSetup['brand_name']
        ];
        $this->sendEmail($sendTo, $mailSubject, $template_pending, $sendFrom, '', []);
    }

    return [
        'success'   => ($capture_status === 'COMPLETED' || $capture_status === 'PENDING'),
        'id'        => $id,          
        'status'    => $status,      
        'shipping'  => $shipping,    
        'captures'  => $captures,   
        'payer'     => $payer,
        'payment_source' => $payment_source,

        'capture' => [
            'id'                           => $capture_id,
            'status'                       => $capture_status,
            'amount'                       => $capture_amount,
            'create_time'                  => $capture_create_time,      
            'update_time'                  => $capture_update_time,     
            'seller_receivable_breakdown'  => $seller_receivable_breakdown,
        ],

        'raw' => $res,
    ];
}


    protected function errorEnvelope(\Throwable $e): array
    {
        $http = null;
        $ppCode = null;
        $ppMsg = 'An unexpected error occurred while communicating with PayPal.';
        $ppDetails = null;

        $rawMsg = $e->getMessage();

        if (preg_match('/\[(\d{3})\]:\s*(\{.*\})$/s', $rawMsg, $m)) {
            $http = (int) $m[1];
            $json = json_decode($m[2], true);
            if (json_last_error() === JSON_ERROR_NONE) {
                $ppCode    = $json['name'] ?? ($json['error'] ?? null);
                $ppMsg     = $json['message'] ?? ($json['error_description'] ?? $ppMsg);
                $ppDetails = $json['details'] ?? null;

                $ppMsg = $this->friendlyMessage($ppCode, $http, $ppMsg, $ppDetails);
            }
        } else {
            $ppMsg = 'Failed to reach PayPal API: ' . $rawMsg;
        }

        return [
            'success' => false,
            'message' => $ppMsg, 
            'error'   => [
                'code'        => $ppCode,
                'message'     => $ppMsg,  
                'details'     => $this->stringifyDetails($ppDetails), 
                'http_status' => $http,
            ],
        ];
    }

    protected function stringifyDetails($details): ?string
    {
        if (!$details) return null;

        if (is_array($details)) {
            $parts = [];
            foreach ($details as $d) {
                $issue = $d['issue'] ?? null;
                $desc  = $d['description'] ?? null;
                $field = $d['field'] ?? null;

                $segment = '';
                if ($issue) $segment .= $issue;
                if ($desc)  $segment .= ($segment ? ' - ' : '') . $desc;
                if ($field) $segment .= ($segment ? ' (field: ' : 'field: ') . $field . ($segment ? ')' : '');

                if ($segment) $parts[] = $segment;
            }
            if (!empty($parts)) return implode('; ', $parts);
        }

        return is_string($details) ? $details : json_encode($details);
    }

    protected function friendlyMessage(?string $code, ?int $http, string $default, $details = null): string
    {
        $code = $code ? strtoupper($code) : null;

        $firstIssue = null;
        if (is_array($details) && !empty($details[0]['issue'])) {
            $firstIssue = strtoupper((string) $details[0]['issue']);
        }

        $map = [
            'INVALID_REQUEST'  => 'The request is invalid. Please verify the payload and headers.',
            'UNPROCESSABLE_ENTITY' => 'The request is semantically incorrect or failed business validation.',
            'INVALID_CREDENTIALS'  => 'Invalid API credentials. Check client ID/secret and environment (sandbox/live).',
            'AUTHENTICATION_FAILURE' => 'Authentication failed. Please re-check your credentials.',
            'PERMISSION_DENIED'     => 'Permission denied. Your account or application is not allowed to perform this action.',
            'RESOURCE_NOT_FOUND'    => 'The requested resource does not exist.',
            'INTERNAL_SERVER_ERROR' => 'PayPal encountered an internal error. Please try again later.',
            'RATE_LIMIT_REACHED'    => 'Rate limit reached. Please slow down and retry later.',
        ];

        $issueMap = [
            'PAYEE_NOT_ENABLED_FOR_CARD_PROCESSING' =>
                'The merchant account is not enabled for card processing. Please contact PayPal Merchant Support.',
            'CARD_DECLINED' =>
                'The card was declined by the issuer. Please try another payment method.',
            'CANNOT_PAY_SELF' =>
                'Payer and payee cannot be the same account.',
            'AMOUNT_MISMATCH' =>
                'Amount mismatch. Please verify the order amount and capture payload.',
            'DUPLICATE_REQUEST_ID' =>
                'Duplicate PayPal-Request-Id. Reusing the same idempotency key returned the original result.',
        ];

        if ($firstIssue && isset($issueMap[$firstIssue])) {
            return $issueMap[$firstIssue];
        }

        if ($code && isset($map[$code])) {
            return $map[$code];
        }

        if ($http === 401) {
            return 'Unauthorized: Invalid or expired access token. Re-authenticate with PayPal.';
        }
        if ($http === 403) {
            return 'Forbidden: Your account lacks required permissions or features for this operation.';
        }
        if ($http === 404) {
            return 'Not found: The specified resource cannot be located.';
        }
        if ($http === 422 && $firstIssue) {
            return $default ?: 'Request cannot be processed due to business rules.';
        }

        return $default ?: 'An unknown error occurred.';
    }
}
