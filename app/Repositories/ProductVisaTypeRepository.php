<?php
namespace App\Repositories;

use App\Models\VisaCorp\ProductVisaType;

class ProductVisaTypeRepository
{
    public static function findBySiteId($site_id)
    {
        return ProductVisaType::where('type_site_id',$site_id)->where('type_active', 'Y')->get();
    }

}
