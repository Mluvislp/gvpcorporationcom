<?php
namespace App\Repositories;

use App\Models\VisaGovernmentFee;

class GovernmentFeeRepository
{
    public static function findByCountryIDAndVisaTypeId($site_id, $countryId, $visaTypeId)
    {
        return VisaGovernmentFee::on(ReturnConnect($site_id))
            ->where('fee_country_id', $countryId)
            ->where('fee_visatype_id', $visaTypeId)
            ->first();
    }

}
