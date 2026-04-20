<?php

namespace App\Services\GvpCorporation;

use App\Repositories\GvpCorporation\OfficeRepository;

class OfficeService
{
    private $officeRepository;

    public function __construct(OfficeRepository $officeRepository)
    {
        $this->officeRepository = $officeRepository;
    }

    public function getAllOffice(){
        return $this->officeRepository->getAllOffice();
    }
}
