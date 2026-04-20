<?php

namespace App\Repositories\GvpCorporation;

use App\Models\GvpCorporation\GvpOffice;

class OfficeRepository
{
    public function getAllOffice()
    {
        return GvpOffice::query()->where('office_active', '=', 'Y')->orderBy('office_order')->get();
    }
}
