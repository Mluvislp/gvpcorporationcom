<?php

namespace App\Traits;

use App\Repositories\CountryRepository;
use App\Utils\GatewayKey;
use Illuminate\Support\Facades\Session;

trait SessionTrait
{
    public function setTransactionDetailSession($data, $reference_id, $mid_char = '')
    {
        $payment_gateway_key = $data['payment_gateway_key'];
        $ssName              = $payment_gateway_key . "_" . $reference_id;

        if (!empty($mid_char)) {
            $ssName = $payment_gateway_key . "_{$mid_char}_" . $reference_id;
        }

        $oldSession = [];
        if (Session::has($ssName)) {
            $oldSession = Session::get($ssName);
            Session::remove($ssName);
        }

        $country_name = "";
        if (existAndNotEmpty($data, 'country_code')) {
            $country_name = (new CountryRepository)->getCountryNameGeneralByCode($data['country_code']);
        }

        $detailData = [
            'transactionID'      => $reference_id,
            'transactionDate'    => existAndNotEmpty($data, 'transaction_date') ? $data['transaction_date'] : (existAndNotEmpty($oldSession, 'transactionDate') ? $oldSession['transactionDate'] : null),
            'billingCountryName' => existAndNotEmpty($data, 'country_code') ? $country_name : (existAndNotEmpty($oldSession, 'billingCountryName') ? $oldSession['billingCountryName'] : null),
            'billingCountryCode' => existAndNotEmpty($data, 'country_code') ? $data['country_code'] : (existAndNotEmpty($oldSession, 'billingCountryCode') ? $oldSession['billingCountryCode'] : null),
            'cardName'           => existAndNotEmpty($data, 'card_name') ? $data['card_name'] : (existAndNotEmpty($data, 'card_first_name') ? $data['card_first_name'] . ' ' . $data['card_last_name'] : (existAndNotEmpty($oldSession, 'cardName') ? $oldSession['cardName'] : null)),
            'cardType'           => existAndNotEmpty($data, 'card_type') ? $data['card_type'] : (existAndNotEmpty($oldSession, 'cardType') ? $oldSession['cardType'] : null),
            'cardFirstNumber'    => existAndNotEmpty($data, 'card_first_number') ? $data['card_first_number'] : (existAndNotEmpty($oldSession, 'cardFirstNumber') ? $oldSession['cardFirstNumber'] : "xxxx"),
            'cardMiddleNumber'   => existAndNotEmpty($data, 'card_middle_number') ? $data['card_middle_number'] : (existAndNotEmpty($oldSession, 'cardMiddleNumber') ? $oldSession['cardMiddleNumber'] : "xxxx"),
            'cardLastNumber'     => existAndNotEmpty($data, 'card_last_number') ? $data['card_last_number'] : (existAndNotEmpty($oldSession, 'cardLastNumber') ? $oldSession['cardLastNumber'] : "xxxx"),
            'isEnrolled'         => isset($data['is_enrolled']) ? $data['is_enrolled'] : (isset($oldSession['isEnrolled']) ? $oldSession['isEnrolled'] : null),
            'isPassed3d'         => isset($data['is_passed_3d']) ? $data['is_passed_3d'] : (isset($oldSession['isPassed3d']) ? $oldSession['isPassed3d'] : null),
            'threeDSupport'      => isset($data['three_d_support']) ? $data['three_d_support'] : (isset($oldSession['isPassed3d']) ? $oldSession['isPassed3d'] : null),
        ];
        switch ($data['payment_gateway_key']) {
            case GatewayKey::PAYPAL_DIRECT :
                $detailData['paypalRequestId'] = existAndNotEmpty($data, 'paypal_request_id') ? $data['paypal_request_id'] : (existAndNotEmpty($oldSession, 'paypalRequestId') ? $oldSession['paypalRequestId'] : null);
                break;
            case GatewayKey::PAYPAL_CHECKOUT :
                $detailData['payPalReceiptID']           = existAndNotEmpty($data, 'pp_receipt_id') ? $data['pp_receipt_id'] : (existAndNotEmpty($oldSession, 'payPalReceiptID') ? $oldSession['payPalReceiptID'] : null);
                $detailData['paypalExRateData']          = existAndNotEmpty($data, 'pp_ex_rate_data') ? $data['pp_ex_rate_data'] : (existAndNotEmpty($oldSession, 'paypalExRateData') ? $oldSession['paypalExRateData'] : null);
                $detailData['exchangeRateTimestamp']     = existAndNotEmpty($data, 'exchange_rate_timestamp') ? $data['exchange_rate_timestamp'] : (existAndNotEmpty($oldSession, 'exchangeRateTimestamp') ? $oldSession['exchangeRateTimestamp'] : null);
                $detailData['exchangeRateDateFormatted'] = existAndNotEmpty($data, 'exchange_rate_date_formatted') ? $data['exchange_rate_date_formatted'] : (existAndNotEmpty($oldSession, 'exchangeRateDateFormatted') ? $oldSession['exchangeRateDateFormatted'] : null);
                $detailData['g2sCreditExRateData']       = existAndNotEmpty($data, 'g2s_credit_ex_rate_data') ? $data['g2s_credit_ex_rate_data'] : (existAndNotEmpty($oldSession, 'g2sCreditExRateData') ? $oldSession['g2sCreditExRateData'] : null);
                break;
            case GatewayKey::AMEX:
                if(existAndNotEmpty($data, 'source_of_funds')){
                    $detailData['extendData']['sourceOfFunds'] = $data['source_of_funds'];
                }
                if(existAndNotEmpty($data, 'redirect_html')){
                    $detailData['extendData']['redirectHtml'] = $data['redirect_html'];
                }
               break;
            case GatewayKey::WORLDPAY_CARD:
                if(existAndNotEmpty($data, 'supply3dsDeviceData')){
                    $detailData['supply3dsDeviceData'] = $data['supply3dsDeviceData'];
                }
               break;
        }
        Session::put($ssName, $detailData);
    }

