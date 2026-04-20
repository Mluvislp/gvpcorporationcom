<?php
namespace App\Repositories;

use App\Models\VisaCorp\ProductGovernmentFee;

class ProductGovernmentFeeRepository
{
    public static function findByCountryCodeAndVisaTypeId($country_code, $visa_type_id)
    {
        return ProductGovernmentFee::where('fee_visatype_id', $visa_type_id)->where('fee_country_code', $country_code)->first();
    }

}
