<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class VisaFee extends Model
{
    use HasFactory;

    public    $timestamps = false;
    protected $primaryKey = 'fee_item_id_1';
    protected $table      = 'visa_fee';
    protected $guarded    = [];

}
