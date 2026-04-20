<?php

    namespace App\Services\Payment\PaymentGateway;

use App\Libraries\Airwallex\RetrieveStatus;
use App\Traits\LoggerTrait;
use Stripe\Exception\CardException;
use App\Libraries\Airwallex\AirwallexApi;

class AirwallexService
{
    use LoggerTrait;

    const logDirPath = 'airwallex_logs';

    public function __construct()
    {
        $this->airwallex_request_id = '';
    }

    public function createPaymentIntent($data, $description_type){
        try {
            $this->airwallex_request_id = salt() . '-' . salt() . '-' . salt();
            $siteId = (int)($data['site_id'] ?? 0);
            $AirwallexApi = new AirwallexApi($siteId);
            $paymentIntent = $AirwallexApi->createPaymentIntent([
                'request_id' => $this->airwallex_request_id,
                'amount' => ''.(float)$data['total'],
                'currency' => 'USD',
                'merchant_order_id' => "{$data['site_code']}_{$description_type} #{$data['order_f_id']}",
                /*'payment_method_options' => [
                    'card' => [
                        'three_ds_action' => 'FORCE_3DS'
                    ]
                ],*/
                'return_url' => route('index'),
                "metadata" => [
                    "site_id" => $data['site_id'],
                    "type" => $description_type == 'Payment' ? 'payment' : 'apply',
                    "id" => $data['order_id']
                ],
            ]);
            if($paymentIntent['success']) {
                $this->loggerPayment($data['order_f_id'], self::logDirPath, $data['type_payment'],'order_create', $paymentIntent['data']);
                return [
                    'status'  => true,
                    'message' => 'Payment successful',
                    'data'    => [
                        'intent_id'     => $paymentIntent['data']['id'],
                        'client_secret' => $paymentIntent['data']['client_secret'],
                        'amount'        => ''.(float)$data['total'],
                        'currency'      => 'USD',
                    ],
                ];
            } else {
                $this->loggerPayment($data['order_f_id'], self::logDirPath, $data['type_payment'],'order_create_fail', $paymentIntent);

                return [
                    'status'  => false,
                    'message' => 'Payment failed.'
                ];
            }
        } catch (CardException $e) {
            $this->loggerPayment($data['order_f_id'], self::logDirPath, $data['type_payment'],'order_create_fail', ['message' => $e->getMessage()]);

            return [
               'status' => false,
               'message' => $e->getMessage()
           ];
        } catch (\Exception $e) {
            $this->loggerPayment($data['order_f_id'], self::logDirPath, $data['type_payment'],'order_create_fail', ['message' => $e->getMessage()]);

            return [
               'status' => false,
               'message' => 'An error occurred while processing your payment.'
           ];
        }
    }

