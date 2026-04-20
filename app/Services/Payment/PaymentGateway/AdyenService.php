<?php

    namespace App\Services\Payment\PaymentGateway;

use Adyen\Model\Checkout\PaymentDetailsResponse;
use App\Libraries\Airwallex\RetrieveStatus;
use App\Traits\LoggerTrait;
use Illuminate\Support\Carbon;
use Stripe\Exception\CardException;

use Adyen\Client;
use Adyen\Model\Checkout\BillingAddress;
use Adyen\Model\Checkout\BrowserInfo;
use Adyen\Service\Checkout;

class AdyenService
{
    use LoggerTrait;

    const logDirPath = 'adyen_logs';
    private $client;
    public function __construct()
    {
        $this->client = new Client();
        $this->client->setXApiKey(config('gateway.adyen.api_key'));
        $this->client->setEnvironment(config('gateway.adyen.environment'), config('gateway.adyen.url_prefix'));
    }

    public function createCheckoutPayment($data, $description_type){
        try {
            $billingAddress = [];

            switch ($data['type']){
                case 'googlepay' :
                    $paymentMethod = [
                        'type' => 'googlepay',
                        'googlePayToken' => $data['method_pay_token']
                    ];

                    $url_hook_success_adyen = route('payment.hook-success.ad.google-pay', ['gvctoken' => $data['gvctoken']]);
                    $url_hook_adyen = route('payment.hook.ad.google-pay', ['gvctoken' => $data['gvctoken']]);
                    break;
                case 'applepay' :
                    $paymentMethod = [
                        'type' => 'applepay',
                        'applePayToken' => $data['method_pay_token']
                    ];

                    $url_hook_success_adyen = route('payment.hook-success.ad.apple-pay', ['gvctoken' => $data['gvctoken']]);
                    $url_hook_adyen = route('payment.hook.ad.apple-pay', ['gvctoken' => $data['gvctoken']]);
                    break;
                default:
                    $paymentMethod = [
                        'type' => $data['type'],
                        'encryptedCardNumber' => $data['encryptedCardNumber'],
                        'encryptedExpiryMonth' => $data['encryptedExpiryMonth'],
                        'encryptedExpiryYear' => $data['encryptedExpiryYear'],
                        'encryptedSecurityCode' => existAndNotEmpty($data, 'encryptedSecurityCode') ? $data['encryptedSecurityCode'] : null,
                        'holderName' => $data['card_name'],
                    ];

                    $url_hook_success_adyen = route('payment.hook-success.adyen', ['gvctoken' => $data['gvctoken']]);
                    $url_hook_adyen = route('payment.hook.adyen', ['gvctoken' => $data['gvctoken']]);
                    $billingCountryAccepted = config('gateway.adyen.country_accept_billing_info');

                    $billingAddress = new BillingAddress();
                    if (in_array($data['country_code'], $billingCountryAccepted)) {
                        if (existAndNotEmpty($data, 'country_code')) {
                            $billingAddress->setCountry($data['country_code']);
                        }
                        if (existAndNotEmpty($data, 'city')) {
                            $billingAddress->setCity($data['city']);
                        }
                        if (existAndNotEmpty($data, 'address')) {
                            $billingAddress->setHouseNumberOrName($data['address']);
                        }
                        if (existAndNotEmpty($data, 'zipcode')) {
                            $billingAddress->setPostalCode($data['zipcode']);
                        }
                    }
                    break;
            }

            $browserInfo = new BrowserInfo();
            $browserInfo
                ->setAcceptHeader($data['acceptHeader'])
                ->setScreenWidth($data['screenWidth'])
                ->setJavaEnabled($data['javaEnabled'])
                ->setScreenHeight($data['screenHeight'])
                ->setTimeZoneOffset($data['timeZoneOffset'])
                ->setUserAgent($data['userAgent'])
                ->setLanguage($data['language'])
                ->setColorDepth($data['colorDepth']);

            $amount = [
                'currency' => 'USD',
                'value' => round(((float)$data['total'] * 100), 2),
            ];

            $paymentRequest = [
                'merchantAccount' => config('gateway.adyen.merchant_account'),
                'amount' => $amount,
                'reference' => "{$data['site_code']}_{$description_type} #{$data['order_f_id']}",
                'paymentMethod' => $paymentMethod,
                'returnUrl' => $url_hook_adyen,
                'channel' => 'web',
                'billingAddress' => $billingAddress,
                'browserInfo' => $browserInfo,
                'metadata' => [
                    "siteID" => $data['site_id'],
                    "type" => $data['transaction_type'],
                    "id" => $data['order_id']
                ],
                'additionalData' => [
                    'allowPartialAuth' => false
                ],
                "merchantRiskIndicator"=> [
                    "deliveryEmailAddress"=> "",
                    "deliveryAddressIndicator"=> "digitalGoods",
                    "deliveryTimeframe"=> "electronicDelivery",
                ]
            ];

            $this->loggerDebug([
                "type" => "adyen_create 1",
                "request" => $paymentRequest,
            ]);

            if (existAndNotEmpty($data, 'ip_cf')) {
                $paymentRequest['shopperIP'] = $data['ip_cf'];
            }else{
                if(existAndNotEmpty($data, 'ip')) $paymentRequest['shopperIP'] = $data['ip'];
            }

            if (existAndNotEmpty($data, 'order_user_email')) {
                $paymentRequest['shopperEmail'] = $data['order_user_email'];
                $paymentRequest['merchantRiskIndicator']['deliveryEmailAddress'] = $data['order_user_email'];
            }

            if (existAndNotEmpty($data, 'order_user_tel')) {
                $paymentRequest['threeDS2RequestData']['mobilePhone'] = $data['order_user_tel'];
            }


            if (existAndNotEmpty($data, 'turnOn3Ds')) {
                if($data['turnOn3Ds']) {
                    $paymentRequest['authenticationData'] = [
                        'attemptAuthentication' => 'always'
                    ];
                }
            }

            $checkoutService = new Checkout($this->client);
            $response = $checkoutService->payments($paymentRequest);
            $this->loggerPayment($data['order_f_id'], self::logDirPath, $data['type_payment'],'order_checkout', $response);

            if(!isset($response['resultCode'])) {
                return [
                    'status'  => false,
                    'message' => 'Your transaction was not successfully created. Please contact the service provider.'
                ];
            }
            $this->loggerDebug([
                "type" => "adyen_create 2",
                "request" => $paymentRequest,
                "response" => $response,
            ]);
            switch ($response['resultCode']) {
                case PaymentDetailsResponse::RESULT_CODE_AUTHORISED:
                    $response = array_merge($response,
                        [
                                    'url_hook' => $url_hook_success_adyen
                                ]);

                    return [
                        'status'     => true,
                        'is_success' => true,
                        'message'    => 'Create checkout successful',
                        'data'       => $response,
                    ];
                case PaymentDetailsResponse::RESULT_CODE_REDIRECT_SHOPPER:
                case PaymentDetailsResponse::RESULT_CODE_IDENTIFY_SHOPPER:
                case PaymentDetailsResponse::RESULT_CODE_CHALLENGE_SHOPPER:
                    return [
                        'status'     => true,
                        'is_success' => false,
                        'message'    => 'Create checkout successful',
                        'data'       => $response,
                    ];
                default:
                    $response = array_merge($response,
                        [
                            'url_redirect_fail' => $url_hook_adyen
                        ]);
                    return [
                        'status'  => true,
                        'is_success' => false,
                        'message' => 'Your transaction was not successfully created. Please check your payment information.',
                        'data'       => $response
                    ];
            }
        }  catch (\Exception $e) {
            $this->loggerPayment($data['order_f_id'], self::logDirPath, $data['type_payment'],'order_create_fail', ['message' => $e->getMessage()]);

            return [
               'status' => false,
               'message' => 'An error occurred while processing your payment. Please contact the service provider.'
           ];
        }
    }
    public function retrievePaymentIntent($order_data, $redirectResult){
        try {
            $detailsRequest = [
                'details' => $redirectResult,
            ];
            $paymentsService = new Checkout($this->client);
            $response = $paymentsService->paymentsDetails($detailsRequest);

            $this->loggerDebug([
                "type" => "adyen_retrieve",
                "data_input" => $order_data,
                "redirect_result" => $redirectResult,
                "retrieve" => $response,
            ]);

            $this->loggerPayment($order_data['order_f_id'], self::logDirPath, $order_data['type_payment'],'order_detail', $response);

            $cardType = mappingCardTypeAdyen($response['additionalData']['paymentMethod']);

            $result = [
                'status'          => false,
                'threeDSupport'   => false,
                'isEnrolled'      => false,
                'isPassed3d'      => false,
                'transactionID'   => '',
                'transactionDate' => '',
                'cardFirstNumber' => '',
                'cardLastNumber'  => '',
                'cardType'        => $cardType,
                'message'         => '',
                'api_response'    => $response,
                'cardName'        => null
            ];

            if(!isset($response['resultCode'])) {
                return [
                    'status'  => false,
                    'message' => 'An error occurred while processing your payment.',
                    'result'  => []
                ];
            }

            switch ($response['resultCode']) {
                case PaymentDetailsResponse::RESULT_CODE_AUTHORISED:
                    $result['status'] = true;

                    if($response['additionalData']['threeDAuthenticated'] == "true"
                        && $response['additionalData']['threeDAuthenticatedResponse'] == "Y"){
                        $result['isPassed3d'] = true;
                    }

                    if($response['additionalData']['liabilityShift'] == "true"){
                        $result['isEnrolled'] = true;
                    }

                    if(isset($response['additionalData']['threeDOffered'])){
                        if($response['additionalData']['threeDOffered'] == "true"){
                            $result['threeDSupport'] = true;
                        }
                    }

                    $result['cardFirstNumber']  = '';
                    $result['cardMiddleNumber'] = '';
                    $result['cardLastNumber']  = $response['additionalData']['cardSummary'];
                    $result['transactionID']   = $response['pspReference'];
                    $result['transactionDate'] = Carbon::now()->format('Y-m-d\TH:i:sO');
                    $result['cardNameResponse'] = null;

                    break;
                default:
                    $refusalReasonCode = existAndNotEmpty($response, 'refusalReasonCode') ? $response['refusalReasonCode'] : null;

                    if(empty($refusalReasonCode)){
                        $messageError = 'An error occurred while processing your payment.';
                    }else{
                        $messageError = $this->getRefusalReasonDescription($refusalReasonCode);
                    }

                    return [
                        'status'  => false,
                        'message' => $messageError,
                        'result'  => $result
                    ];

            }

            return $result;
        }  catch (\Exception $e) {
            
            $this->loggerExceptionPayment([
                'order_data' => $order_data,
                'redirect_result' => $redirectResult,
                'message' => $e->getMessage(),
                'line' => $e->getLine(),
                'file' => $e->getFile()
            ]);

            return [
                'status' => false,
                'message' => 'An error occurred while processing your payment.',
                'result'  => []
            ];
        }
    }

