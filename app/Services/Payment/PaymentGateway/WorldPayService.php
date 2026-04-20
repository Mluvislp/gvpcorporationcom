<?php

namespace App\Services\Payment\PaymentGateway;

use App\Libraries\WorldPay\WorldPayApi;
use App\Traits\LoggerTrait;

class WorldPayService
{
    use LoggerTrait;

    const logDirPath = 'worldpay_logs';

    private $worldpay_request_id;

    public function __construct()
    {
        $this->worldpay_request_id = '';
    }

    public function getApiConfig()
    {
        return [
            'merchant_environment' => config('gateway.worldpay.environment'),
            'merchant_url'         => config('gateway.worldpay.merchant_url'),
            'merchant_username'    => config('gateway.worldpay.merchant_username'),
            'merchant_password'    => config('gateway.worldpay.merchant_password'),
            'timeout'              => 30,
        ];
    }

    public function createPayment($data, $descriptionType){
        try {
            $this->worldpay_request_id = sprintf(
                "%s_%s-%s-%d",
                $data['site_code'] ?? '',
                $descriptionType,
                $data['order_f_id'] ?? '',
                time()
            );
            $apiConfig = $this->getApiConfig();
            $WorldPayApi = new WorldPayApi($apiConfig);
            
            $amount = (int)round($data['total']);
            
            $billingAddress = [
                'address1' => $data['address_line_1'] ?? $data['address'],
                'city' => $data['admin_area_2'] ?? $data['city'],
                'state' => $data['admin_area_1'] ?? $data['state'],
                'postalCode' => $data['postal_code'] ?? $data['zipcode'],
                'countryCode' => $data['country_code'],
            ];

            $cardHolderName = $data['card_name'] ?? ($data['card_first_name'] . ' ' . $data['card_last_name']);
            
            $browser = [
                'user_agent' => $_SERVER['HTTP_USER_AGENT'] ?? 'Mozilla/5.0',
                'browser_screen_height' => 1200,
                'browser_screen_width' => 1920,
                'browser_color_depth' => 24,
            ];

            $user = null;
            if (!empty($data['order_user_email'])) {
                $user = ['user_email' => $data['order_user_email']];
            }

            $this->loggerWorldPayPaymentCard($data['order_f_id'], 'service_create_payment_request', [
                'format_id'             => $data['order_f_id'],
                'transaction_reference' => $this->worldpay_request_id,
                'session_href'          => $data['session_href'],
                'amount'                => $amount,
                'currency'              => $data['currency'] ?? 'USD',
                'card_holder_name'      => $cardHolderName,
                'billing_address'       => $billingAddress,
                'browser'               => $browser,
                'ip'                    => $data['ip'] ?? null,
                'user'                  => $user,
            ]);

            $gvcToken = $data['gvctoken'] ?? null;
            
            $paymentCardCreated = $WorldPayApi->createPaymentCard(
                $this->worldpay_request_id,
                $data['session_href'],
                $amount,
                $data['currency'] ?? 'USD',
                $cardHolderName,
                $billingAddress,
                $data['site_id'] ?? '',
                $browser,
                $data['ip'] ?? null,
                $user,
                $gvcToken
            );

            $this->loggerWorldPayPaymentCard($data['order_f_id'], 'service_create_payment_response', [
                'full_response' => $paymentCardCreated
            ]);

            if ($paymentCardCreated['success']) {
                $outcome = $paymentCardCreated['data']['outcome'] ?? '';
                $transactionReference = $paymentCardCreated['data']['transactionReference'] ?? '';
                $deviceDataCollection = $paymentCardCreated['data']['deviceDataCollection'] ?? [];
                $actions = $paymentCardCreated['data']['_actions'] ?? [];
                $fullResponse = $paymentCardCreated['data'];
                
                switch ($outcome) {
                    case 'authorized':
                        $transactionData = $this->processWorldPayCardResult($paymentCardCreated['data']);

                        return [
                            'is_success'       => true,
                            'status'           => true,
                            'message'          => 'Payment authorized successfully',
                            'payment_data'     => [
                                'transaction_reference' => $transactionReference,
                                'deviceDataCollection'  => $deviceDataCollection,
                                'actions'               => $actions,
                                'full_response'         => $fullResponse,
                            ],
                            'transaction_data' => $transactionData,
                        ];
                    case '3dsDeviceDataRequired':
                        return [
                            'is_success'    => false,
                            'status'        => true,
                            'message'       => '3DS device data collection required',
                            'payment_data'  => [
                                'transaction_reference' => $transactionReference,
                                'deviceDataCollection'  => $deviceDataCollection,
                                'actions'               => $actions,
                                'full_response'         => $fullResponse,
                            ]
                        ];
                    default:
                        return [
                            'is_success'   => false,
                            'status'       => false,
                            'message'      => "Failed to create payment with reason: {$outcome}",
                            'payment_data' => [
                                'transaction_reference' => $transactionReference,
                                'full_response'         => $fullResponse,
                            ]
                        ];
                }
            } else {
                return [
                    'is_success'   => false,
                    'status'       => false,
                    'message'      => $paymentCardCreated['message'] ?? 'Failed to create payment',
                    'payment_data' => []
                ];
            }
        } catch (\Exception $e) {
            $this->loggerWorldPayPaymentCard($data['order_f_id'], 'service_create_payment_exception', [
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
                'line' => $e->getLine(),
                'file' => $e->getFile(),
            ]);

            return [
                'is_success'   => false,
                'status' => false,
                'message' => 'Failed to create payment',
                'payment_data' => []
           ];
        }
    }

