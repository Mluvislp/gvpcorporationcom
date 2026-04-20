<?php

namespace App\Http\Controllers\Web\Gateway;

use App\Http\Controllers\BaseController;
use Illuminate\Http\Request;
use App\Traits\JWTTokenTrait;
use App\Traits\HttpTrait;
use App\Traits\SessionTrait;
use App\Traits\SiteTrait;
use App\Utils\GatewayKey;
use App\Http\Requests\Web\Payment\CreatePaymentTazapayRequest;
use App\Services\Payment\GatewayService;
use App\Utils\InfoStatus;
use App\Utils\OrderStatus;
use App\Services\OrderService;
use App\Services\MakePaymentService;
use App\Services\BillingInfoService;
use App\Services\Payment\PaymentGateway\TazapayService;
use App\Services\Payment\PaymentGateway\GatewayTransactionService;

class TazapayCardController extends BaseController
{
    use JWTTokenTrait, HttpTrait, SessionTrait, SiteTrait;

    private $gatewayKey = GatewayKey::TAZAPAY_CARD;

    private $tazapayService;
    private $gatewayService;
    private $orderService;
    private $makePaymentService;
    private $gatewayTransactionService;
    private $billingInfoService;

    public function __construct(TazapayService $tazapayService, GatewayService $gatewayService, OrderService $orderService, MakePaymentService $makePaymentService, GatewayTransactionService $gatewayTransactionService, BillingInfoService $billingInfoService)
    {
        $this->tazapayService = $tazapayService;
        $this->gatewayService = $gatewayService;
        $this->orderService = $orderService;
        $this->makePaymentService = $makePaymentService;
        $this->gatewayTransactionService = $gatewayTransactionService;
        $this->billingInfoService = $billingInfoService;
    }

    public function createPayinSession(CreatePaymentTazapayRequest $req)
    {
        $gvcToken    = $req->input('gvctoken');
        $decodeValue = $this->decode($gvcToken);

        $this->setCrossDomainSession($req->input('_gl'));

        $gateway = $this->gatewayService->findGatewayByKey($this->gatewayKey);

        if (!$gateway) {
            $errMessage = "Gateway not support";
            return $this->sendError($errMessage);
        }

        $data['type_payment']  = $decodeValue['type'];
        $data['total']      = $decodeValue['total'];
        $data['order_id']   = $decodeValue['order_id'];
        $data['site_id']    = $decodeValue['site_id'];
        $data['site_code']  = ReturnSiteCode($decodeValue['site_id']);
        $data['order_f_id'] = $decodeValue['f_order_id'];
        $data['ip']         = $req->ip();
        $data['gvcToken']   = $gvcToken;
        $data['transaction_description']   = '';

        $data['payment_gateway_key']  = $this->gatewayKey;
        $data['payment_gateway_id']   = $gateway->gateway_id;
        $data['payment_gateway_name'] = $gateway->gateway_name;
        
        $type = $decodeValue['type'];
        $descriptionType = "Order";
        $user_infor = false;
        switch ($type){
            case config('generate.type_payment.apply') :
                if($this->orderService->checkOrderIsAdmin($decodeValue['site_id'], $decodeValue['order_id'])) $data['total'] = 1;
                
                $this->orderService->setViewedStep4($data['site_id'], $data['order_id']);
                $user_infor = $this->orderService->getOrderUserInfor($data['site_id'], $data['order_id']);

                $numApplicants = data_get($decodeValue, 'data.group_applicant.number', 1);
                $applicantLabel = $numApplicants > 1 ? 'applicants' : 'applicant';
                $data['transaction_description'] = ucfirst(ReturnSiteName($data['site_id'])) . " Visa - pack {$numApplicants} {$applicantLabel} - {$decodeValue['total']}$ - {$descriptionType} #".$decodeValue['f_order_id'];
                break;
            case config('generate.type_payment.make_payment') :
                $descriptionType = "Payment";
                $this->makePaymentService->setViewedStep4($data['site_id'], $data['order_id']);
                $user_infor = $this->makePaymentService->getUserInfor($data['site_id'], $data['order_id']);

                $payFor = data_get($decodeValue, 'data.payFor', 'Payment');
                if (is_string($payFor)) {
                    $payFor = ltrim($payFor);
                    if (substr($payFor, 0, 1) === '+') {
                        $payFor = ltrim(substr($payFor, 1));
                    }
                    $payFor = str_replace('+', ',', $payFor);
                    $payFor = str_replace('&', 'and', $payFor);
                }
                $data['transaction_description'] = ucfirst(ReturnSiteName($data['site_id'])) . " - {$payFor} - {$decodeValue['total']}$ - {$descriptionType} #".$decodeValue['f_order_id'];
                break;
        }
        $data['description_type'] = $descriptionType;
        $data['user_infor'] = [
            'name' => $user_infor->user_name,
            'email' => $user_infor->user_email,
            'country' => $user_infor->user_country_id,
        ];

        $create = $this->tazapayService->createPayin($data);

        if(!$create['status'])  return $this->sendError($create['message']);

        $this->gatewayTransactionService->createGatewayTransaction($data, $create['payin']['id']);
        $this->setTransactionDetailSession($data, $create['payin']['id']);

        return $this->sendResponse([
            'payin_token' => $create['data'],
            'user_infor' => $data['user_infor'],
        ]);
    }

