<?php
namespace App\Repositories;

use App\Models\VisaCorp\ProductExtraService;

class ProductExtraServiceRepository
{
    public static function getProductExtraServiceBySiteID($site_id)
    {
        return ProductExtraService::whereIn('service_group_id', function ($query) use ($site_id) {
            $query->select('group_id')
                ->from('product_group_extra_service')
                ->where('group_site_id', $site_id);
        })->where('service_active', 'Y')->get();
    }

}
