<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class VisaOrder extends Model
{
    use HasFactory;

    public $timestamps = false;

    protected        $primaryKey         = 'order_id';
    protected        $table              = 'visa_order';
    protected        $guarded            = [];


    const METHOD_CYBERSOURCE      = 'Credit/Debit Card (CyberSource)';
    const METHOD_AMERICAN_EXPRESS = 'Credit/Debit Card (Amex)';
    const METHOD_PAYPAL_DIRECT    = 'Credit/Debit Card (Paypal)';
    const METHOD_STRIPE           = 'Credit/Debit Card (Stripe)';
    const METHOD_2C2P             = 'Credit/Debit Card (2C2P)';
    const METHOD_PAYPAL           = 'Paypal';
    const METHOD_AIRWALLEX        = 'Credit/Debit Card (Airwallex)';
    const METHOD_BANK_TRANSFER    = 'Bank Transfer';

    const PAYMENT_CYBERSOURCE      = 'credit_debit_card';
    const PAYMENT_PAYPAL_DIRECT    = 'credit_debit_card2';
    const PAYMENT_STRIPE           = 'credit_debit_card3';
    const PAYMENT_2C2P             = 'credit_debit_card4';
    const PAYMENT_PAYPAL           = 'checkout';
    const PAYMENT_AMERICAN_EXPRESS = 'amex_card';
    const PAYMENT_AIRWALLEX        = 'credit_debit_card5';
    const PAYMENT_BANK_TRANSFER    = 'bank_transfer';

    const STATUS_SUCCESS    = 'Success';
    const STATUS_FAIL       = 'Fail';
    const STATUS_PENDING    = 'Pending';
    const STATUS_PROCESSING = 'Processing';

    const CHANGE_PROCESSING_OLD = 'OLD';
    const CHANGE_PROCESSING_CHANGED = 'CHANGED';

    public function user()
    {
        return $this->belongsTo(\App\Models\VisaCorp\User::class, 'order_user_id')->select([
                'user_id',
                'user_name',
                'user_type',
                'user_telapi_international_format',
                'user_country_id',
                'user_insert_time',
                'user_email'
            ]
        );
    }
}
