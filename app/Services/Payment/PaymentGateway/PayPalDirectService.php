<?php

namespace App\Services\Payment\PaymentGateway;

use App\Libraries\PayPalRestApi\Authentication;
use App\Repositories\PaymentGateway\GatewayTransactionRepository;
use App\Libraries\PayPalRestApi\Order;
use App\Libraries\PayPalRestApi\Response;
use App\Libraries\PayPalRestApi\CaptureStatus;
use App\Traits\LoggerTrait;
use App\Utils\GatewayKey;
use PayPalCheckoutSdk\Core\PayPalHttpClient;
use PayPalCheckoutSdk\Core\ProductionEnvironment;
use PayPalCheckoutSdk\Core\SandboxEnvironment;
use PayPalCheckoutSdk\Orders\OrdersAuthorizeRequest;
use PayPalCheckoutSdk\Orders\OrdersCreateRequest;
use PayPalCheckoutSdk\Orders\OrdersGetRequest;
use PayPalCheckoutSdk\Payments\AuthorizationsCaptureRequest;
use PayPalCheckoutSdk\Payments\CapturesGetRequest;
use PayPalHttp\HttpException;

class PayPalDirectService
{
    use LoggerTrait;

    const logFolder = 'paypal_direct_logs';

    private $gatewayTransactionRepository;

    public function __construct(GatewayTransactionRepository $gatewayTransactionRepository)
    {
        $this->gatewayTransactionRepository = $gatewayTransactionRepository;
    }

    /**
     * @param int $siteId
     * @return PayPalHttpClient
     */
    private function getPayPalClient($siteId)
    {
        $config = $this->getPayPalDirectConfig($siteId);
        $mode = $config['environment'] ?? 'sandbox';
        $clientId = $config['client_id'] ?? '';
        $clientSecret = $config['client_secret'] ?? '';

        if ($mode === 'sandbox' || $mode === 'test') {
            $environment = new SandboxEnvironment($clientId, $clientSecret);
        } else {
            $environment = new ProductionEnvironment($clientId, $clientSecret);
        }

        $this->loggerPaypalDirectPayment( $siteId, "---", 'get PayPal client', ['mode' => $mode, 'clientId' => $clientId, 'clientSecret' => $clientSecret]);

        return new PayPalHttpClient($environment);
    }

    /**
     * @param int $siteId
     * @return array{client_id?:string,client_secret?:string,environment?:string}
     */
    private function getPayPalDirectConfig($siteId)
    {
        $gatewayList = ReturnGatewayList($siteId) ?? [];
        $entry = $gatewayList[GatewayKey::PAYPAL_DIRECT] ?? null;

        $this->loggerPaypalDirectPayment( $siteId, "---", 'get PayPal direct config', ['entry' => $entry]);

        if (is_array($entry) && !empty($entry['config'])) {
            $cfg = $entry['config'];
            return [
                'client_id' => $cfg['client_id'] ?? null,
                'client_secret' => $cfg['client_secret'] ?? null,
                'environment' => $entry['environment'] ?? $cfg['environment'] ?? 'sandbox',
            ];
        }

        return config('gateway.paypal_direct', []);
    }

