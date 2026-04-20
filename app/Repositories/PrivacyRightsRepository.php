<?php

namespace App\Repositories;
use App\Models\VisaCorp\VisaPrivacyRights;
class PrivacyRightsRepository
{
    public static function getRdpStatus($site_id, $email)
    {
        return VisaPrivacyRights::query()->where('privacy_email', '=', $email)->where('privacy_site_id', '=', $site_id)->exists();
    }
}
