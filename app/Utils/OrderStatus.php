<?php

namespace App\Utils;

use App\Repositories\OrderRepository;
use App\Repositories\PaymentGateway\SiteConfigRepository;
use App\Traits\DateTimeTrait;
use Carbon\Carbon;

class OrderStatus
{
    const SUCCESS    = 'Success';
    const FAIL       = 'Fail';
    const PENDING    = 'Pending';
    const PROCESSING = 'Processing';
}
