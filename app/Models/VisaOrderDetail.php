<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class VisaOrderDetail extends Model
{
    use HasFactory;

    const TYPE_PROCESSING = 'Processing';

    public    $timestamps = false;
    protected $primaryKey = 'order_detail_id';
    protected $table      = 'visa_order_detail';
    protected $guarded    = [];

}
