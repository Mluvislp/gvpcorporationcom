<?php

namespace App\Services\Payment\PaymentGateway;

use App\Libraries\CurrencyApi\CurrencyApi;
use App\Repositories\PaymentGateway\GatewayTransactionRepository;
use App\Traits\LoggerTrait;
use Illuminate\Support\Facades\Session;
use App\Libraries\Paypal\PaypalCheckout;

class PayPalCheckoutService
{
    use LoggerTrait;

    const logFolder  = 'paypal_checkout_logs';

    private $payPalUrl;

    public function __construct()
    {
        if (config('gateway.paypal_checkout.environment') == 'sandbox') {
            $this->payPalUrl   = config('gateway.paypal_checkout.url');
        } else {
            $this->payPalUrl   = config('gateway.paypal_checkout.url_sb');
        }
    }

    public function checkout($data)
    {
        $exRateSession = [];

        if(Session::has('payPalExRateSessionData')){
            $exRateSession = Session::get("payPalExRateSessionData");
        }

        $timezone = $data['site_timezone'] * 3600;

        $refreshExchangeRates = $this->refreshExchangeRates($exRateSession, $timezone, true);
        Session::put("payPalExRateSessionData", $refreshExchangeRates);

        $exRateData       = $refreshExchangeRates['paypalExRateData'];
        $currencyCodeType = $exRateData['code'];
        $paymentAmount    = round($data['total'] * $exRateData['rate'], 2);
        $siteDomain       = str_replace(".", "", ReturnDomain($data['site_id']));
        $description      = "{$siteDomain} - {$data['type_description']} ID {$data['order_f_id']}";
        $type_description = strtolower($data['type_description']);

        $resArray = (new PaypalCheckout())->CallShortcutExpressCheckout(
                        $paymentAmount,
                        $currencyCodeType,
                        $data['type'],
                        $data['return_url'],
                        $data['cancel_url'],
                        $description,
                        $type_description);

        $ack = strtoupper($resArray["ACK"]);

        if ($ack == "SUCCESS" || $ack == "SUCCESSWITHWARNING") {
            $this->loggerPayment($data['order_id'], self::logFolder, $data['type_payment'],'create_checkout', $resArray);

            return [
                'status'     => true,
                'token'      => $resArray['TOKEN'],
                'exRateData' => $refreshExchangeRates,
                'url'        => $this->payPalUrl . $resArray["TOKEN"],
            ];
        } else {
            return [
                'status' => false,
                'message' => $this->getErrorMsg($resArray),
            ];
        }
    }

    public function confirmPayment($token, $payment_type , $currency_code_type, $order_id , $final_amount)
    {
        $getOrder = $this->getOrder($token);

        if($getOrder['status']){
            $resArray = (new PaypalCheckout())->ConfirmPayment($token, $getOrder['payer_id'], $payment_type, $currency_code_type, $final_amount);
            $ack = strtoupper($resArray["ACK"]);

            if ($ack == "SUCCESS" || $ack == "SUCESSWITHWARNING") {
                $this->loggerPayment($order_id, self::logFolder, $payment_type,'pay_success', $resArray);

                return [
                    'status' => true,
                    'create_time' => $resArray["TIMESTAMP"],
                    'transaction_id' => !empty($resArray["PAYMENTINFO_0_TRANSACTIONID"]) ? $resArray["PAYMENTINFO_0_TRANSACTIONID"] : $resArray["TRANSACTIONID"],
                    'receipt_id' => existAndNotEmpty($resArray, 'PAYMENTINFO_0_RECEIPTID') ? $resArray["PAYMENTINFO_0_RECEIPTID"] : "",
                    'api_response' => $resArray,
                ];
            }

            $this->loggerPayment($order_id, self::logFolder, $payment_type,'pay_failed', $resArray);

            return [
                'status' => false,
                'message' => $this->getErrorMsg($resArray),
            ];
        }else{
            $this->loggerPayment($order_id, self::logFolder, $payment_type,'pay_error', $getOrder);

            return [
                'status' => false,
                'message' => $getOrder['message'],
            ];
        }
    }

