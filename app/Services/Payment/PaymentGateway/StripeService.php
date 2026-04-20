<?php

    namespace App\Services\Payment\PaymentGateway;

use App\Traits\LoggerTrait;
use Stripe\Exception\CardException;
use Stripe\PaymentMethod;
use Stripe\PaymentIntent;

class StripeService
{
    use LoggerTrait;

    const logFolder  = 'stripe_logs';

    public function __construct()
    {
        \Stripe\Stripe::setApiKey(config('gateway.stripe.secret_key'));
    }

    public function createPaymentIntent($data, $description_type){
        try {
            $cardDetails = PaymentMethod::retrieve($data['payment_method_id']);

            if (!$cardDetails->card->three_d_secure_usage->supported) {
                return [
                    'status'  => false,
                    'message' => 'Card not support 3d secure, please try user another card.'
                ];
            }

            if (!in_array($cardDetails->card->brand, config('gateway.stripe.card_supported'))) {
                return [
                    'status'  => false,
                    'message' => 'Card is not supported.'
                ];
            }

            $paymentIntent = PaymentIntent::create([
                'amount'                 => $data['total_stripe_f'],
                'currency'               => $data['currency'],
                'payment_method'         => $data['payment_method_id'],
                'payment_method_options' => [
                    'card' => [
                        'request_three_d_secure' => 'any'
                    ]
                ],
                "metadata"               => [
                    'firstName'   => $data['card_first_name'],
                    'lastName'    => $data['card_last_name'],
                    'countryCode' => $data['country_code'],
                    'countryName' => $data['country_name'],
                    'address'     => $data['address_line_1'],
                    'city'        => $data['admin_area_2'],
                    'state'       => $data['admin_area_1'],
                    'zip'         => $data['postal_code'],
                ],
                'confirm'                => false,
                "description"            => "{$data['site_code']}_{$description_type} #{$data['order_f_id']}",
                'confirmation_method'    => PaymentIntent::CAPTURE_METHOD_AUTOMATIC,
                'setup_future_usage'     => PaymentIntent::SETUP_FUTURE_USAGE_OFF_SESSION,
            ]);

            switch ($paymentIntent->status) {
                case PaymentIntent::STATUS_SUCCEEDED:
                    $payIID = $paymentIntent->id;

                    return [
                        'status'  => true,
                        'message' => 'Payment successful',
                        'data'    => [
                            'client_secret'     => $paymentIntent->client_secret,
                            'payment_intent_id' => $payIID,
                        ],
                    ];
                    break;
                case PaymentIntent::STATUS_REQUIRES_ACTION:
                case PaymentIntent::STATUS_REQUIRES_CONFIRMATION:
                case 'requires_source_action':
                    $payIID = $paymentIntent->id;
                    $this->loggerPayment($data['order_id'], self::logFolder, $data['type_payment'],'create_payment_intent', $paymentIntent);

                    return [
                        'status'  => true,
                        'message' => 'Need verification',
                        'data'    => [
                            'client_secret'     => $paymentIntent->client_secret,
                            'payment_intent_id' => $payIID
                        ],
                    ];
                    break;
                default :
                    return [
                        'status'  => false,
                        'message' => 'Payment failed.'
                    ];
                    break;
            }
        } catch (CardException $e) {
           return [
               'status' => false,
               'message' => $e->getMessage()
           ];
        } catch (\Exception $e) {
           return [
               'status' => false,
               'message' => 'An error occurred while processing your payment.'
           ];
        }
    }
    public function confirmPayment($payment_intent_id, $order_id, $type){
        try {
            $paymentIntent = \Stripe\PaymentIntent::retrieve($payment_intent_id);
            $status        = $paymentIntent->status;
            $lastError     = 'An error occurred while processing your payment.';

            switch ($status) {
                case 'requires_source_action':
                case PaymentIntent::STATUS_REQUIRES_CONFIRMATION :
                case PaymentIntent::STATUS_REQUIRES_ACTION:
                case PaymentIntent::STATUS_REQUIRES_PAYMENT_METHOD :
                    //Authentication failed, prompt the customer to enter another payment method
                    $lastError = 'The provided PaymentMethod has failed authentication';

                    if ($paymentIntent->last_payment_error) {
                        if ($paymentIntent->last_payment_error->code !== \Stripe\ErrorObject::CODE_PAYMENT_INTENT_AUTHENTICATION_FAILURE) {
                            $lastError = $paymentIntent->last_payment_error->message;
                        }
                    }

                    $paymentIntent->cancel([ 'cancellation_reason' => PaymentIntent::CANCELLATION_REASON_ABANDONED ]);

                    $status = false;

                    break;
                case PaymentIntent::STATUS_SUCCEEDED  :
                    //PaymentIntent successfully
                    $status = true;

                    break;
                default :
                    $lastError = 'Transaction could not be confirmed';
                    $status = false;

                    break;
            }

            if (!$status) {
                $this->loggerPayment($order_id, self::logFolder, $type,'pay_failed');

                return [
                    'status'  => false,
                    "message" => $lastError
                ];
            }

            $paymentMethod = \Stripe\PaymentMethod::retrieve($paymentIntent->payment_method);

            $this->loggerPayment($order_id, self::logFolder, $type,'pay_success', $paymentIntent);

            return [
                'status'  => true,
                'api_response' => $paymentIntent,
                'data'=> [
                    'transactionDate' => date("Y-m-d\TH:i:s\Z", $paymentIntent->created),
                    "cardLastNumber"  => $paymentMethod->card->last4,
                    "isEnrolled"      => true,
                    "isPassed3d"      => true,
                    "cardType"        => ucfirst($paymentMethod->card->brand)
                ]
            ];
        } catch (\Exception $e) {
            $this->loggerPayment($order_id, self::logFolder, $type,'pay_failed');

            return [
                'status'  => false,
                "message" => $e->getMessage()
            ];
        }
    }
}