    public function getMerchantIdMethodApplePay()
    {
        $paymentsService = new Checkout($this->client);
        $response = $paymentsService->paymentMethods([
            'merchantAccount' => config('gateway.adyen.merchant_account'),
        ]);

        foreach ($response['paymentMethods'] as $paymentMethod) {
            if($paymentMethod['type'] == 'applepay'){
                return $paymentMethod['configuration']['merchantId'];
            }
        }
        return false;
    }

    public function getRefusalReasonDescription($code) {
        $reasons = [
            2  => "The transaction was declined by the system",
            3  => "The transaction is pending bank approval",
            4  => "A processing issue occurred",
            5  => "Your card is blocked",
            6  => "Your card has expired",
            7  => "An issue with the transaction amount",
            8  => "Incorrect card details",
            9  => "A connection issue with your bank",
            10 => "Unsupported transaction type for your card",
            11 => "Authentication failure",
            12 => "Insufficient funds on your card",
            14 => "A potential fraud risk",
            15 => "The transaction was cancelled",
            16 => "The transaction was cancelled by you",
            17 => "An incorrect pin was entered",
            18 => "Too many incorrect pin attempts",
            19 => "Pin verification failed",
            20 => "Fraud checks flagged this transaction",
            21 => "A submission error",
            22 => "Fraud prevention rules",
            23 => "Transaction not permitted by your bank",
            24 => "An incorrect cvc code",
            25 => "Your card has usage restrictions",
            26 => "A request to cancel recurring payments",
            27 => "Your card could not be used",
            28 => "Exceeded withdrawal amount limit",
            29 => "Exceeded withdrawal frequency limit",
            31 => "Suspected fraud detected by your bank",
            32 => "Incorrect billing address details",
            33 => "An online pin is required",
            34 => "A checking account is required",
            35 => "A savings account is required",
            36 => "A mobile pin is required",
            37 => "An incomplete contactless payment",
            38 => "An authentication requirement",
            39 => "A missing authentication response",
            40 => "Payment network was unavailable",
            41 => "Missing pin or signature verification",
            42 => "An authentication error",
            46 => "Retry limits set by the payment provider"
        ];

        return $reasons[$code] ?? "An error occurred while processing your payment.";
    }
}
