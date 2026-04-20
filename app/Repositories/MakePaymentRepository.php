<?php

namespace App\Repositories;

use App\Models\VietNamVisaCorp\UserVietnam;
use App\Models\VisaCorp\User;
use App\Models\VisaPayment;
use App\Utils\IpApi;

class MakePaymentRepository
{
    public function checkPaymentForToken($site_id, $order_id, $total){
        $order = VisaPayment::on(ReturnConnect($site_id))
                                  ->where('payment_id', $order_id)
                                  ->where(function ($query) {
                                        $query->where('payment_status', 'Pending')
                                              ->orWhere('payment_status', 'Fail');
                                  })
                                  ->first();

        if(!$order) return false;

        if($order->payment_amount == $total) return true ;

        return false;
    }

    public function setViewedStep4($site_id, $order_id){
        return VisaPayment::on(ReturnConnect($site_id))
                          ->where('payment_id', $order_id)
                          ->update([
                              'payment_isviewed_step4' => config('generate.order.viewed')
                          ]);

    }

    public function getUserId($site_id, $order_id){
        $payment = VisaPayment::on(ReturnConnect($site_id))->where('payment_id', $order_id)->first();
        return $payment ? $payment->payment_user_id : false;
    }

    public function getUserInfor($site_id, $order_id){
        $payment = VisaPayment::on(ReturnConnect($site_id))->where('payment_id', $order_id)->first();
        $user = false;
        
        if($payment) {
            if(CheckIsVietNamVisaCorp($site_id)) {
                $user = UserVietnam::where('user_id', $payment->payment_user_id)->first();
            } else {
                $user = User::where('user_id', $payment->payment_user_id)->first();
            }
        }

        return $user;
    }

    public function getUserEmail($site_id, $order_id){
        $payment = VisaPayment::on(ReturnConnect($site_id))->where('payment_id', $order_id)->first();
        if($payment) {
            if(CheckIsVietNamVisaCorp($site_id)) {
                $user = UserVietnam::where('user_id', $payment->payment_user_id)->first();
            } else {
                $user = User::where('user_id', $payment->payment_user_id)->first();
            }
        }
        if($user) {
            return $user->user_email;
        } else {
            return '';
        }
    }

    public function getUserTelapiInternationalFormat($site_id, $order_id){
        $payment = VisaPayment::on(ReturnConnect($site_id))->where('payment_id', $order_id)->first();
        if($payment) {
            if(CheckIsVietNamVisaCorp($site_id)) {
                $user = UserVietnam::where('user_id', $payment->payment_user_id)->first();
            } else {
                $user = User::where('user_id', $payment->payment_user_id)->first();
            }
        }
        if($user) {
            return $user->user_telapi_international_format;
        } else {
            return '';
        }
    }

    public function findPaymentById($site_info, $payment_id)
    {
        $query = VisaPayment::on($site_info['connect'])->where('payment_id', $payment_id);

        if (CheckExistTable($site_info['id'], 'visa_payment_extends')) {
            $query->with('paymentExtends');
        }

        $order = $query->first();

        if ($order) return $order;

        return false;
    }

    public function updatePaymentStatus($site_info, $payment_id, $status, $other_data_update = [])
    {
        $query = VisaPayment::on($site_info['connect']);
        $query->where('payment_id', $payment_id);
        $order = $query->first();

        if ($order) {
            $dataUpdate = [ 'payment_status' => $status ];

            if (!empty($other_data_update)) $dataUpdate = array_merge($dataUpdate, $other_data_update);

            return $order->update($dataUpdate);
        }

        return false;

    }