    public function getOrder($token)
    {
        $resArray = (new PaypalCheckout())->GetShippingDetails($token);

        $ack = strtoupper($resArray["ACK"]);

        if ($ack == "SUCCESS" || $ack == "SUCESSWITHWARNING") {

            return [
                'status' => true,
                'create_time' => $resArray["TIMESTAMP"],
                'payer_id' => $resArray['PAYERID'],
                'api_response' => $resArray,
            ];
        }

        return [
            'status' => false,
            'message' => $this->getErrorMsg($resArray),
        ];
    }

    public function cancel($order_id ,$payment_type)
    {
        $this->loggerPayment($order_id, self::logFolder, $payment_type,'pay_cancel');
    }

    public function refreshExchangeRates($sessionData, $timezone, $force = false)
    {

        if (empty($sessionData) || !is_array($sessionData)) {
            $sessionData = [];
            $sessionData['refreshExchangeRateTimestamp'] = 0;
            $sessionData['exchangeRateTimestamp']        = time();
            $sessionData['exchangeRateDateFormatted']    = date('M/d/Y', $sessionData['exchangeRateTimestamp'] + $timezone);
        }

        $srcCurrencyCode         = config('gateway.currency.default');
        $payPalExCode            = $srcCurrencyCode . config('gateway.currency.paypal_currency.currency');
        $payPalOffsetRate        = config('gateway.currency.paypal_currency.offset_rate');
        $defaultPayPalExRateData = config('currency.usd');

        $timestamp     = time();
        $safeTimestamp = 10 * 60; //10 minutes

        //reset if current time > 10p
        $timeCondition = ($timestamp - $sessionData['refreshExchangeRateTimestamp']) > $safeTimestamp;

        if ($force
            || $timeCondition
            || !existAndNotEmptyObj($sessionData, "paypalExRateData")
        ) {

            if (isset($sessionData['paypalExRateData'])) {
                $paypalExRateData = $sessionData['paypalExRateData'];
            } else {
                $paypalExRateData = $defaultPayPalExRateData;
            }

            $paypalCurrencyCode = $paypalExRateData['code'];

            $currencies = [];

            if (!in_array($paypalCurrencyCode, $currencies)) {
                array_push($currencies, $paypalCurrencyCode);
            }

            $exchangeRates = CurrencyApi::getCurrencyData($srcCurrencyCode, $currencies);

            if ($exchangeRates && isset($exchangeRates["success"]) && $exchangeRates["success"] == true) {
                if (isset($exchangeRates["quotes"])) {
                    foreach ($exchangeRates["quotes"] as $exCode => $exchangeRateValue) {
                        if ($exCode == $payPalExCode) {
                            $paypalExRateData['rate'] = $exchangeRateValue * $payPalOffsetRate;
                        }
                    }
                }

                $sessionData['exchangeRateTimestamp'] = (int)$exchangeRates['timestamp'];
            } else {
                $sessionData['exchangeRateTimestamp'] = time();
            }
            $sessionData['refreshExchangeRateTimestamp']    = time();
            $sessionData['exchangeRateDateFormatted']       = date('M/d/Y', $sessionData['exchangeRateTimestamp'] + $timezone);
            $sessionData['paypalExRateData']                = $paypalExRateData;
        }

        return $sessionData;
    }

    private function getErrorMsg($resArray){
        $ErrorCode = urldecode($resArray["L_ERRORCODE0"]);
        $ErrorShortMsg = urldecode($resArray["L_SHORTMESSAGE0"]);
        $ErrorLongMsg = urldecode($resArray["L_LONGMESSAGE0"]);
        $ErrorSeverityCode = urldecode($resArray["L_SEVERITYCODE0"]);
        $message = "Detailed Error Message: " . $ErrorLongMsg . ".";
        $message .= " Short Error Message: " . $ErrorShortMsg . ".";
        $message .= " Error Code: " . $ErrorCode . ".";
        $message .= " Error Severity Code: " . $ErrorSeverityCode . ".";

        return $message;
    }
}
