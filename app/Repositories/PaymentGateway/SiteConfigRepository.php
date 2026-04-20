<?php

namespace App\Repositories\PaymentGateway;

use App\Models\VisaCorp\Site;
use App\Models\VisaCorp\SiteConfig;

class SiteConfigRepository
{
    public function getConfigBySiteId($site_id, $conditions = [])
    {
        $res = SiteConfig::where('config_site_id', $site_id);

        if(!empty($conditions)){
            $res->where($conditions);
        }

        return $res->first();
    }

    public function getSiteIdBySiteName($site_name, $conditions = [])
    {
        $res = Site::where('site_name', $site_name);

        if(!empty($conditions)){
            $res->where($conditions);
        }

        return $res->first();
    }
}
