<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class VisaFeeExtraService extends Model
{
    use HasFactory;

    public    $timestamps = false;
    protected $table      = 'visa_fee_extra_service';
    protected $guarded    = [];

}
