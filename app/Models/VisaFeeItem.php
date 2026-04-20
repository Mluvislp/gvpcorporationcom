<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class VisaFeeItem extends Model
{
    use HasFactory;

    const TYPE_EXTRASERVICE  = 'ExtraServices';
    const TYPE_COUNTRY       = 'Country';
    const TYPE_PORT          = 'Port';

    public    $timestamps = false;
    protected $primaryKey = 'item_id';
    protected $table      = 'visa_fee_item';
    protected $guarded    = [];

}
