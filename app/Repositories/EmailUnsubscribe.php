<?php

namespace App\Repositories;

use App\Models\VisaCorp\EmailUnsubscribe as EmailUnsubscribeModel;

class EmailUnsubscribe
{
    public static function checkExist($email)
    {
        $res = EmailUnsubscribeModel::where('email', $email)->first();

        if ($res) {
            return $res;
        } else {
            return false;
        }
    }

    public static function updateSiteIds($email, $siteIds)
    {
        return EmailUnsubscribeModel::where('email', '=' , $email)
            ->update(['site_ids' => $siteIds]);
    }

    public static function insertEmailUnsubscribe($email, $siteIds)
    {
        return EmailUnsubscribeModel::create(['email' => $email, 'site_ids' => $siteIds]);
    }
}