    public function tazapayCardRetrieve(Request $req)
    {
        $gvcToken = $req->input('gvctoken');
        $decodeValue = $this->decode($gvcToken);

        $findCondition = [
            'transaction_site_id'  => $decodeValue['site_id'],
            'transaction_order_id' => $decodeValue['order_id'],
            'transaction_type'     => $decodeValue['type'],
        ];
        $findTransaction = $this->gatewayTransactionService->findFirstTransaction($findCondition);

        if(!$findTransaction) {
            return $this->redirectError($decodeValue);
        }

        $payinId = $findTransaction->transaction_reference;

        $payin = $this->tazapayService->fetchPayin($payinId, $decodeValue['site_id']);

        if(existAndNotEmpty($payin, 'billing_data')) {
           
            if(CheckExistColumn($decodeValue['site_id'], 'visa_order', 'order_billing_id') &&
                CheckExistColumn($decodeValue['site_id'], 'visa_payment', 'payment_billing_id')) {
                $user_id = 0;
                $type = $decodeValue['type'];

                switch ($type){
                    case config('generate.type_payment.apply') :
                        $user_id = $this->orderService->getUserId($decodeValue['site_id'], $decodeValue['order_id']);
                        break;
                    case config('generate.type_payment.make_payment') :
                        $user_id = $this->makePaymentService->getUserId($decodeValue['site_id'], $decodeValue['order_id']);
                        break;
                }

                $cut = (int) $req->input('cut', 0);
                $sourceFullName = data_get($payin, 'billing_data.name');
                if ($sourceFullName === null || $sourceFullName === '') {
                    $sourceFullName = data_get($payin, 'customer_details.name', '');
                }

                $customerFirstName = '';
                $customerName = '';
                if ($cut > 0 && $sourceFullName !== '') {
                    $customerFirstName = mb_substr($sourceFullName, 0, $cut);
                    $customerName      = trim(mb_substr($sourceFullName, $cut));
                } else if ($sourceFullName !== '') {
                    $parts = preg_split('/\s+/', trim($sourceFullName));
                    if (count($parts) === 1) {
                        $customerFirstName = $parts[0];
                    } else {
                        $customerFirstName = array_shift($parts);
                        $customerName = implode(' ', $parts);
                    }
                }

                if($user_id) {
                    $this->billingInfoService->workingBilling(
                        $decodeValue['type'],
                        $this->genSiteInfo($decodeValue['site_id']),
                        $decodeValue['order_id'],
                        $decodeValue['site_id'],
                        $user_id,
                        $customerFirstName,
                        $customerName,
                        data_get($payin, 'billing_data.address.country', ''),
                        data_get($payin, 'billing_data.address.state', ''),
                        data_get($payin, 'billing_data.address.line1', ''),
                        data_get($payin, 'billing_data.address.city', ''),
                        data_get($payin, 'billing_data.address.postal_code', ''),
                    );
                }
            }
        }
    
        $paymentDetail['transactionID']    = existAndNotEmpty($payin, 'transactionDate') ? $payin['transactionID'] : "";
        $paymentDetail['transactionDate']  = existAndNotEmpty($payin, 'transactionDate') ? $payin['transactionDate'] : "";
        $paymentDetail['cardFirstNumber']  = existAndNotEmpty($payin, 'cardFirstNumber') ? $payin['cardFirstNumber'] : "";
        $paymentDetail['cardMiddleNumber'] = existAndNotEmpty($payin, 'cardMiddleNumber') ? $payin['cardMiddleNumber'] : "";
        $paymentDetail['cardLastNumber']   = existAndNotEmpty($payin, 'cardLastNumber') ? $payin['cardLastNumber'] : "";
        $paymentDetail['isEnrolled']       = existAndNotEmpty($payin, 'isEnrolled') ? $payin['isEnrolled'] : "";
        $paymentDetail['isPassed3d']       = existAndNotEmpty($payin, 'isPassed3d') ? $payin['isPassed3d'] : "";
        $paymentDetail['cardType']         = existAndNotEmpty($payin, 'cardType') ? $payin['cardType'] : "";
        $paymentDetail['cardName']         = existAndNotEmpty($payin, 'cardName') ? $payin['cardName'] : "";

        if($payin['status']) {
            $paymentStatus = OrderStatus::SUCCESS;

            $statusInfo = InfoStatus::SUCCESS;
            $messageError = '';

            $dataInput = [
                'transaction_status' => 'Success',
                'transaction_response' => json_encode($payin),
                'transaction_pay_date' => time(),
            ];
        } else {
            $paymentStatus = OrderStatus::FAIL;

            $statusInfo = InfoStatus::ERROR;
            $messageError = $payin['message'];

            $dataInput = [
                'transaction_fail_reason' => $findTransaction->transaction_fail_reason.$payin['message'],
                'transaction_fail_count'  => $findTransaction->transaction_fail_count + 1,
            ];

            $findTransaction = $this->gatewayTransactionService->findFirstTransaction($findCondition);

            if ($findTransaction->transaction_status !== "Success") {
                $dataInput['transaction_status'] = 'Fail';
            }
        }

        $this->gatewayTransactionService->updateTransaction($findCondition, $dataInput);
        $this->removeTransactionSession($this->gatewayKey, $payinId);

        return $this->redirectResponse($decodeValue, $this->gatewayKey, $statusInfo, $paymentStatus, $messageError, $paymentDetail);

    }
}
