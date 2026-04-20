<?php
namespace App\Repositories;

use App\Models\VietNamVisaCorp\VietnamUserAds;
use App\Models\VisaCorp\UserAds;

class UserAdsRepository
{
    public static function findFirstBySiteIdOrIdAndEmail($site_id, $user_id, $user_email) {
        if(CheckIsVietNamVisaCorp($site_id)) {
            return VietnamUserAds::query()->where('user_site_id', '=', $site_id)
                ->where(function ($query) use ($user_email, $user_id) {
                    $query->where('user_email', '=', $user_email)
                        ->orWhere('user_id', '=', $user_id);
                })->first();
        } else {
            return UserAds::query()->where('user_site_id', '=', $site_id)
                ->where(function ($query) use ($user_email, $user_id) {
                    $query->where('user_email', '=', $user_email)
                        ->orWhere('user_id', '=', $user_id);
                })->first();
        }
    }

    public static function updateUserAdsStep($site_id, $user_id, $user_email, $user_step) {
        if(CheckIsVietNamVisaCorp($site_id)) {
            VietnamUserAds::query()->where('user_site_id', '=', $site_id)
                ->where(function ($query) use ($user_email) {
                    $query->where('user_email', '=', $user_email);
                })->update([
                    'user_id'           => $user_id,
                    'user_email'        => $user_email,
                    'user_step'         => $user_step,
                    'user_update_time'  => time(),
                ]);
        } else {
            UserAds::query()->where('user_site_id', '=', $site_id)
                ->where(function ($query) use ($user_email) {
                    $query->where('user_email', '=', $user_email);
                })->update([
                    'user_id'           => $user_id,
                    'user_email'        => $user_email,
                    'user_step'         => $user_step,
                    'user_update_time'  => time(),
                ]);
        }
    }

}