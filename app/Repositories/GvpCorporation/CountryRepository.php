<?php

namespace App\Repositories\GvpCorporation;

use App\Models\GvpCorporation\GvpCountry;

class CountryRepository
{
    public function getAll($orderColumn, $prefixOrder, $limit)
    {
        if($prefixOrder !== 'DESC') {
            $prefixOrder = 'ASC';
        }
        return GvpCountry::query()->where('country_active', '=', 'Y')->orderBy($orderColumn, $prefixOrder)->limit($limit)->get();
    }

    public function getByCountryCode($code)
    {
        return GvpCountry::query()->where('country_code', '=', $code)->where('country_active', '=', 'Y')->first();
    }
}