    public function createOrder3Ds($data, $description_type){
        $PayPalRequestId = salt() . '-' . salt() . '-' . salt();

        $request = new OrdersCreateRequest();

        $request->headers["PayPal-Request-Id"] = $PayPalRequestId;
        $request->prefer("return=representation");
        $customId = json_encode([
            'site_id'  => $data['site_id'] ?? null,
            'id' => $data['order_id'] ?? null,
            'format_id' => $data['order_f_id'] ?? null,
            'type' => $description_type,
        ]);

        $requestPayPalBody = [
            "intent" => "AUTHORIZE",
            "purchase_units" => [
                [
                    'description' => "{$data['site_code']}_{$description_type} #{$data['order_f_id']}",
                    "amount"      => [
                        "currency_code" => $data['currency'],
                        'value'         => '' . (float)$data['total']
                    ],
                    'custom_id'   => strlen($customId) <= 127 ? $customId : substr($customId, 0, 124) . '...',
                ]
            ],
            "application_context" => [
                "return_url" => $data['return_url'],
                "cancel_url" => $data['cancel_url'],
            ],
            "payment_source" => [
                "card" => [
                    "number"          => $data['card_number'],
                    "expiry"          => $data['card_expiry_year'] . '-' . $data['card_expiry_month'],
                    "security_code"   => $data['card_cvv'],
                    "name"            => $data['card_first_name'] . ' ' . $data['card_last_name'],
                    "billing_address" => [
                        "address_line_1" => $data['address_line_1'],
                        "address_line_2" => $data['address_line_2'],
                        "admin_area_1"   => $data['admin_area_1'],
                        "admin_area_2"   => $data['admin_area_2'],
                        "postal_code"    => $data['postal_code'],
                        "country_code"   => $data['country_code']
                    ],
                    "attributes" => [
                        "verification" => [
                            "method" => "SCA_ALWAYS"
                        ]
                    ]
                ]
            ]
        ];
        $this->loggerPaypalDirectPayment( $data['site_id'], $data['order_id'], 'requestPayPalBody', $requestPayPalBody);
        $request->body = $requestPayPalBody;

        try {
            $client = $this->getPayPalClient($data['site_id'] ?? 0);
            $response = $client->execute($request);
            $responseArray = json_decode(json_encode($response), true);

            $this->loggerPaypalDirectPayment( $data['site_id'], $data['order_id'], 'response create', $responseArray);

            if($response->statusCode == Response::CREATED){
                $order = $response->result;

                $links = collect($order->links);
                $linkOTP = $links->where('rel', 'payer-action')->first();

                if($linkOTP){
                    return [
                        'status' => true,
                        'data' => [
                            'link_otp'       => $linkOTP->href,
                            'paypal_order_id' => $order->id,
                            'paypal_request_id' => $PayPalRequestId,
                        ]
                    ];
                }

                $message = "Can't get link authorize";
            }else{
                $message = "Create payment fail";
            }

            return [
                'status' => false,
                'message' => $message
            ];
        } catch (HttpException $ex) {
            $message       = $ex->getMessage();
            $messageDecode = json_decode($message);

            if(existAndNotEmptyObj($messageDecode, 'message')){
                $message = $messageDecode->message;
            }
            
            $this->loggerPaypalDirectPayment( $data['site_id'], $data['order_id'], 'error create', ['message' => $message]);
            return [
                'status' => false,
                'message' => $message
            ];
        }
    }

    public function getOrder($siteId, $orderId, $payPalOrderId){
        $request = new OrdersGetRequest($payPalOrderId);

        $result = [
            'status'        => false,
            'threeDSupport' => false,
            'isEnrolled'    => false,
            'isPassed3d'    => false,
            'cardType'      => '',
            'message'       => ''
        ];

        try {
            $client = $this->getPayPalClient($siteId);
            $response = $client->execute($request);
            $responseArray = json_decode(json_encode($response), true);

            $this->loggerPaypalDirectPayment( $siteId, $orderId, 'response get order', $responseArray);

            if($response->statusCode == Response::OK){
                $orderArray = json_decode(json_encode($response->result), true);

                $card = isset($orderArray['payment_source']['card']) ? $orderArray['payment_source']['card'] : [];

                $brand = isset($card['brand']) ? $card['brand'] : '';
                $result['cardType'] = ucfirst(strtolower(str_replace('_', '', $brand)));

                if (isset($card['authentication_result'])) {
                    $authResult = $card['authentication_result'];
                    $liabilityShift = isset($authResult['liability_shift']) ? $authResult['liability_shift'] : '';
                    if ($liabilityShift == Authentication::liability_shift_possible) {

                        $orderStatus = isset($orderArray['status']) ? $orderArray['status'] : null;
                        if ($orderStatus == Order::COMPLETED) {
                            $result['isSucceedAuthentication'] = true;

                            $authorizationID = null;
                            if (
                                isset($orderArray['purchase_units'][0]['payments']['authorizations'][0]['id'])
                            ) {
                                $authorizationID = $orderArray['purchase_units'][0]['payments']['authorizations'][0]['id'];
                            }
                            if ($authorizationID) {
                                $result['authorizationID'] = $authorizationID;
                            }
                        }

                        $result['status'] = true;
                        $result['isEnrolled'] = true;
                        $result['isPassed3d'] = true;
                        $result['threeDSupport'] = true;
                    } else {
                        $result['status'] = false;

                        $enrollmentStatus = isset($authResult['three_d_secure']['enrollment_status']) ? $authResult['three_d_secure']['enrollment_status'] : null;
                        if ($enrollmentStatus !== 'Y') {
                            $result['isEnrolled'] = false;
                            $result['isPassed3d'] = false;
                            $result['message'] = 'Card not support 3d secure, please try user another card.';
                        } else {
                            $result['isEnrolled'] = true;
                            $result['isPassed3d'] = false;
                            $result['message'] = 'The payment has failed authentication';
                        }
                    }
                } else {
                    $result['isEnrolled'] = false;
                    $result['isPassed3d'] = false;
                    $result['message'] = 'The payment has failed authentication';
                }
            }else{
                $result['message'] = "Can't get order !";
            }

            return $result;
        } catch (HttpException $ex) {
            $message       = $ex->getMessage();
            $messageDecode = json_decode($message);

            if(existAndNotEmptyObj($messageDecode, 'message')){
                $message = $messageDecode->message;
            }

            $this->loggerPaypalDirectPayment( $siteId, $orderId, 'error get order', ['message' => $message]);
            $result['message'] = $message;
            
            return $result;
        }
    }

