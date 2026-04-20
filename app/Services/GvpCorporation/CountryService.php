<?php

namespace App\Services\GvpCorporation;

use App\Repositories\GvpCorporation\CountryRepository;

class CountryService
{
    private $countryRepository;

    public function __construct(CountryRepository $countryRepository)
    {
        $this->countryRepository = $countryRepository;
    }

    public function getAll($orderColumn = 'country_order', $prefixOrder = 'ASC', $limit = null){
        return $this->countryRepository->getAll($orderColumn, $prefixOrder, $limit);
    }

    public function getByCountryCode($code){
        return $this->countryRepository->getByCountryCode($code);
    }
}
