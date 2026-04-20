<?php

namespace App\Repositories;

use App\Models\VisaCorp\BillingSiteInfo;
use App\Models\VisaCorp\UserBillingInfo;
use App\Models\VietNamVisaCorp\VietnamBillingSiteInfo;
use App\Models\VietNamVisaCorp\VietnamUserBillingInfo;
use App\Services\OrderService;
use App\Services\MakePaymentService;

class BillingInfoRepository
{
    protected $orderService;
    protected $paymentService;

    public function __construct(OrderService $orderService, MakePaymentService $makePaymentService)
    {
        $this->orderService       = $orderService;
        $this->makePaymentService = $makePaymentService;
    }
    public function workingBilling($type, $getSiteInfo, $order_id, $site_id, $user_id, $firstName, $lastName, $countryCode, $state, $street, $city, $zip)
    {
        $billingID = self::saveBillingInfo(
            $site_id,
            $user_id,
            $firstName,
            $lastName,
            $countryCode,
            $state,
            $street,
            $city,
            $zip);

        switch ($type){
            case config('generate.type_payment.apply') :
                $order = $this->orderService->findOrderById($getSiteInfo, $order_id);
                if($order) {
                    $order->order_billing_id = $billingID;
                    $order->update();
                }
                break;
            case config('generate.type_payment.make_payment') :
                $payment = $this->makePaymentService->findPaymentById($getSiteInfo, $order_id);
                if($payment) {
                    $payment->payment_billing_id = $billingID;
                    $payment->update();
                }
                break;
            default: break;
        }
    }

    public static function saveBillingInfo($site_id, $userID, $firstName, $lastName, $countryCode, $state, $street, $city, $zip)
    {
        $instanceBillingInfo = self::findUserBillingInfo($userID, $site_id, $firstName, $lastName, $countryCode, $state, $street, $city, $zip);
        if(!$instanceBillingInfo) {
            $billingID = self::saveUserBillingInfo($userID, $site_id, $firstName, $lastName, $countryCode, $state, $street, $city, $zip);
            if($billingID) {
                self::saveBillingSiteInfo($billingID, $site_id);
            }
        } else {
            $billingID = $instanceBillingInfo->billing_id;
            $instanceBillingSiteInfo = self::findByBillingIdAndSiteId($instanceBillingInfo->billing_id, $site_id);
            if(!$instanceBillingSiteInfo) {
                self::saveBillingSiteInfo($instanceBillingInfo->billing_id, $site_id);
            }
        }
        return $billingID;
    }

    private static function findUserBillingInfo($user_id, $site_id, $billing_first_name, $billing_last_name, $billing_country, $billing_state, $billing_address, $billing_city, $billing_zipcode) {
        if(CheckIsVietNamVisaCorp($site_id)) {
            return VietnamUserBillingInfo
                ::where('billing_user_id', $user_id)
                ->where('billing_first_name', $billing_first_name)
                ->where('billing_last_name', $billing_last_name)
                ->where('billing_country', $billing_country)
                ->where('billing_state', $billing_state)
                ->where('billing_address', $billing_address)
                ->where('billing_city', $billing_city)
                ->where('billing_zipcode', $billing_zipcode)
                ->first();
        }
        return UserBillingInfo
            ::where('billing_user_id', $user_id)
            ->where('billing_first_name', $billing_first_name)
            ->where('billing_last_name', $billing_last_name)
            ->where('billing_country', $billing_country)
            ->where('billing_state', $billing_state)
            ->where('billing_address', $billing_address)
            ->where('billing_city', $billing_city)
            ->where('billing_zipcode', $billing_zipcode)
            ->first();
    }

    private static function saveUserBillingInfo($user_id, $site_id, $billing_first_name, $billing_last_name, $billing_country, $billing_state, $billing_address, $billing_city, $billing_zipcode) {
        $data['billing_user_id']    = $user_id;
        $data['billing_first_name'] = $billing_first_name;
        $data['billing_last_name']  = $billing_last_name;
        $data['billing_country']    = $billing_country;
        $data['billing_state']      = $billing_state;
        $data['billing_address']    = $billing_address;
        $data['billing_city']       = $billing_city;
        $data['billing_zipcode']    = $billing_zipcode;

        if(CheckIsVietNamVisaCorp($site_id)) {
            $result = VietnamUserBillingInfo::create($data)->id;
        } else {
            $result = UserBillingInfo::create($data)->id;
        }


        return $result ?: 0;
    }

    private static function saveBillingSiteInfo($billing_id, $site_id) {

        $data['billing_id']          = $billing_id;
        $data['billing_site_id']     = $site_id;
        $data['billing_insert_time'] = time();

        if(CheckIsVietNamVisaCorp($site_id)) {
            VietnamBillingSiteInfo::create($data);
        } else {
            BillingSiteInfo::create($data);
        }
    }

    private static function findByBillingIdAndSiteId($billing_id, $site_id) {
        if(CheckIsVietNamVisaCorp($site_id)) {
            return VietnamBillingSiteInfo
                ::where('billing_id', $billing_id)
                ->where('billing_site_id', $site_id)
                ->first();
        }
        return BillingSiteInfo
            ::where('billing_id', $billing_id)
            ->where('billing_site_id', $site_id)
            ->first();
    }

}