    public function supply3dsDeviceData($linkData, $collectionReference, $orderData){
        try {
            $apiConfig = $this->getApiConfig();
            $WorldPayApi = new WorldPayApi($apiConfig);
            $body = [
                'collectionReference' => $collectionReference
            ];

            $this->loggerWorldPayPaymentCard($orderData['order_f_id'] ?? '', 'service_supply_3ds_device_data_request', [
                'linkData' => $linkData,
                'body' => $body
            ]);

            $result = $WorldPayApi->supply3dsDeviceData($linkData, $body);

            $this->loggerWorldPayPaymentCard($orderData['order_f_id'] ?? '', 'service_supply_3ds_device_data_response', [
                'full_response' => $result
            ]);

            if($result['success']) {
                $outcome       = $result['data']['outcome'] ?? '';
                $supply3dsData = $result['data'] ?? [];
                
                switch ($outcome) {
                    case 'authorized':
                        $transactionData = $this->processWorldPayCardResult($supply3dsData);
                        $transactionData['cardName'] = $orderData['card_name'] ?? '';
                        return [
                            'is_success' => true,
                            'status' => true,
                            'message' => '3DS device data supplied successfully',
                            'payment_data' => $supply3dsData,
                            'transaction_data' => $transactionData,
                        ];
                    case '3dsChallenged':
                        return [
                            'is_success' => false,
                            'status' => true,
                            'message' => '3DS challenge required',
                            'requires_3ds_challenge' => true,
                            'challenge_data' => data_get($supply3dsData, 'challenge', []),
                            'complete3ds_challenge_data' => data_get(data_get($supply3dsData, '_actions', []), 'complete3dsChallenge', []),
                        ];
                    default:
                        return [
                            'is_success' => false,
                            'status' => false,
                            'message' => "Failed to submit 3DS device data with reason: {$outcome}",
                        ];
                }
            } else {
                return [
                    'is_success' => false,
                    'status' => false,
                    'message' => $result['message'] ?? 'Failed to submit 3DS device data'
                ];
            }
        } catch (\Exception $e) {
            $this->loggerWorldPayPaymentCard($orderData['order_f_id'] ?? '', 'service_supply_3ds_device_data_exception', [
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
                'line' => $e->getLine(),
                'file' => $e->getFile(),
            ]);

            return [
                'is_success' => false,
                'status' => false,
                'message' => 'Failed to submit 3DS device data'
            ];
        }
    }

