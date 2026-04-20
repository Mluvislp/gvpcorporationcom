<?php
namespace App\Repositories;

use App\Models\VisaCorp\ProductProcessingFee;
use App\Models\VisaCorp\ProductVisaFee;
use App\Models\VisaCorp\ProductVisaType;
use App\Models\VisaOrderDetail;

class OrderDetailRepository
{
    public static function findProductVisaType($site_id, $order_id)
    {
        $productCodes = VisaOrderDetail::on(ReturnConnect($site_id))
            ->where('order_id', $order_id)
            ->where('order_service_type', 'VisaType')
            ->pluck('order_service_product_code')
            ->toArray();

        if (empty($productCodes)) {
            return null;
        }

        return ProductVisaType::whereIn('type_product_code', $productCodes)
            ->where('type_active', 'Y')
            ->where('type_site_id', $site_id)
            ->first();
    }

    public static function findProductProcessingFee($site_id, $order_id)
    {
        $productCodes = VisaOrderDetail::on(ReturnConnect($site_id))
            ->where('order_id', $order_id)
            ->where('order_service_type', 'Processing')
            ->pluck('order_service_product_code')
            ->toArray();

        if (empty($productCodes)) {
            return null;
        }

        return ProductProcessingFee::whereIn('processing_product_code', $productCodes)
            ->where('processing_active', 'Y')
            ->where('processing_site_id', $site_id)
            ->first();
    }


    public static function findProductVisaFee($visa_type_id, $groupIDs)
    {
        return ProductVisaFee::where('visa_type_id', $visa_type_id)
            ->whereIn('group_id', explode(',', $groupIDs))
            ->get();
    }

    public static function findGovernmentFeeByMemberID($site_id, $order_id, $member_id)
    {
        return VisaOrderDetail::on(ReturnConnect($site_id))
            ->where('order_member_id', $member_id)
            ->where('order_id', $order_id)
            ->where('order_service_type', 'Goverment')
            ->first();
    }

    public static function findVisaType($site_id, $order_id)
    {
        return VisaOrderDetail::on(ReturnConnect($site_id))
            ->where('order_id', $order_id)
            ->where('order_service_type', 'VisaType')
            ->first();
    }

    public static function findProcessing($site_id, $order_id)
    {
        return VisaOrderDetail::on(ReturnConnect($site_id))
            ->where('order_id', $order_id)
            ->where('order_service_type', 'Processing')
            ->first();
    }

    public static function findExtraServices($site_id, $order_id)
    {
        return VisaOrderDetail::on(ReturnConnect($site_id))
            ->where('order_id', $order_id)
            ->where('order_service_type', 'ExtraService')
            ->get();
    }

    public static function findAddonServices($site_id, $order_id)
    {
        return VisaOrderDetail::on(ReturnConnect($site_id))
            ->where('order_id', $order_id)
            ->where('order_service_type', 'AddonService')
            ->get();
    }

    public static function findDiscountExtraServices($site_id, $order_id)
    {
        return VisaOrderDetail::on(ReturnConnect($site_id))
            ->where('order_id', $order_id)
            ->where('order_service_type', 'DiscountExtraService')
            ->get();
    }

    public static function findOtherFee($site_id, $order_id)
    {
        return VisaOrderDetail::on(ReturnConnect($site_id))
            ->where('order_id', $order_id)
            ->where('order_service_type', 'Other')
            ->get();
    }

}
