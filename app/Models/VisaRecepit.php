<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class VisaRecepit extends Model
{
    use HasFactory;

    public $timestamps = false;

    protected $primaryKey = 'order_id';
    protected $table      = 'visa_receipt';
    protected $guarded    = [];

    public function order()
    {
        return $this->belongsTo(VisaOrder::class, 'receipt_order_id');
    }
}
