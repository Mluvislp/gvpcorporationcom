<?php
namespace App\Repositories;

use App\Models\VisaCorp\ProductPort;
use App\Models\VisaCorp\ProductPortType;

class ProductPortRepository
{
    public static function findPortTypeById($site_id, $portTypeID)
    {
        return ProductPortType::where('type_id', $portTypeID)->where('type_site_id', $site_id)->where('type_active', 'Y')->first();
    }

    public static function findPortByIdAndPortType($portTypeID, $portID)
    {
        return ProductPort::where('port_id', $portID)->where('port_type_id', $portTypeID)->where('port_active', 'Y')->first();
    }

    public static function findPortById($portID)
    {
        return ProductPort::where('port_id', $portID)->where('port_active', 'Y')->first();
    }

}
