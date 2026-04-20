<?php

namespace App\Services\GvpCorporation;

use App\Repositories\GvpCorporation\BannerRepository;

class BannerService
{
    private $bannerRepository;

    public function __construct(BannerRepository $bannerRepository)
    {
        $this->bannerRepository = $bannerRepository;
    }

    public function getByController($controller){
        return $this->bannerRepository->getByController($controller);
    }
}
