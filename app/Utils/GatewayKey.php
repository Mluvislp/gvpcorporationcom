<?php

namespace App\Utils;

use App\Repositories\OrderRepository;
use App\Repositories\PaymentGateway\SiteConfigRepository;
use App\Traits\DateTimeTrait;
use Carbon\Carbon;

class GatewayKey
{
    const PAYPAL_DIRECT        = 'credit_debit_card2';
    const AMEX                 = 'amex_card';
    const STRIPE               = 'credit_debit_card3';
    const AIRWALLEX            = 'credit_debit_card5';
    const AIRWALLEX_GOOGLE_PAY = 'airwallex_google_pay';
    const AIRWALLEX_APPLE_PAY  = 'airwallex_apple_pay';
    const ADYEN_GOOGLE_PAY     = 'adyen_google_pay';
    const ADYEN_APPLE_PAY      = 'adyen_apple_pay';
    const PAYPAL_CHECKOUT      = 'checkout';
    const BANK_TRANSFER        = 'bank_transfer';
    const ADYEN                = 'credit_debit_card6';
    const PAYPAL_SMART_BUTTON  = 'paypal_smart_button';
    const WORLDPAY_CARD             = 'credit_debit_card7';
    const TAZAPAY_CARD         = 'tazapay_card';
    const TAZAPAY               = 'tazapay';
    const PAYPAL_CHECKOUT_SMART_BUTTON  = 'paypal_checkout_smart_button';
    const PAYPAL_GOOGLE_PAY  = 'paypal_google_pay';
    const PAYPAL_APPLE_PAY   = 'paypal_apple_pay';
    const HITPAY               = 'hitpay';
    const HITPAY_PAY_NOW       = 'hitpay_pay_now';
    const HITPAY_CARD          = 'hitpay_card';
}
