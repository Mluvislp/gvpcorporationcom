<?php

namespace App\Repositories;

use App\Models\VisaCorp\Site;

class SiteRepository {

    public function getSiteNameById ($site_id){
       $site = Site::where('site_id' , $site_id)->first();

       if($site) return $site->site_name;

       return false;
    }

    public function findByID($id){
        $site =  Site::where('site_id' , $id)->where('site_active' , 'Y')->first();

        if($site) return $site;

        return false;
    }
}
