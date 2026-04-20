<?php
namespace App\Repositories;

use App\Models\VisaOrderMember;

class OrderMemberRepository
{
    public static function findByOrderID($site_id, $order_id)
    {
        return VisaOrderMember::on(ReturnConnect($site_id))
            ->where('member_order_id', $order_id)
            ->get();
    }

}