    public function generateSessionMakePayment($site_id, $sfToken, $decodeValue) {
        $paymentWithSfToken = VisaPayment::on(ReturnConnect($site_id))
            ->where('payment_salesforce_token', $sfToken)
            ->first();
        if(!$paymentWithSfToken) {
            $ipInfo = IpApi::info_ip($_SERVER['REMOTE_ADDR']);
            $ipCountryCode = strtoupper($ipInfo->countryCode);
            $userFromSfToken = UserRepository::findUserByEmail($site_id, $decodeValue->account_email);

            if(!$userFromSfToken) {
                $accountIDFromSfToken = UserRepository::findBySalesforceId($site_id, $decodeValue->account_id);
                if($accountIDFromSfToken) {
                    return ['status' => false, 'message' => 'User Email not found but found Account ID'];
                }
                $name               = $decodeValue->account_name;
                $email              = $decodeValue->account_email;
                $tel                = $decodeValue->account_phone;
                $password           = salt();
                $address            = '';
                $country_phone_code = '';
                $userFromSfToken    = UserRepository::register($site_id, $name, $email, $password, $tel, $address, $country_phone_code, $ipCountryCode);
                if(!$userFromSfToken['status']) {
                    return ['status' => false, 'message' => 'Cannot create new user'];
                }
                $userFromSfTokenID = $userFromSfToken['data']['user_id'];
            } else {
                if($userFromSfToken->user_active == 'N') {
                    return ['status' => false, 'message' => 'User is not active'];
                }
                if($userFromSfToken->user_salesforce_id !== $decodeValue->account_id && $userFromSfToken->user_salesforce_id) {
                    return ['status' => false, 'message' => 'User Email found but Account ID not the same'];
                }
                $userFromSfTokenID = $userFromSfToken->user_id;
            }
            $dataRes = [
                'user_id'              => $userFromSfTokenID,
                'total_payment'        => $decodeValue->total_payment,
                'currency'             => $decodeValue->curency,
                'payment_for_database' => '+ Others',
                'payment_note'         => 'Payment for ' . $decodeValue->opportunity_name,
                'payment_for'          => [
                    'other' => true
                ]
            ];

            $userRegion1 = in_array($ipCountryCode, []);
            $userRegion2 = $userRegion1 ? false : (in_array($ipCountryCode, ["AT","BE","BG","HR","CY","CZ","DK","EE","FI","FR","DE","GR","HU","IE","IT","LV","LT","LU","MT","NL","PL","PT","RO","SK","SI","ES","SE","GB","IS","LI","NO"]));
            $userRegion3 = !$userRegion1 && !$userRegion2 ? true : false;
            $scopeUserCookie = [
                'default_analytics_storage'  => $userRegion1 ? 'denied' : ($userRegion2 ? 'denied' : ($ipCountryCode == 'US' ? ''       : 'granted')),
                'default_ad_storage'         => $userRegion1 ? 'denied' : ($userRegion2 ? 'denied' : ($ipCountryCode == 'US' ? ''       : 'granted')),
                'default_ad_user_data'       => $userRegion1 ? 'denied' : ($userRegion2 ? 'denied' : ($ipCountryCode == 'US' ? 'denied' : 'granted')),
                'default_ad_personalization' => $userRegion1 ? 'denied' : ($userRegion2 ? 'denied' : ($ipCountryCode == 'US' ? 'denied' : 'granted')),
            ];

            $data['payment_user_id']                           = $dataRes['user_id'];
            $data['payment_amount']                            = $dataRes['total_payment'];
            $data['payment_for']                               = $dataRes['payment_for_database'];
            $data['payment_note']                              = $dataRes['payment_note'];
            $data['payment_method']                            = ' ';
            $data['payment_salesforce_token']                  = $sfToken;
            $data['payment_insertdate']                        = time();
            $data['payment_user_ip']                           = $_SERVER['REMOTE_ADDR'];
            $data['payment_date']                              = 0;
            $data['payment_status']                            = 'Pending';

            $data['payment_ga_client_id']                      = isset($_COOKIE['_ga']) ? (substr($_COOKIE['_ga'], 6) ?: '') : '';
            $data['payment_cookie_ip_country_code']            = $ipCountryCode;

            $data['payment_analytics_storage']                 = 'unspecified';
            $data['payment_ad_storage']                        = 'unspecified';
            $data['payment_ad_user_data']                      = 'unspecified';
            $data['payment_ad_personalization']                = 'unspecified';

            $data['payment_cookie_default_analytics_storage']  = $scopeUserCookie['default_analytics_storage'];
            $data['payment_cookie_default_ad_storage']         = $scopeUserCookie['default_ad_storage'];
            $data['payment_cookie_default_ad_user_data']       = $scopeUserCookie['default_ad_user_data'];
            $data['payment_cookie_default_ad_personalization'] = $scopeUserCookie['default_ad_personalization'];

            $payment = VisaPayment::on(ReturnConnect($site_id))->create($data);

            $payment->payment_format_id = newFormatPaymentId($payment->payment_insertdate, $payment->payment_id, $site_id);
            $payment->update();

            /* Call Api Integration - Insert/Update Case */
            /*$requestIntegration = [
                'site_id'    => $site_id,
                'payment_id' => $payment->payment_id
            ];
            (new ApiIntegrationRepo)->insertPayment($requestIntegration);*/
            /* End Call Api Integration */

            $makePaymentSessionData["paymentId"]             = $payment->payment_id;
            $makePaymentSessionData["fPaymentID"]            = $payment->payment_format_id;
            $makePaymentSessionData["needToSaveMakePayment"] = false;
            $makePaymentSessionData["amount"]                = $payment->payment_amount;
            $makePaymentSessionData["total"]                 = $payment->payment_amount;
            $makePaymentSessionData["payFor"]                = $payment->payment_for;
            $makePaymentSessionData["checkedPayFor"]         = $dataRes['payment_for'];
            $makePaymentSessionData["note"]                  = $payment->payment_note;
            $makePaymentSessionData["sftoken"]               = $sfToken;
            $makePaymentSessionData["userIDFromSalesforce"]  = $dataRes['user_id'];
            $makePaymentSessionData["userid"]                = $dataRes['user_id'];
            $makePaymentSessionData["order"]                 = NULL;
        } else {
            if(!UserRepository::findByIDAndActive($paymentWithSfToken->payment_user_id, $site_id)) {
                return ['status' => false, 'message' => 'User is not active'];
            }
            if($paymentWithSfToken->payment_status !== VisaPayment::STATUS_SUCCESS) {
                $makePaymentSessionData["paymentId"]             = $paymentWithSfToken->payment_id;
                $makePaymentSessionData["fPaymentID"]            = $paymentWithSfToken->payment_format_id;
                $makePaymentSessionData["needToSaveMakePayment"] = false;
                $makePaymentSessionData["total"]                 = $paymentWithSfToken->payment_amount;
                $makePaymentSessionData["amount"]                = $paymentWithSfToken->payment_amount;
                $makePaymentSessionData["payFor"]                = $paymentWithSfToken->payment_for;
                $makePaymentSessionData["checkedPayFor"]         = $this->renderArrayPayFor($paymentWithSfToken->payment_for);
                $makePaymentSessionData["note"]                  = $paymentWithSfToken->payment_note;
                $makePaymentSessionData["sftoken"]               = $sfToken;
                $makePaymentSessionData["userid"]                = $paymentWithSfToken->payment_user_id;
                $makePaymentSessionData["order"]                 = NULL;
            } else {
                return ['status' => false, 'message' => 'This payment has been successfully paid'];
            }
        }
        $data = [
            'note'          => $makePaymentSessionData['note'],
            'payFor'        => $makePaymentSessionData['payFor'],
            'checkedPayFor' => $makePaymentSessionData['checkedPayFor'],
            'order'         => $makePaymentSessionData['order'],
            'userid'        => $makePaymentSessionData['userid'],
        ];
        $localDomain = generateDomainName($site_id);
        $token = [
            "iss"                   => $localDomain,
            'data'                  => $data,
            'total'                 => $makePaymentSessionData['total'],
            'order_id'              => $makePaymentSessionData['paymentId'],
            'f_order_id'            => $makePaymentSessionData['fPaymentID'],
            'site_id'               => $site_id,
            'type'                  => 'MakePayment',
            'redirect_response_url' => $localDomain.'/make-payment?action=paymentConfirm&',
            'hook_url'              => $localDomain.'/make-payment?action=webhookpayment',
            "iat"                   => time(),
            "nbf"                   => time(),
            "exp"                   => time() + 60 * 60 * 24
        ];
        return ['status' => true, 'data' => $token];
    }

    public function renderArrayPayFor($text) {
        $checkedPayFor = array();
        $payForArray = explode('<br>', $text);
        $kPayForGovernmentFee = "+ Government & Admin Fee";
        $kPayForCarpick = "+ Car pick-up";
        $kPayForFastcheck = "+ Airport fast-track";
        $kPayForVisafee = "+ Visa fee";
        $kPayForOthers = "+ Others";
        foreach ($payForArray as $payForKey) {
            switch ($payForKey) {
                case $kPayForGovernmentFee:
                    $checkedPayFor['penalty'] = true;
                    break;
                case $kPayForCarpick:
                    $checkedPayFor['carpick'] = true;
                    break;
                case $kPayForFastcheck:
                    $checkedPayFor['fastcheck'] = true;
                    break;
                case $kPayForVisafee:
                    $checkedPayFor['visafee'] = true;
                    break;
                case $kPayForOthers:
                    $checkedPayFor['other'] = true;
                    break;
            }
        }
        return $checkedPayFor;
    }
}
