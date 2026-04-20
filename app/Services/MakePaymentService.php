<?php

namespace App\Services;

use App\Repositories\MakePaymentRepository;
use App\Traits\DateTimeTrait;

class MakePaymentService
{
    use DateTimeTrait;

    private $makePaymentRepository;

    public function __construct(MakePaymentRepository $makePaymentRepository)
    {
        $this->makePaymentRepository = $makePaymentRepository;
    }

    public function checkPaymentForToken($site_id, $payment_id, $total){
        return $this->makePaymentRepository->checkPaymentForToken($site_id, $payment_id, $total);
    }

    public function setViewedStep4($site_id, $payment_id){
        return $this->makePaymentRepository->setViewedStep4($site_id, $payment_id);
    }

    public function getUserId($site_id, $payment_id){
        return $this->makePaymentRepository->getUserId($site_id, $payment_id);
    }

    public function getUserEmail($site_id, $payment_id){
        return $this->makePaymentRepository->getUserEmail($site_id, $payment_id);
    }

    public function getUserInfor($site_id, $payment_id){
        return $this->makePaymentRepository->getUserInfor($site_id, $payment_id);
    }

    public function getUserTelapiInternationalFormat($site_id, $payment_id){
        return $this->makePaymentRepository->getUserTelapiInternationalFormat($site_id, $payment_id);
    }

    public function findPaymentById($site_info, $order_id)
    {
        return $this->makePaymentRepository->findPaymentById($site_info, $order_id);
    }

    public function updatePaymentStatus($site_info, $order_id, $status, $other_data_update = [])
    {
        return $this->makePaymentRepository->updatePaymentStatus($site_info, $order_id, $status, $other_data_update);
    }

    public function generateSessionMakePayment($site_id, $sfToken, $decodeValue)
    {
        return $this->makePaymentRepository->generateSessionMakePayment($site_id, $sfToken, $decodeValue);
    }

}
