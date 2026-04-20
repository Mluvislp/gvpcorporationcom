<?php

namespace App\Services;

use App\Repositories\PrivacyRightsRepository;

class PrivacyRightsService
{
    function getRdpStatus($site_id, $email) {

        return PrivacyRightsRepository::getRdpStatus($site_id, $email);
    }
}
