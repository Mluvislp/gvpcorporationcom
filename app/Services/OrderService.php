<?php

namespace App\Services;

use App\Repositories\OrderRepository;
use App\Repositories\PaymentGateway\SiteConfigRepository;
use App\Traits\DateTimeTrait;
use Carbon\Carbon;

class OrderService
{
    use DateTimeTrait;

    private $orderRepository;

    public function __construct(OrderRepository $orderRepository)
    {
        $this->orderRepository = $orderRepository;
    }

    public function checkOrderForToken($site_id, $order_id, $total){
        return $this->orderRepository->checkOrderForToken($site_id, $order_id, $total);
    }

    public function checkOrderIsAdmin($site_id, $order_id){
        return $this->orderRepository->checkOrderIsAdmin($site_id, $order_id);
    }

    public function getOrderUserEmail($site_id, $order_id){
        return $this->orderRepository->getOrderUserEmail($site_id, $order_id);
    }

    public function getOrderUserInfor($site_id, $order_id){
        return $this->orderRepository->getOrderUserInfor($site_id, $order_id);
    }

    public function setViewedStep4($site_id, $order_id){
        return $this->orderRepository->setViewedStep4($site_id, $order_id);
    }

    public function getUserId($site_id, $order_id){
        return $this->orderRepository->getUserId($site_id, $order_id);
    }

    public function getUserEmail($site_id, $order_id){
        return $this->orderRepository->getUserEmail($site_id, $order_id);
    }

    public function getUserTelapiInternationalFormat($site_id, $order_id){
        return $this->orderRepository->getUserTelapiInternationalFormat($site_id, $order_id);
    }

    public function findOrderById($site_info, $order_id)
    {
        return $this->orderRepository->findOrderById($site_info, $order_id);
    }

    public function updateOrderStatus($site_info, $order_id, $status, $other_data_update = [])
    {
        return $this->orderRepository->updateOrderStatus($site_info, $order_id, $status, $other_data_update);
    }

    public function createReceipt($site_info, $data)
    {
        return $this->orderRepository->createReceipt($site_info, $data);
    }


    public function checkExistReceipt($site_info, $order_id)
    {
        return $this->orderRepository->checkExistReceipt($site_info, $order_id);
    }

    public function generateSessionApply($site_id, $order_id)
    {
        return $this->orderRepository->generateSessionApply($site_id, $order_id);
    }

    public function generateSessionApplyNewSite($decodeValue)
    {
        return $this->orderRepository->generateSessionApplyNewSite($decodeValue);
    }
}
