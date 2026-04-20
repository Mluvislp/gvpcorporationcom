<?php
namespace App\Repositories;

use App\Models\VisaCorp\ProductProcessingFee;

class ProductProcessingFeeRepository
{
    public static function findSuperUrgent($site_id)
    {
        return ProductProcessingFee::where('processing_site_id', $site_id)
            ->where('processing_active', 'Y')
            ->orderBy('processing_date', 'ASC')
            ->orderBy('processing_order', 'DESC')
            ->first();
    }

    public static function findByIDNotActive($site_id, $id)
    {
        return ProductProcessingFee::where('processing_site_id', $site_id)
            ->where('processing_id', $id)
            ->first();
    }

    public static function findByProcessingDateAndBusinessDay($processingDays, $numberOfWeekendDay, $site_id, $group)
	{
        return ProductProcessingFee::where('processing_site_id', $site_id)
            ->where('processing_active', 'Y')
            ->where('processing_group', $group)
            ->where(function ($query) use ($processingDays, $numberOfWeekendDay) {
                $query->where(function ($q) use ($processingDays) {
                    $q->where('processing_working_day', 'all')
                    ->where('processing_date', '<=', $processingDays);
                })
                ->orWhere(function ($q) use ($processingDays, $numberOfWeekendDay) {
                    $q->where('processing_working_day', 'business')
                    ->where('processing_date', '<=', $processingDays - $numberOfWeekendDay);
                });
            })
            ->orderByDesc('processing_date')
            ->orderByDesc('processing_order')
            ->first();
	}

    public static function findAllDateDESC($site_id)
    {
        return ProductProcessingFee::where('processing_site_id', $site_id)
            ->where('processing_active', 'Y')
            ->orderBy('processing_date', 'DESC')
            ->get();
    }

}
