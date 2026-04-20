<?php
namespace App\Libraries\WorldPay;
use App\Libraries\WorldPay\RestApi;
use App\Traits\LoggerTrait;
/**
 * @property RestApi worldPayApi
 */
class WorldPayApi
{
    use LoggerTrait;
    
    public function __construct($apiConfig = null)
    {
        $this->worldPayApi = new RestApi($apiConfig);
    }

    public function createPayment($params = null){
        return $this->worldPayApi->post('/api/payments', $params);
    }

    public function createPaymentCard(
        $transactionReference,
        $sessionHref,
        $amount,
        $currency = 'USD',
        $cardHolderName = null,
        $billingAddress = null,
        $siteId = '',
        $browser = null,
        $ipAddress = null,
        $user = null,
        $gvcToken = null
    ){
        $siteUrl = '';
        if (!empty($siteId)) {
            $domain = ReturnDomain($siteId);
            if ($domain) {
                $siteUrl = (strpos($domain, 'http') === 0) ? $domain : 'https://' . $domain;
            }
        }

        $payload = [
            'transactionReference' => $transactionReference,
            'merchant' => [
                'entity' => config('gateway.worldpay.merchant_entity')
            ],
            'instruction' => [
                'method' => 'card',
                'paymentInstrument' => [
                    'type' => 'checkout',
                    'sessionHref' => $sessionHref
                ],
                'value' => [
                    'currency' => $currency,
                    'amount' => $amount
                ],
                'narrative' => [
                    'line1' => 'GVC Services'
                ],
                'threeDS' => [
                    'type' => 'integrated',
                    'mode' => 'always',
                    'challenge' => [
                        'returnUrl' => route('payment.hook.worldpay-3ds', ['gvctoken' => $gvcToken])
                    ],
                    'deviceData' => [
                        'acceptHeader' => 'text/html',
                        'userAgentHeader' => $browser['user_agent'] ?? 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',
                        'browserScreenHeight' => (int)($browser['browser_screen_height'] ?? 1200),
                        'browserScreenWidth' => (int)($browser['browser_screen_width'] ?? 1920),
                        'browserJavaEnabled' => true,
                        'browserColorDepth' => (string)($browser['browser_color_depth'] ?? '24'),
                        'browserJavascriptEnabled' => true,
                        'channel' => 'browser'
                    ]
                ]
            ]
        ];

        if ($user && !empty($user['user_email'])) {
            $payload['instruction']['customer'] = [
                'email' => $user['user_email'],
            ];
            if ($ipAddress) {
                $payload['instruction']['customer']['ipAddress'] = $ipAddress;
            }
        }

        if ($cardHolderName) {
            $payload['instruction']['paymentInstrument']['cardHolderName'] = $cardHolderName;
        }

        if ($billingAddress) {
            $payload['instruction']['paymentInstrument']['billingAddress'] = $billingAddress;
        }

        $this->loggerWorldPayPaymentCard($transactionReference, 'create_payment_card_request', $payload);

        return $this->createPayment($payload);
    }

    public function createPaymentGooglePay(
        $transactionReference,
        $walletToken,
        $amount,
        $currency = 'USD'
    ){
        $tokenStr = is_string($walletToken) ? $walletToken : json_encode($walletToken);
        
        $payload = [
            'transactionReference' => $transactionReference,
            'merchant' => ['entity' => 'GALAXYONE'],
            'instruction' => [
                'method' => 'googlepay',
                'paymentInstrument' => [
                    'type' => 'encrypted',
                    'walletToken' => $tokenStr
                ],
                'value' => [
                    'currency' => $currency,
                    'amount' => $amount
                ],
                'narrative' => [
                    'line1' => 'GVC Services'
                ]
            ],
        ];

        return $this->createPayment($payload);
    }

    public function createPaymentApplePay(
        $transactionReference,
        $walletToken,
        $amount,
        $currency = 'USD'
    ){
        $tokenStr = is_string($walletToken) ? $walletToken : json_encode($walletToken);
        
        $payload = [
            'transactionReference' => $transactionReference,
            'merchant' => ['entity' => 'GALAXYONE'],
            'instruction' => [
                'method' => 'applepay',
                'paymentInstrument' => [
                    'type' => 'encrypted',
                    'walletToken' => $tokenStr
                ],
                'value' => [
                    'currency' => $currency,
                    'amount' => $amount
                ],
                'narrative' => [
                    'line1' => 'GVC Services'
                ]
            ],
        ];

        return $this->createPayment($payload);
    }

    public function supply3dsDeviceData($linkData, $body = null){
        return $this->worldPayApi->post($linkData, $body ?? []);
    }

    public function complete3ds($linkData){
        return $this->worldPayApi->post($linkData);
    }

    public function settlePayment($linkData, $body = null){
        return $this->worldPayApi->post($linkData, $body ?? []);
    }

    public function retrievePayment($paymentLink){
        return $this->worldPayApi->get($paymentLink);
    }

    public function capturePayment($paymentLink){
        return $this->worldPayApi->get($paymentLink);
    }
}

