<?php
namespace App\Repositories;

use App\Models\VisaPort;
use App\Models\VisaPortType;

class PortRepository
{
    public static function findPortTypeById($site_id, $id)
    {
        return VisaPortType::on(ReturnConnect($site_id))
            ->where('type_active', 'Y')
            ->where('type_id', $id)
            ->first();
    }

    public static function findPortById($site_id, $id)
    {
        return VisaPort::on(ReturnConnect($site_id))
            ->where('port_active', 'Y')
            ->where('port_id', $id)
            ->first();
    }

}
