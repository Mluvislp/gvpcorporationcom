<?php

namespace App\Http\Controllers\Web\Gateway;

use App\Http\Controllers\BaseController;
use App\Http\Requests\Web\Payment\CreatePaymentWorldPayRequest;
use App\Http\Requests\Web\Payment\Process3DsWorldPayRequest;
use App\Services\BillingInfoService;
use App\Services\MakePaymentService;
use App\Services\OrderService;
use App\Services\Payment\GatewayService;
use App\Services\Payment\PaymentGateway\WorldPayService;
use App\Services\Payment\PaymentGateway\GatewayTransactionService;
use App\Traits\CreditCardTrait;
use App\Traits\HttpTrait;
use App\Traits\JWTTokenTrait;
use App\Traits\SessionTrait;
use App\Traits\SiteTrait;
use App\Utils\GatewayKey;
use App\Utils\InfoStatus;
use App\Utils\OrderStatus;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class WorldPayController extends BaseController
{
    use JWTTokenTrait, CreditCardTrait, HttpTrait, SessionTrait, SiteTrait;

    private $gatewayKey = GatewayKey::WORLDPAY_CARD;

    private $gatewayService;
    private $orderService;
    private $makePaymentService;
    private $worldPayService;
    private $gatewayTransactionService;
    private $billingInfoService;

    public function __construct(WorldPayService $worldPayService,
                                GatewayTransactionService $gatewayTransactionService,
                                GatewayService $gatewayService,
                                OrderService $orderService,
                                MakePaymentService $makePaymentService,
                                BillingInfoService $billingInfoService
    ){
        $this->gatewayService            = $gatewayService;
        $this->orderService              = $orderService;
        $this->makePaymentService        = $makePaymentService;
        $this->worldPayService           = $worldPayService;
        $this->gatewayTransactionService = $gatewayTransactionService;
        $this->billingInfoService        = $billingInfoService;
    }

    public function createPayment3Ds(CreatePaymentWorldPayRequest $req){
        $validated   = $req->validated();
        $gvcToken    = $req->input('gvctoken');
        $decodeValue = $this->decode($gvcToken);

        $this->setCrossDomainSession($req->input('_gl'));

        $gateway = $this->gatewayService->findGatewayByKey($this->gatewayKey);

        if (!$gateway) {
            $errMessage = "Gateway not support";
            return $this->redirectResponse($decodeValue, $this->gatewayKey, InfoStatus::ERROR, OrderStatus::FAIL, $errMessage);
        }

        $data['card_first_name']   = $validated["card_first_name"];
        $data['card_last_name']    = $validated["card_last_name"];
        $data['card_name']         = $validated["card_name"];

        $data['address_line_1'] = $validated["address"];
        $data['address_line_2'] = $validated["address"];
        $data['admin_area_1']   = $validated["state"];
        $data['admin_area_2']   = $validated["city"];
        $data['postal_code']    = $validated["zipcode"];
        $data['country_code']   = $validated["country"];
        $data['country_name']   = $validated["country_name"];

        $data['type_payment']      = $decodeValue['type'];
        $data['total']             = $decodeValue['total'];
        $data['order_id']          = $decodeValue['order_id'];
        $data['order_f_id']        = $decodeValue['f_order_id'];
        $data['currency']          = config('gateway.currency.default');

        $data['ip']        = $req->ip();
        $data['site_id']   = $decodeValue['site_id'];
        $data['site_code'] = ReturnSiteCode($decodeValue['site_id']);

        $data['payment_gateway_key']  = $this->gatewayKey;
        $data['payment_gateway_id']   = $gateway->gateway_id;
        $data['payment_gateway_name'] = $gateway->gateway_name;

        // WorldPay requires session_href from frontend (checkout session)
        $data['session_href'] = $validated['session_href'] ?? '';
        
        // Pass gvcToken for returnUrl in 3DS callback
        $data['gvctoken'] = $gvcToken;

        $type = $decodeValue['type'];
        $descriptionType = "Order";
        $user_id = 0;

        switch ($type){
            case config('generate.type_payment.apply') :
                $user_id = $this->orderService->getUserId($decodeValue['site_id'], $decodeValue['order_id']);
                if($this->orderService->checkOrderIsAdmin($decodeValue['site_id'], $decodeValue['order_id'])){
                    $data['total'] = 0.01;
                }

                $orderUserEmail = $this->orderService->getUserEmail($decodeValue['site_id'], $decodeValue['order_id']);
                if($orderUserEmail && !empty($orderUserEmail)){
                    $data['order_user_email'] = $orderUserEmail;
                }

                $this->orderService->setViewedStep4($data['site_id'], $data['order_id']);
                break;
            case config('generate.type_payment.make_payment') :
                $user_id = $this->makePaymentService->getUserId($decodeValue['site_id'], $decodeValue['order_id']);
                $descriptionType = "Payment";
                $orderUserEmail = $this->makePaymentService->getUserEmail($decodeValue['site_id'], $decodeValue['order_id']);
                if($orderUserEmail && !empty($orderUserEmail)){
                    $data['order_user_email'] = $orderUserEmail;
                }

                $this->makePaymentService->setViewedStep4($data['site_id'], $data['order_id']);
                break;
        }

        if(CheckExistColumn($decodeValue['site_id'], 'visa_order', 'order_billing_id') &&
           CheckExistColumn($decodeValue['site_id'], 'visa_payment', 'payment_billing_id')) {
            if($user_id) {
                $this->billingInfoService->workingBilling(
                    $decodeValue['type'],
                    $this->genSiteInfo($decodeValue['site_id']),
                    $decodeValue['order_id'],
                    $decodeValue['site_id'],
                    $user_id,
                    $data['card_first_name'],
                    $data['card_last_name'],
                    $data['country_code'],
                    $data['admin_area_1'],
                    $data['address_line_1'],
                    $data['admin_area_2'],
                    $data['postal_code']);
            }
        }

        $create = $this->worldPayService->createPayment($data, $descriptionType);

        if(!$create['status']){
            $this->loggerWorldPayPaymentCard($decodeValue['order_id'], 'controller_createPayment3Ds_error', [
                'create' => $create
            ]);
            return $this->sendError($create['message']);
        }
        
        $transactionReferenceID = $create['payment_data']['transaction_reference'] ?? '';

        if($transactionReferenceID) {            
            $this->gatewayTransactionService->createGatewayTransaction($data, $transactionReferenceID);

            $data['supply3dsDeviceData'] = data_get($create, 'payment_data.actions.supply3dsDeviceData', []);
            $this->setTransactionDetailSession($data, $transactionReferenceID);
        }

        if($create['is_success']) {
            $transactionData = $create['transaction_data'] ?? [];
            $transactionIDNew = data_get($transactionData, 'transactionID', "");

            $create['transaction_data']['threeDSupport'] = false;
            $create['transaction_data']['isEnrolled']    = false;

            $dataInput = [
                'transaction_status' => 'Success',
                'transaction_response' => json_encode($create),
                'transaction_pay_date' => time(),
            ];

            $findCondition = [
                'transaction_site_id'  => $decodeValue['site_id'],
                'transaction_order_id' => $decodeValue['order_id'],
                'transaction_type'     => $decodeValue['type'],
            ];

            $this->gatewayTransactionService->updateGatewayTransactionReferenceID($transactionReferenceID, $transactionIDNew);
            $this->gatewayTransactionService->updateTransaction($findCondition, $dataInput);

            return $this->sendResponse([
                'requires_3ds' => false,
                'is_success' => true,
                'message' => $create['message'],
            ]);
        } else {
            $requires3ds = isset($create['payment_data']['deviceDataCollection']) || 
                          isset($create['requires_3ds_challenge']) ||
                          isset($create['payment_data']['actions']);
            
            return $this->sendResponse([
                'requires_3ds' => $requires3ds,
                'is_success' => false,
                'requires_3ds_challenge' => $create['requires_3ds_challenge'] ?? false,
                'message' => $create['message'],
                'payment_data' => $create['payment_data']
            ]);
        }
    }

    public function ddcForm(Request $req) {
        $jwt = $req->input('jwt');
        $url = $req->input('url');
        $bin = $req->input('bin');
        $transactionReference = $req->input('transactionReference');

        if (empty($jwt) || empty($url)) {
            return response('Invalid DDC parameters', 400);
        }

        return response()->view('payment.worldpay.ddc-form', [
            'jwt' => $jwt,
            'url' => $url,
            'bin' => $bin,
            'transactionReference' => $transactionReference
        ]);
    }

    public function supply3dsDeviceData(Process3DsWorldPayRequest $req) {
        $validated   = $req->validated();
        $gvcToken    = $req->input('gvctoken');
        $decodeValue = $this->decode($gvcToken);
        
        $findCondition = [
            'transaction_site_id'  => $decodeValue['site_id'],
            'transaction_order_id' => $decodeValue['order_id'],
            'transaction_type'     => $decodeValue['type'],
        ];
        $findTransaction = $this->gatewayTransactionService->findFirstTransaction($findCondition);
        
        if(!$findTransaction) {
            $this->loggerWorldPayPaymentCard($decodeValue['order_id'], 'controller_supply3dsDeviceData_error', [
                'find_transaction' => $findTransaction
            ]);
            return $this->sendError('Transaction not found');
        }

        $worldpayOrderId = $findTransaction->transaction_reference;
        $paymentDetailSession = $this->getTransactionSession($this->gatewayKey, $worldpayOrderId);

        $collectionReference = $validated['session_id'];
        $deviceDataCollectionLink = data_get($paymentDetailSession, 'supply3dsDeviceData.href', '');
        
        if (empty($deviceDataCollectionLink)) {
            return $this->sendError('Device data collection link is required');
        }
        
        $orderDataInput = [
            'order_id'          => $decodeValue['order_id'],
            'order_f_id'        => $decodeValue['f_order_id'],
            'type_payment'      => $decodeValue['type'],
            'card_name'         => $paymentDetailSession['cardName']
        ];
        
        $resultSupply3ds = $this->worldPayService->supply3dsDeviceData($deviceDataCollectionLink, $collectionReference, $orderDataInput);

        if(!$resultSupply3ds['status']) {
            $this->loggerWorldPayPaymentCard($decodeValue['order_id'], 'controller_supply3dsDeviceData_error', [
                'result_supply3ds' => $resultSupply3ds
            ]);
            return $this->sendError($resultSupply3ds['message'] ?? 'Failed to submit 3DS device data');
        }

        $resultSupply3ds['transaction_data']['threeDSupport'] = true;

        if($resultSupply3ds['is_success']) {
            $transactionData = $resultSupply3ds['transaction_data'] ?? [];
            $transactionIDNew = data_get($transactionData, 'transactionID', "");

            $resultSupply3ds['transaction_data']['isEnrolled'] = true;
            $resultSupply3ds['transaction_data']['isPassed3d'] = true;

            $dataInput = [
                'transaction_status' => 'Success',
                'transaction_response' => json_encode($resultSupply3ds),
                'transaction_pay_date' => time(),
            ];

            $this->gatewayTransactionService->updateGatewayTransactionReferenceID($worldpayOrderId, $transactionIDNew);
            $this->gatewayTransactionService->updateTransaction($findCondition, $dataInput);

            return $this->sendResponse([
                'is_success' => true,
                'message' => $resultSupply3ds['message'],
            ]);
        } elseif($resultSupply3ds['requires_3ds_challenge'] ?? false) {       
            $resultSupply3ds['transaction_data']['isEnrolled'] = true;
            $resultSupply3ds['transaction_data']['isPassed3d'] = "";

            $dataInput = [
                'transaction_response' => json_encode($resultSupply3ds),
            ];

            $this->gatewayTransactionService->updateTransaction($findCondition, $dataInput);

            return $this->sendResponse([
                'is_success' => false,
                'requires_3ds_challenge' => true,
                'message' => $resultSupply3ds['message'],
                'challenge_data' => $resultSupply3ds['challenge_data']
            ]);
        }else{
            $resultSupply3ds['transaction_data']['isEnrolled'] = true;
            $resultSupply3ds['transaction_data']['isPassed3d'] = false;

            $dataInput = [
                'transaction_response' => json_encode($resultSupply3ds),
            ];

            $this->gatewayTransactionService->updateTransaction($findCondition, $dataInput);

            return $this->sendError($resultSupply3ds['message'] ?? 'Failed to submit 3DS device data');
        }
    }

    public function challengeForm(Request $req) {
        $jwt = $req->input('jwt');
        $url = $req->input('url');
        $reference = $req->input('reference');
        $gvcToken = $req->input('gvctoken');
        $md = $req->input('MD');

        if (empty($jwt) || empty($url) || empty($reference)) {
            return response('Invalid challenge parameters', 400);
        }

        return response()->view('payment.worldpay.challenge-form', [
            'jwt' => $jwt,
            'url' => $url,
            'reference' => $reference,
            'gvcToken' => $gvcToken,
            'md' => $md
        ]);
    }

    public function hook3ds(Request $req) {
        $gvcToken = $req->input('gvctoken');
        if (!$gvcToken) {
            Log::error("worldpay_hook3ds_no_token", ['request' => $req->all()]);
            return response()->json(['status' => 'error', 'message' => 'Missing gvctoken'], 400);
        }
        $decodeValue = $this->decode($gvcToken);
        
        $findCondition = [
            'transaction_site_id'  => $decodeValue['site_id'],
            'transaction_order_id' => $decodeValue['order_id'],
            'transaction_type'     => $decodeValue['type'],
        ];
        $findTransaction = $this->gatewayTransactionService->findFirstTransaction($findCondition);

        if(!$findTransaction) {
            return $this->sendError('Transaction not found');
        }

        $worldpayOrderId = $findTransaction->transaction_reference;
        $preSessionEncode = $findTransaction->transaction_response;
        $preSession = json_decode($preSessionEncode, true);
        $complete3dsChallengeData = data_get($preSession, 'complete3ds_challenge_data', []);

        $this->loggerWorldPayPaymentCard($decodeValue['order_id'], 'controller_worldpay_hook3ds_request', [
            'request' => $req->all(),
            'complete3ds_challenge_data' => $complete3dsChallengeData
        ]);
        
        if (!empty($complete3dsChallengeData) && !empty($complete3dsChallengeData['href'])) {
            $complete3dsLink = $complete3dsChallengeData['href'];
            
            $orderData = [
                'order_id' => $decodeValue['order_id'],
                'order_f_id' => $decodeValue['f_order_id'],
                'type_payment' => $decodeValue['type'],
            ];
            
            $complete3dsResult = $this->worldPayService->complete3ds($complete3dsLink, $orderData);
            
            $this->loggerWorldPayPaymentCard($decodeValue['order_id'], 'controller_worldpay_complete3ds_response', [
                'result' => $complete3dsResult,
                'link' => $complete3dsLink
            ]);
            
            if ($complete3dsResult['is_success'] ?? false) {
                $transactionData = $complete3dsResult['transaction_data'] ?? [];
                $transactionIDNew = data_get($transactionData, 'transactionID', '');
                
                if ($transactionIDNew) {
                    $this->gatewayTransactionService->updateGatewayTransactionReferenceID($worldpayOrderId, $transactionIDNew);
                }
                
                $complete3dsResult['transaction_data']['threeDSupport'] = true;
                $complete3dsResult['transaction_data']['isEnrolled'] = true;
                $complete3dsResult['transaction_data']['isPassed3d'] = true;
    
                $dataInput = [
                    'transaction_status' => 'Success',
                    'transaction_response' => json_encode($complete3dsResult),
                    'transaction_pay_date' => time(),
                ];
                
                $this->gatewayTransactionService->updateTransaction($findCondition, $dataInput);
            } else {
                $this->loggerWorldPayPaymentCard($decodeValue['order_id'], 'controller_worldpay_complete3ds_failed', [
                    'result' => $complete3dsResult,
                    'link' => $complete3dsLink
                ]);
                $dataInput = [
                    'transaction_response' => json_encode($complete3dsResult),
                ];
                $this->gatewayTransactionService->updateTransaction($findCondition, $dataInput);
            }
        }
        
        return redirect()->route('payment.hook.worldpay-3ds.completed', ['gvctoken' => $gvcToken]);
    }

    public function complete3dsChallenge(Request $req) {
        $gvcToken = $req->input('gvctoken');
        
        return response()->view('payment.worldpay.complete-3ds', [
            'gvcToken' => $gvcToken
        ]);
    }

    public function capturePayment3Ds(Request $req) {
        $gvcToken    = $req->input('gvctoken');
        $decodeValue = $this->decode($gvcToken);

        $findCondition = [
            'transaction_site_id'  => $decodeValue['site_id'],
            'transaction_order_id' => $decodeValue['order_id'],
            'transaction_type'     => $decodeValue['type'],
        ];
        $findTransaction = $this->gatewayTransactionService->findFirstTransaction($findCondition);

        if(!$findTransaction) {
            $this->loggerWorldPayPaymentCard($decodeValue['order_id'], 'controller_capturePayment3Ds_error', [
                'find_transaction' => $findTransaction
            ]);
            return $this->redirectError($decodeValue);
        }

        $preSessionEncode = $findTransaction->transaction_response;

        $preSession       = json_decode($preSessionEncode, true);
        $paymentDetail    = data_get($preSession, 'transaction_data', []);
        $oldWorldpayOrderId = data_get($preSession, 'payment_data.transactionReference', '');
        $paymentDetailSession = $this->getTransactionSession($this->gatewayKey, $oldWorldpayOrderId);

        if (!isset($paymentDetail['cardName']) || empty($paymentDetail['cardName'])) {
            $paymentDetail['cardName'] = $paymentDetailSession['cardName'] ?? '';
        }
        
        if($findTransaction->transaction_status === 'Success') {
            $paymentStatus = OrderStatus::SUCCESS;
            $statusInfo = InfoStatus::SUCCESS;
            $messageError = '';
            $dataInput = [
                'transaction_status' => 'Success',
                'transaction_pay_date' => time(),
            ];
        } else {
            $paymentStatus = OrderStatus::FAIL;

            $statusInfo = InfoStatus::ERROR;
            $messageError = data_get($preSession, 'message', 'Payment failed');

            $dataInput = [
                'transaction_fail_reason' => ($findTransaction->transaction_fail_reason ?? '') . ($messageError ?? ''),
                'transaction_fail_count'  => ($findTransaction->transaction_fail_count ?? 0) + 1,
            ];

            $findTransaction = $this->gatewayTransactionService->findFirstTransaction($findCondition);

            if ($findTransaction && $findTransaction->transaction_status !== "Success") {
                $dataInput['transaction_status'] = 'Fail';
            }
        }

        $this->gatewayTransactionService->updateTransaction($findCondition, $dataInput);
        //$this->removeTransactionSession($this->gatewayKey, $worldpayOrderId);

        return $this->redirectResponse($decodeValue, $this->gatewayKey, $statusInfo, $paymentStatus, $messageError, $paymentDetail);
    }
}

