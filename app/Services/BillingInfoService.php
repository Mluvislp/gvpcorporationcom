<?php

namespace App\Services;

use App\Repositories\BillingInfoRepository;

class BillingInfoService
{

    protected $billingInfoRepository;

    public function __construct(BillingInfoRepository $billingInfoRepository)
    {
        $this->billingInfoRepository = $billingInfoRepository;
    }

    public function workingBilling($type, $getSiteInfo, $order_id, $site_id, $userID, $firstName, $lastName, $countryCode, $state, $street, $city, $zip)
    {
        return $this->billingInfoRepository->workingBilling($type, $getSiteInfo, $order_id, $site_id, $userID, $firstName, $lastName, $countryCode, $state, $street, $city, $zip);
    }

    public function saveBillingInfo($site_id, $userID, $firstName, $lastName, $countryCode, $state, $street, $city, $zip)
    {
        return $this->billingInfoRepository->saveBillingInfo($site_id, $userID, $firstName, $lastName, $countryCode, $state, $street, $city, $zip);
    }

}