    public function retrievePaymentIntent($airwallexOrderId, $order_data){
        try {
            $siteId = (int)($order_data['site_id'] ?? 0);
            $AirwallexApi = new AirwallexApi($siteId);
            $order = $AirwallexApi->retrievePaymentIntent($airwallexOrderId);
            $result = [
                'status'          => false,
                'threeDSupport'   => false,
                'isEnrolled'      => false,
                'isPassed3d'      => false,
                'transactionID'   => '',
                'transactionDate' => '',
                'cardFirstNumber' => '',
                'cardLastNumber'  => '',
                'cardType'        => ucfirst(strtolower(str_replace('_', '', $order['data']['latest_payment_attempt']['payment_method']['card']['brand']))),
                'message'         => '',
                'api_response'    => json_decode(json_encode($order) , true)
            ];
            $order = $order['data'];
            if($order['status'] == RetrieveStatus::SUCCEEDED) {
                $this->loggerPayment($order_data['order_f_id'], self::logDirPath, $order_data['type_payment'],'order_retrieve', $order);
                $result['status']          = true;
                if(
                    isset($order['latest_payment_attempt']['authentication_data']['ds_data']['liability_shift_indicator']) &&
                    $order['latest_payment_attempt']['authentication_data']['ds_data']['liability_shift_indicator'] == 'Y') {
                    $result['isPassed3d']  = true;
                }
                if(
                    isset($order['latest_payment_attempt']['authentication_data']['ds_data']['enrolled']) &&
                    $order['latest_payment_attempt']['authentication_data']['ds_data']['enrolled'] == 'Y') {
                    $result['isEnrolled']  = true;
                }
                $result['cardFirstNumber']  = substr($order['latest_payment_attempt']['payment_method']['card']['bin'], 0, 4);
                $result['cardMiddleNumber'] = substr($order['latest_payment_attempt']['payment_method']['card']['bin'], 4, 4);
                $result['cardLastNumber']  = $order['latest_payment_attempt']['payment_method']['card']['last4'];
                $result['transactionID']   = $order['id'];
                $result['transactionDate'] = $order['latest_payment_attempt']['updated_at'];
            } else {
                $result['message'] = $this->mapKeyFail($order['latest_payment_attempt']['failure_code']);
            }
            return $result;
        } catch (CardException $e) {
            $this->loggerPayment($order_data['order_f_id'], self::logDirPath, $order_data['type_payment'],'order_retrieve_fail', ['message' => $e->getMessage()]);

            return [
                'status' => false,
                'message' => $e->getMessage()
            ];
        } catch (\Exception $e) {
            $this->loggerPayment($order_data['order_f_id'], self::logDirPath, $order_data['type_payment'],'order_retrieve_fail', ['message' => $e->getMessage()]);

            return [
                'status' => false,
                'message' => 'An error occurred while processing your payment.'
            ];
        }
    }

