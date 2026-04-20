<?php

namespace App\Traits;
trait SiteTrait
{
    use TimeZoneTrait;

    public function genSiteInfo($site_id)
    {
        return [
            'id'             => $site_id,
            'name'           => ReturnSiteName($site_id),
            'code'           => ReturnSiteCode($site_id),
            'number'         => ReturnSiteNumber($site_id),
            'connect'        => ReturnConnect($site_id),
            'domain'         => ReturnDomain($site_id),
            'local_timezone' => $this->getLocalTimeZone(ReturnSiteCode($site_id))
        ];
    }
}
