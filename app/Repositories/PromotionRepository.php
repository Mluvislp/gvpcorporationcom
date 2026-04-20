<?php
namespace App\Repositories;

use App\Models\VisaPromotion;

class PromotionRepository
{
    public static function findValidCode($site_id, $code, $curDate)
    {
        $code = strtoupper($code);
        if(in_array($code, ['MEM20', 'FLASH30', 'TRIP20'])) {
            $result = VisaPromotion::on(ReturnConnect($site_id))->where('promotion_code', $code)->first();
            if($result && $code == $result->promotion_code) {
                return $result;
            }
        } else {
            $result = VisaPromotion::on(ReturnConnect($site_id))
            ->where('promotion_code', $code)
            ->where('promotion_startdate', '<=', $curDate)
            ->where('promotion_enddate', '>=', $curDate)
            ->first();
            if($result && $code == $result->promotion_code) {
                return $result;
            }
        }
        return false;
    }
}