    public function retrievePaymentGoogleAndApplePay($airwallexOrderId, $order_data){
        try {
            $siteId = (int)($order_data['site_id'] ?? 0);
            $AirwallexApi = new AirwallexApi($siteId);
            $retrieveData = $AirwallexApi->retrievePaymentIntent($airwallexOrderId);

            $result = [
                'status'          => false,
                'threeDSupport'   => false,
                'isEnrolled'      => false,
                'isPassed3d'      => false,
                'transactionID'   => '',
                'transactionDate' => '',
                'cardFirstNumber' => '',
                'cardLastNumber'  => '',
                'cardName'        => '',
                'cardType'        => '',
                'message'         => '',
                'api_response'    => json_decode(json_encode($retrieveData) , true)
            ];

            $retrieveData = $retrieveData['data'];

            if($retrieveData['status'] == RetrieveStatus::SUCCEEDED) {
                $this->loggerPayment($order_data['order_f_id'], self::logDirPath, $order_data['type_payment'],'order_retrieve', $retrieveData);

                $result['status']      = true;
                $paymentMethodRetrieve = $retrieveData['latest_payment_attempt']['payment_method']['type'];

                if(existAndNotEmpty($retrieveData['latest_payment_attempt']['payment_method'], $paymentMethodRetrieve)){
                    if(existAndNotEmpty($retrieveData['latest_payment_attempt']['payment_method'][$paymentMethodRetrieve], 'tokenized_card')){
                        $cardInformation            = $retrieveData['latest_payment_attempt']['payment_method'][$paymentMethodRetrieve]['tokenized_card'];
                        $billingInformation         = [];

                        if(existAndNotEmpty($retrieveData['latest_payment_attempt']['payment_method'][$paymentMethodRetrieve], 'billing')){
                            $billingInformation     = $retrieveData['latest_payment_attempt']['payment_method'][$paymentMethodRetrieve]['billing'];
                        }
                        $result['cardType']         = ucfirst(strtolower(str_replace('_', '', $cardInformation['brand'])));
                        $result['cardFirstNumber']  = substr($cardInformation['bin'], 0, 4);
                        $result['cardMiddleNumber'] = substr($cardInformation['bin'], 4, 4);
                        $result['cardLastNumber']   = $cardInformation['last4'];
                        $result['cardName']         = !empty($billingInformation) ? $billingInformation['first_name'] . " " . $billingInformation['last_name'] : "";
                    }
                }

                if(
                    isset($retrieveData['latest_payment_attempt']['authentication_data']['ds_data']['liability_shift_indicator']) &&
                    $retrieveData['latest_payment_attempt']['authentication_data']['ds_data']['liability_shift_indicator'] == 'Y') {
                    $result['isPassed3d']  = true;
                }
                if(
                    isset($retrieveData['latest_payment_attempt']['authentication_data']['ds_data']['enrolled']) &&
                    $retrieveData['latest_payment_attempt']['authentication_data']['ds_data']['enrolled'] == 'Y') {
                    $result['isEnrolled']  = true;
                }

                $result['transactionID']    = $retrieveData['id'];
                $result['transactionDate']  = $retrieveData['latest_payment_attempt']['updated_at'];
            } else {
                $paymentMethodRetrieve = $retrieveData['latest_payment_attempt']['payment_method']['type'];

                if(existAndNotEmpty($retrieveData['latest_payment_attempt']['payment_method'], $paymentMethodRetrieve)){
                    if(existAndNotEmpty($retrieveData['latest_payment_attempt']['payment_method'][$paymentMethodRetrieve], 'tokenized_card')){
                        $cardInformation    = $retrieveData['latest_payment_attempt']['payment_method'][$paymentMethodRetrieve]['tokenized_card'];
                        $result['cardType'] = ucfirst(strtolower(str_replace('_', '', $cardInformation['brand'])));
                    }
                }

                $result['message'] = $this->mapKeyFail($retrieveData['latest_payment_attempt']['failure_code']);
            }

            return $result;
        } catch (CardException $e) {
            $this->loggerPayment($order_data['order_f_id'], self::logDirPath, $order_data['type_payment'],'order_retrieve_fail', ['message' => $e->getMessage()]);

            return [
                'status' => false,
                'message' => $e->getMessage()
            ];
        } catch (\Exception $e) {
            $this->loggerPayment($order_data['order_f_id'], self::logDirPath, $order_data['type_payment'],'order_retrieve_fail', ['message' => $e->getMessage()]);

            return [
                'status' => false,
                'message' => 'An error occurred while processing your payment.'
            ];
        }
    }

    private function mapKeyFail($key) {
        switch($key) {
            case '3ds_not_supported':              return '3DS is required, but 3DS is not supported by the card.';
            break;
            case 'authentication_declined':        return 'The user failed authentication.';
            break;
            case 'authentication_failed':          return 'Payment authentication failed, the user failed authentication.';
            break;
            case 'configuration_error':            return 'Invalid request against merchant configuration. Please contact your account manager.';
            break;
            case 'issuer_declined':                return 'The card issuer declined this transaction. Please refer to the original response code.';
            break;
            case 'issuer_unavailable':             return 'The card issuer is temporarily unavailable. Please try again later.';
            break;
            case 'no_3ds_liability_shift':         return 'Transaction declined since Liability shift couldn\'t not be achieved due to network outage or Issuer unavailability.';
            break;
            case 'payment_method_not_allowed':     return 'The payment method is not enabled. Please contact your account manager.';
            break;
            case 'provider_declined':              return 'The payment provider declined this transaction. Please refer to the original response code.';
            break;
            case 'provider_unavailable':           return 'The payment provider is temporarily unavailable. Please try again later.';
            break;
            case 'quote_expired':                  return 'The quote has expired. Please create new quote and try again.';
            break;
            case 'rejected_by_routing_rules':      return 'The transaction is rejected by merchant routing rules. Please contact your account manager.';
            break;
            case 'risk_declined':                  return 'The transaction is blocked because of risk concern.';
            break;
            case 'suspended_from_online_payments': return 'The operating account has been suspended from processing online payments. Please contact your account manager.';
            break;
            default: break;
        }
        return $key;
    }
}
