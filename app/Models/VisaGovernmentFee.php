<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class VisaGovernmentFee extends Model
{
    use HasFactory;

    public    $timestamps = false;
    protected $primaryKey = 'fee_visatype_id ';
    protected $table      = 'visa_government_fee';
    protected $guarded    = [];

}
