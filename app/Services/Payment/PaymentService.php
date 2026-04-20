<?php

namespace App\Services\Payment;

use App\Repositories\PaymentGateway\GatewayRepository;

class PaymentService
{
    private $gatewayRepository;

    public function __construct(GatewayRepository $gatewayRepository)
    {
        $this->gatewayRepository = $gatewayRepository;
    }

    public function getPaymentGateWayActive($conditions = []){

        return $this->gatewayRepository->getGateWayActive($conditions);
    }

    public function getPaymentGateWayActiveV2($conditions = [], array $customSort = []){
        return $this->gatewayRepository->getGateWayActiveV2($conditions, $customSort);
    }
}
