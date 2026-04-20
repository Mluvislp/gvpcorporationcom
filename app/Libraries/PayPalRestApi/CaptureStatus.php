<?php


namespace App\Libraries\PayPalRestApi;

/**
 * Class Authentication
 * @package Paypal
 * @property $liability_shift
 * @property $three_d_secure
 */
class CaptureStatus extends Obj
{
    const COMPLETED = 'COMPLETED';
    const PENDING = 'PENDING';
}
