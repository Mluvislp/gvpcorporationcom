<?php
namespace App\Repositories;

use App\Models\VisaCorp\UserSiteInfo;

class UserSiteInfoCorp
{
    public static function findFirstByUserSite($user_id, $site_id)
    {
        return UserSiteInfo::where('user_id', '=' , $user_id)
            ->where('user_site_id', '=' , $site_id)
            ->first();
    }

    public static function updateUnsubscribe($user_id, $site_id, $user_is_subscribe)
    {
        return UserSiteInfo::where('user_id', '=' , $user_id)
            ->where('user_site_id', '=' , $site_id)
            ->update(['user_is_subscribe' => $user_is_subscribe]);
    }
}
