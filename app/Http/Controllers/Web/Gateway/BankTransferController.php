<?php

namespace App\Http\Controllers\Web\Gateway;

use App\Http\Controllers\Controller;
use App\Http\Requests\Web\Payment\CreatePaymentBankTransfer;
use App\Services\MakePaymentService;
use App\Services\OrderService;
use App\Services\Payment\GatewayService;
use App\Services\SiteConfigService;
use App\Traits\HttpTrait;
use App\Traits\JWTTokenTrait;
use App\Traits\SessionTrait;
use App\Utils\GatewayKey;
use App\Utils\InfoStatus;
use App\Utils\OrderStatus;

class BankTransferController extends Controller
{
    use JWTTokenTrait, HttpTrait, SessionTrait;

    private $gatewayKey = GatewayKey::BANK_TRANSFER;

    private $gatewayService;
    private $orderService;
    private $makePaymentService;
    private $siteConfigService;

    public function __construct(GatewayService $gatewayService,
                                OrderService $orderService,
                                SiteConfigService $siteConfigService,
                                MakePaymentService $makePaymentService
    ){
        $this->gatewayService            = $gatewayService;
        $this->orderService              = $orderService;
        $this->siteConfigService         = $siteConfigService;
        $this->makePaymentService        = $makePaymentService;
    }

    public function banktransfer(CreatePaymentBankTransfer $req){
        /*$validated   = $req->validated();*/
        $gvcToken    = $req->input('gvctoken');
        $decodeValue = $this->decode($gvcToken);
        $gateway = $this->gatewayService->findGatewayByKey($this->gatewayKey);

        $this->setCrossDomainSession($req->input('_gl'));

        if (!$gateway) {
            $errMessage = "Gateway not support";
            return $this->redirectResponse($decodeValue, $this->gatewayKey, InfoStatus::ERROR, OrderStatus::PENDING, $errMessage);
        }

        $data['site_id']       = $decodeValue['site_id'];
        $data['order_id']     = $decodeValue['order_id'];

        $type = $decodeValue['type'];
        switch ($type){
            case config('generate.type_payment.apply') :
                $this->orderService->setViewedStep4($data['site_id'], $data['order_id']);
                break;
            case config('generate.type_payment.make_payment') :
                $data['type_description'] = "Payment";
                $this->makePaymentService->setViewedStep4($data['site_id'], $data['order_id']);
                break;
        }
        return $this->redirectResponse($decodeValue, $this->gatewayKey, InfoStatus::TRANSFER, OrderStatus::PENDING, 'Because you have chose '.$gateway->gateway_title.'.');
    }
}
