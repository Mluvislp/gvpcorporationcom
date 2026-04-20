<?php

namespace App\Services;

use App\Repositories\SiteRepository;

class SiteService{

    protected $siteRepository;

    public function __construct (SiteRepository $siteRepository){
        $this->siteRepository = $siteRepository;
    }

    public function checkExistSiteBySiteId($site_id){
        $check = $this->siteRepository->findByID($site_id);

        if ($check) {
            return true;
        }

        return false;
    }

    public function findSiteBySiteId($site_id){
        $check = $this->siteRepository->findByID($site_id);

        if ($check) {
            return $check;
        }

        return false;
    }

    public function getSiteDomainById($site_id){
        $site_name = $this->siteRepository->getSiteNameById($site_id);

        if($site_name){
            return 'https://www.'.$site_name;
        }

        return false;
    }
}
