<?php

namespace App\Utils;

use App\Repositories\OrderRepository;
use App\Repositories\PaymentGateway\SiteConfigRepository;
use App\Traits\DateTimeTrait;
use Carbon\Carbon;

class InfoStatus
{
    const SUCCESS    = 'success';
    const ERROR      = 'error';
    const TRANSFER   = 'transfer';
    const WARNING    = 'warning';
    const PROCESSING = 'processing';
}
