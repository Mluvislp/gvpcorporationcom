<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class VisaPaymentExtends extends Model
{
    use HasFactory;
    protected $primaryKey = 'payment_extends_id';
    protected $table = 'visa_payment_extends';
    protected $guarded = [];
    public $timestamps = false;

    const SOURCE_SALE      = 'Sale';
    const SOURCE_ORDER     = 'Order';
    const SOURCE_INSURANCE = 'Insurance';

    public function payment(){
        return $this->belongsTo(VisaPayment::class , 'payment_id');
    }

    public function memberInsurance(){
        return $this->hasMany(VisaPaymentMemberInsurance::class , 'member_payment_extends_id', 'payment_extends_id' );
    }
}
