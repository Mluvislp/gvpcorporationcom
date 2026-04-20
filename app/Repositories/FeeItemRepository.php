<?php
namespace App\Repositories;

use App\Models\VisaFeeItem;

class FeeItemRepository
{
    public static function findByIdAndType($site_id, $id, $type)
    {
        return VisaFeeItem::on(ReturnConnect($site_id))
            ->where('item_active', 'Y')
            ->where('item_type', $type)
            ->where('item_id', $id)
            ->first();
    }

    public static function findAllFeeItem($site_id)
    {
        return VisaFeeItem::on(ReturnConnect($site_id))
            ->where('item_active', 'Y')
            ->whereRaw("FIND_IN_SET(item_type, 'GroupApplicant,VisaType,Port,Car')")
            ->orderBy('item_order')
            ->get();
    }

    public static function findByType($site_id, $type)
    {
        return VisaFeeItem::on(ReturnConnect($site_id))
            ->where('item_active', 'Y')
            ->where('item_type', $type)
            ->orderBy('item_order')
            ->get();
    }


}
