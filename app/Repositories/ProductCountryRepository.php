<?php
namespace App\Repositories;

use App\Models\VisaCorp\ProductCountry;

class ProductCountryRepository
{
    public static function findByCountryCode($country_code)
    {
        return ProductCountry::where('country_code', $country_code)->first();
    }

}