    public function complete3ds($linkData, $orderData){
        try {
            $apiConfig = $this->getApiConfig();
            $WorldPayApi = new WorldPayApi($apiConfig);
            
            $result = $WorldPayApi->complete3ds($linkData);
            
            if($result['success']) {
                $complete3dsData = $result['data'] ?? [];
                $outcome         = data_get($complete3dsData, 'outcome', '');
                $paymentStatus   = data_get($complete3dsData, 'paymentStatus', '');
                
                $this->loggerWorldPayPaymentCard($orderData['order_f_id'] ?? '', 'service_3ds_complete_response', [
                    'outcome' => $outcome,
                    'paymentStatus' => $paymentStatus,
                    'full_response' => $result['data']
                ]);

                if ($outcome === 'authorized') {
                    $transactionData = $this->processWorldPayCardResult($complete3dsData);
                    
                    return [
                        'status' => true,
                        'is_success' => true,
                        'status' => true,
                        'message' => '3DS completion successful',
                        'payment_data' => $complete3dsData,
                        'transaction_data' => $transactionData,
                    ];
                } else {
                    return [
                        'status' => false,
                        'is_success' => false,
                        'status' => false,
                        'message' => "3DS completion failed with reason: {$outcome}",
                        'payment_data' => []
                    ];
                }
            } else {
                $this->loggerWorldPayPaymentCard($orderData['order_f_id'] ?? '', 'service_3ds_complete_failed', [
                    'message' => $result['message'] ?? '3DS completion failed',
                    'full_response' => $result
                ]);
                return [
                    'status' => false,
                    'is_success' => false,
                    'status' => false,
                    'message' => $result['message'] ?? '3DS completion failed'
                ];
            }
        } catch (\Exception $e) {
            $this->loggerWorldPayPaymentCard($orderData['order_f_id'] ?? '', 'service_3ds_complete_exception', [
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
                'line' => $e->getLine(),
                'file' => $e->getFile(),
            ]);
            return [
                'status' => false,
                'is_success' => false,
                'status' => false,
                'message' => '3DS completion failed'
            ];
        }
    }

    private function mapKeyFail($key) {
        $errorMessages = [
            'AUTHORISED' => 'Payment authorized successfully.',
            'DECLINED' => 'Payment was declined.',
            'ERROR' => 'An error occurred during payment processing.',
            'EXPIRED' => 'Payment session expired.',
            'CANCELLED' => 'Payment was cancelled.',
        ];
        
        return $errorMessages[$key] ?? ($key ?? 'Unknown error occurred.');
    }

    public function processWorldPayCardResult($paymentData) {
        $transactionData = [];

        $transactionData['transactionID']    = data_get($paymentData, 'paymentId', data_get($paymentData, 'transactionReference', ""));
        $transactionData['transactionDate']  = gmdate('Y-m-d\TH:i:sO');

        $cardBin = data_get($paymentData, 'paymentInstrument.cardBin', null);
        if ($cardBin && strlen($cardBin) == 6) {
            $transactionData['cardFirstNumber']  = substr($cardBin, 0, 4);
            $transactionData['cardMiddleNumber'] = substr($cardBin, -2);
        } else {
            $transactionData['cardFirstNumber']  = $cardBin;
            $transactionData['cardMiddleNumber'] = '';
        }

        $transactionData['cardLastNumber'] = data_get($paymentData, 'paymentInstrument.lastFour', "");
        $transactionData['cardType']       = ucfirst(data_get($paymentData, 'paymentInstrument.cardBrand', ""));

        $cardName = data_get($paymentData, 'paymentInstrument.cardHolderName', null);
        if (empty($cardName)) {
            $cardName = data_get($paymentData, 'token.cardHolderName', null);
        }
        if (empty($cardName)) {
            $cardName = data_get($paymentData, 'token.conflicts.paymentInstrument.cardHolderName', '');
        }
   
        $transactionData['cardName'] = $cardName;

        return $transactionData;
    }
}

