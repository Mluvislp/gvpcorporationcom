<?php
namespace App\Repositories;

use App\Models\VisaFee;

class FeeRepository
{
    public static function findByIDIN($site_id, $ID1s, $ID2s)
    {
        return VisaFee::on(ReturnConnect($site_id))
            ->whereRaw("fee_item_id_1 IN (".(isset($ID1s) && !empty($ID1s) ? $ID1s : '0').") AND fee_item_id_2 IN (".(isset($ID2s) && !empty($ID2s) ? $ID2s : '0').")")
            ->get();
    }

    public static function findByID1($site_id, $itemID1)
    {
        return VisaFee::on(ReturnConnect($site_id))
            ->where('fee_item_id_1', $itemID1)
            ->get();
    }

    public static function findByID($site_id, $itemID1, $itemID2)
    {
        return VisaFee::on(ReturnConnect($site_id))
            ->where('fee_item_id_1', $itemID1)
            ->where('fee_item_id_2', $itemID2)
            ->first();
    }
}
