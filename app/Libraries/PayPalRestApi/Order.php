<?php


namespace App\Libraries\PayPalRestApi;

/**
 * Class Order
 * @package Paypal
 * @property $status
 * @property $intent
 * @property PaymentSource $payment_source
 * @property PurchaseUnit[] $purchase_units
 * @property string $create_time
 * @property string $update_time
 * @property Links[] links
 */
class Order extends Obj
{
    const COMPLETED = 'COMPLETED';
}
