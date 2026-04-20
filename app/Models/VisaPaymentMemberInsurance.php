<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class VisaPaymentMemberInsurance extends Model
{
    use HasFactory;
    protected $primaryKey = 'member_id';
    protected $table = 'visa_payment_member_insurance';
    protected $guarded = [];
    public $timestamps = false;

    public function paymentExtend(){
        return $this->belongsTo(VisaPaymentExtends::class , 'member_payment_extends_id');
    }
}