    public function authorizePayment( $siteId, $orderId, $paypal_order_id, $paypal_request_id){
        $requestAuthorize = new OrdersAuthorizeRequest($paypal_order_id);
        $requestAuthorize->payPalRequestId($paypal_request_id);
        try {
            $client = $this->getPayPalClient($siteId);
            $responseAuthorize = $client->execute($requestAuthorize);
            $responseArray = json_decode(json_encode($responseAuthorize), true);
            $this->loggerPaypalDirectPayment( $siteId, $orderId, 'response authorize', $responseArray);

            if($responseAuthorize->statusCode !== Response::CREATED){
                return [
                    'status' => false,
                    'message' => "Authorize payment fail"
                ];
            }

            $resultResponseAuthorize = new Order($responseAuthorize->result);
            $authorizationID         = isset($resultResponseAuthorize->purchase_units[0]->payments->authorizations[0]->id) ? $resultResponseAuthorize->purchase_units[0]->payments->authorizations[0]->id : '';

            return [
                'status' => true,
                'authorizationID' => $authorizationID
            ];
        } catch (HttpException $ex) {
            $message       = $ex->getMessage();
            $messageDecode = json_decode($message);

            if(existAndNotEmptyObj($messageDecode, 'message')){
                $message = $messageDecode->message;
            }

            return [
                'status' => false,
                'message' => $message
            ];
        }
    }

    public function capturePayment($siteId, $orderId, $authorizationID, $paypal_request_id, $data, $descriptionType){
        try {
            $requestAuthorizeCapture = new AuthorizationsCaptureRequest($authorizationID);
            $requestAuthorizeCapture->payPalRequestId($paypal_request_id);
            $requestAuthorizeCaptureBody = [
                'invoice_id' => ReturnSiteCode($data['site_id']) . "_{$descriptionType} #{$data['f_order_id']}",
                'final_capture' => true
            ];
            $requestAuthorizeCapture->body = $requestAuthorizeCaptureBody;
            $client = $this->getPayPalClient($siteId);
            $responseAuthorizeCapture = $client->execute($requestAuthorizeCapture);
            $responseArray = json_decode(json_encode($responseAuthorizeCapture), true);
            $this->loggerPaypalDirectPayment( $siteId, $orderId, 'response capture', $responseArray);

            if ($responseAuthorizeCapture->statusCode !== Response::CREATED){
                return [
                    'status' => false,
                    'message' => "Capture payment fail"
                ];
            }

            $captureResult = $responseAuthorizeCapture->result;
            $captureStatus = is_object($captureResult) ? ($captureResult->status ?? '') : ($captureResult['status'] ?? '');

            if ($captureStatus !== CaptureStatus::COMPLETED && $captureStatus !== CaptureStatus::PENDING) {
                return [
                    'status' => false,
                    'message' => "Payment is not completed"
                ];
            }

            $captureId = is_object($captureResult) ? ($captureResult->id ?? null) : ($captureResult['id'] ?? null);
            $requestCaptureGet = new CapturesGetRequest($captureId);
            $responseCaptureGet = $client->execute($requestCaptureGet);

            if($responseCaptureGet->statusCode !== Response::OK){
                return [
                    'status' => false,
                    'message' => "Error when get capture information"
                ];
            }

            $responseCaptureGet = new Order($responseCaptureGet->result);

            return [
                'status'       => true,
                'message'      => '',
                'api_response' => json_decode(json_encode($responseCaptureGet) , true)
            ];
        } catch (HttpException $ex) {
            $message       = $ex->getMessage();
            $messageDecode = json_decode($message);

            if(existAndNotEmptyObj($messageDecode, 'message')){
                $message = $messageDecode->message;
            }

            $this->loggerPaypalDirectPayment( $siteId, $orderId, 'error capture', ['message' => $message]);

            return [
                'status' => false,
                'message' => $message
            ];
        }
    }

    public function cancel($data){
        $this->loggerPayment($data['order_id'], self::logFolder, $data['type'],'cancel_payment');
    }
}
