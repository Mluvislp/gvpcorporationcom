<?php

namespace App\Repositories\GvpCorporation;

use App\Models\GvpCorporation\GvpBanner;

class BannerRepository
{
    public function getByController($controller)
    {
        return GvpBanner::query()->where('banner_controller', '=', $controller)->first();
    }
}
