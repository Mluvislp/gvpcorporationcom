<?php

    namespace App\Services\Payment\PaymentGateway;

    use App\Libraries\AmericanExpress\AmericanExpressApi;
    use App\Libraries\AmericanExpress\models\Transaction;
    use App\Traits\CreditCardTrait;
    use App\Traits\LoggerTrait;
    use App\Utils\GatewayKey;

    class AmericanExpressService
    {
        const logFolder  = 'americanExpress_logs';

        use CreditCardTrait, LoggerTrait;

        public function createOrder($data)
        {
            $siteId = (int)($data['site_id'] ?? 0);

            $type = $this->creditCardType($data['card_number']);

            if (!in_array($type, config('gateway.american_express.card_supported'))) {
                return [
                    "status"  => false,
                    "message" => "Card type not support."
                ];
            }

            $americanExpress = new AmericanExpressApi($siteId);
            $amexOrderId     = gen_uuid();
            $transactionUrl  = 'order/' . $amexOrderId . '/transaction/' . $data['order_id'];
            $resAuthentication = $americanExpress->put($transactionUrl, [
                'apiOperation'   => Transaction::OPERATION_INITIATE_AUTHENTICATION,
                'order'          => [
                    'currency' => $data['currency'],
                ],
                'authentication' => [
                    'acceptVersions' => '3DS1,3DS2',
                    'channel'        => 'PAYER_BROWSER',
                    'purpose'        => 'PAYMENT_TRANSACTION'
                ],
                'sourceOfFunds'  => [
                    'type'     => 'CARD',
                    'provided' => [
                        'card' => [
                            'number' => $data['card_number']
                        ]
                    ]
                ]
            ]
            );
            if ($resAuthentication->isSuccess) {
                /**
                 * @var Transaction $authentication
                 */
                $authentication = json_decode($resAuthentication->data);
                if ($authentication->response->gatewayRecommendation == 'PROCEED') {
                    /**
                     * Card can process transaction with 3ds
                     */
                    $redirectUrl   = $data['process3d_url'];
                    $sourceOfFunds = [
                        'provided' => [
                            'card' => [
                                'number'       => $data['card_number'],
                                'securityCode' => $data['card_cvv'],
                                'expiry'       => [
                                    'month' => $data['card_expiry_month'],
                                    'year'  => mb_substr($data['card_expiry_year'], -2, 2)
                                ]
                            ]
                        ]
                    ];
                    /**
                     * Create payer_authentication
                     */
                    $resAuthPayer = $americanExpress->put($transactionUrl, [
                        'apiOperation'   => Transaction::OPERATION_AUTHENTICATE_PAYER,
                        'order'          => [
                            'currency' => $data['currency'],
                            'amount'   => '' . $data['total'],
                        ],
                        'sourceOfFunds'  => $sourceOfFunds,
                        'authentication' => [
                            'redirectResponseUrl' => $redirectUrl
                        ],
                        'device'         => [
                            'browser'        => $_SERVER['HTTP_USER_AGENT'],
                            'browserDetails' => [
                                'javaEnabled'                 => true,
                                'language'                    => 'en',
                                'screenHeight'                => '731',
                                'screenWidth'                 => '1519',
                                'timeZone'                    => '0',
                                'colorDepth'                  => '24',
                                '3DSecureChallengeWindowSize' => '500_X_600'
                            ]
                        ]
                    ]
                    );
                    if ($resAuthPayer->isSuccess) {
                        $authentication = json_decode($resAuthPayer->data);
                        $this->loggerPayment($data['order_id'], self::logFolder, $data['type_payment'],'create_authentication', json_decode($resAuthPayer->data));
                        /**
                         * Process 3ds
                         */
                        if ($authentication->result == 'PENDING') {
                            $amexResponseData['isEnrolled']    = true;
                            $amexResponseData['amexOrderId']   = $amexOrderId;
                            $amexResponseData['sourceOfFunds'] = encryptData(json_encode($sourceOfFunds));
                            $amexResponseData['redirectHtml']  = $authentication->authentication->redirectHtml;
                            return [
                                'status' => true,
                                'data'   => [
                                    'is_enrolled'     => true,
                                    'card_type'       => ucfirst($type),
                                    'amex_order_id'   => $amexOrderId,
                                    'source_of_funds' => encryptData(json_encode($sourceOfFunds)),
                                    'redirect_html'   => $authentication->authentication->redirectHtml,
                                ]
                            ];
                        } else {
                            $reasonCode = isset($authentication->response->acquirerMessage) ? $authentication->response->acquirerMessage : '000';
                            if ($reasonCode != 000) {
                                $message = "Reason Code: " . $reasonCode . ", Message: " . $authentication->response->acquirerMessage;
                            } else {
                                $reasonCode     = $authentication->response->gatewayCode;
                                $message        = "Reason Code: $reasonCode.";
                                $reasonCodeText = AmericanExpressApi::getErrorMsg($reasonCode);
                                $message        .= ", Message: $reasonCodeText.";
                            }
                            $err_msg = $message;
                        }
                    } else {
                        $err_msg = $resAuthPayer->error;
                    }
                } else {
                    $err_msg = 'Card holder is not enrolled in 3D Secure';
                }
            } else {
                $err_msg = $resAuthentication->error;
            }
            return [
                "status"  => false,
                "message" => $err_msg
            ];
        }

        public function captureOrder($siteId, $billingData, $paymentData)
        {
            $siteId = (int)($siteId ?? 0);
            $type = ($billingData['type_payment'] == 'ApplyVisa') ? 'Order' : 'Payment';
            $referenceCode = $billingData['site_code'] . '_'.$type.' #' . $billingData['order_f_id'];

            $americanExpress   = new AmericanExpressApi($siteId);
            $transactionUrl    = 'order/' . $paymentData['transactionID'] . '/transaction/' . $billingData['order_id'];
            $getAuthentication = $americanExpress->get($transactionUrl);

            $isPassed3d = false;

            if ($getAuthentication->isSuccess) {
                $authentication = json_decode($getAuthentication->data);
                /**
                 * @var Transaction $authentication
                 */

                $this->loggerPayment($billingData['order_id'], self::logFolder, $billingData['type_payment'],'get_authentication', json_decode($getAuthentication->data));
                $payTime = null;

                if ($authentication->result == 'SUCCESS') {
                    $isPassed3d = true;
                    $sourceOfFunds           = json_decode(decryptData($paymentData['extendData']['sourceOfFunds']), true);
                    $transactionAuthUrl      = 'order/' . $paymentData['transactionID'] . '/transaction/' .$paymentData['transactionID'];

                    $captureTransaction = $americanExpress->put($transactionAuthUrl, [
                            'apiOperation'   => Transaction::OPERATION_PAY,
                            'authentication' => [
                                'transactionId' => $billingData['order_id']
                            ],
                            'order'          => [
                                'currency'  => $billingData['currency'],
                                'amount'    => '' . $billingData['total'],
                                'reference' => $referenceCode
                            ],
                            'sourceOfFunds'  => array_merge($sourceOfFunds, [ 'type' => 'CARD' ]),
                            'transaction'    => [
                                'reference' => $billingData['order_id']
                            ]
                        ]
                    );

                    $this->loggerPayment($billingData['order_id'], self::logFolder, $billingData['type_payment'],'pay', json_decode($captureTransaction->data));
                    if ($captureTransaction->isSuccess) {
                        $captureTransaction = json_decode($captureTransaction->data);
                        $payTime = $captureTransaction->timeOfLastUpdate;

                        if ($captureTransaction->result == 'SUCCESS'){
                            return [
                                "status"       => true,
                                "payment_date" => $payTime,
                                "isPassed3d"   => $isPassed3d,
                                "api_response" => $captureTransaction
                            ];
                        } else {
                            $reasonCode = $captureTransaction->response->gatewayCode;
                            $message    = "Reason Code: $reasonCode.";

                            if (isset($captureTransaction->response->cardSecurityCode->acquirerCode) && $captureTransaction->response->cardSecurityCode->acquirerCode != 'Y') {
                                $message .= ", CSC: " . $captureTransaction->response->cardSecurityCode->gatewayCode;
                            }

                            $reasonCodeText = AmericanExpressApi::getErrorMsg($reasonCode);
                            $message        .= ", Message: $reasonCodeText.";

                            return [
                                "status"     => false,
                                "isPassed3d" => $isPassed3d,
                                "message"    => $message
                            ];
                        }
                    } else {
                        return [
                            "status"     => false,
                            "isPassed3d" => $isPassed3d,
                            "message"    => $captureTransaction->error
                        ];
                    }
                } else {
                    return [
                        "status"     => false,
                        "isPassed3d" => false,
                        "message"    => 'Card not enrolled: The card is not enrolled / the cardholder is not participating in the 3D Secure program.'
                    ];
                }
            } else {
                return [
                    "status"  => false,
                    "isPassed3d" => false,
                    "message" => $getAuthentication->error
                ];
            }
        }
    }
