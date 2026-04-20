<?php
namespace App\Repositories;

use App\Models\VisaBorderPort;

class BorderPortRepository
{
    public static function findByID($site_id, $port_id)
    {
        return VisaBorderPort::on(ReturnConnect($site_id))
            ->where('port_id', $port_id)
            ->first();
    }

}