    public function setTransactionSession($payment_gateway_key, $reference_id, $data, $mid_char = '')
    {
        $ssName              = $payment_gateway_key . "_" . $reference_id;

        if (!empty($mid_char)) {
            $ssName = $payment_gateway_key . "_{$mid_char}_" . $reference_id;
        }

        if (Session::has($ssName)) {
            Session::remove($ssName);
        }

        Session::put($ssName, $data);
    }

    public function getTransactionSession($payment_gateway_key, $reference_id, $mid_char = '')
    {
        $ssName = $payment_gateway_key . "_" . $reference_id;

        if(!empty($mid_char)){
            $ssName = $payment_gateway_key . "_{$mid_char}_" . $reference_id;
        }

        if (Session::has($ssName)) {
            return Session::get($ssName);
        }

        return [];
    }

    public function updateTransactionSessionKey($payment_gateway_key, $old_reference_id, $new_reference_id, $mid_char = '')
    {
        $oldSsName = $payment_gateway_key . "_" . $old_reference_id;
        $newSsName = $payment_gateway_key . "_" . $new_reference_id;

        if (!empty($mid_char)) {
            $oldSsName = $payment_gateway_key . "_{$mid_char}_" . $old_reference_id;
            $newSsName = $payment_gateway_key . "_{$mid_char}_" . $new_reference_id;
        }

        if (Session::has($oldSsName)) {
            $sessionData = Session::get($oldSsName);
            Session::remove($oldSsName);
            Session::put($newSsName, $sessionData);
        }
    }

    public function removeTransactionSession($payment_gateway_key, $reference_id, $mid_char = '')
    {
        $ssName = $payment_gateway_key . "_" . $reference_id;

        if(!empty($mid_char)){
            $ssName = $payment_gateway_key . "_{$mid_char}_" . $reference_id;
        }

        if (Session::has($ssName)) {
            Session::remove($ssName);
        }
    }

    public function setCrossDomainSession($data)
    {
        if (Session::has('crossDomainParam')) {
            Session::remove('crossDomainParam');
        }
        Session::put('crossDomainParam', $data);
    }

    public function getCrossDomainSession()
    {
        if (Session::has('crossDomainParam')) {
            return Session::get('crossDomainParam');
        }
        return false;
    }

    public function removeCrossDomainSession()
    {
        if (Session::has('crossDomainParam')) {
            Session::remove('crossDomainParam');
        }
    }

    public function setUtmTrackingSession($data)
    {
        if (Session::has('utmTrackingParam')) {
            Session::remove('utmTrackingParam');
        }
        Session::put('utmTrackingParam', $data);
    }

    public function getUtmTrackingSession()
    {
        if (Session::has('utmTrackingParam')) {
            return Session::get('utmTrackingParam');
        }
        return false;
    }

    public function removeUtmTrackingSession()
    {
        if (Session::has('utmTrackingParam')) {
            Session::remove('utmTrackingParam');
        }
    }

    public function setCountDownSession($session_name, $second)
    {
        $expirationTime = time() + $second;
        session([$session_name => $expirationTime]);
    }

    public function checkCountDownSession($session_name)
    {
        $expirationTime = session($session_name);
        $currentTime = time();

        if (!$expirationTime || $currentTime >= $expirationTime) {
            return true;
        }

        return $expirationTime - $currentTime;
    }


}
