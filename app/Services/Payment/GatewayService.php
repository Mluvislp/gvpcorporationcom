<?php

namespace App\Services\Payment;

use App\Repositories\PaymentGateway\GatewayRepository;

class GatewayService
{
    private $gatewayRepository;

    public function __construct(GatewayRepository $gatewayRepository)
    {
        $this->gatewayRepository = $gatewayRepository;
    }

    public function findGatewayByKey($key){
        return $this->gatewayRepository->findGatewayByKey($key);
    }
}
