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
use App\Traits\LoggerTrait;

class TazapayController extends BaseController
{
    use JWTTokenTrait, HttpTrait, SessionTrait, SiteTrait, LoggerTrait;

    private $gatewayKey = GatewayKey::TAZAPAY;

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

    public function createCheckoutSession(CreatePaymentTazapayRequest $req)
    {
        $gvcToken    = $req->input('gvctoken');
        $decodeValue = $this->decode($gvcToken);

        $this->setCrossDomainSession($req->input('_gl'));

        $gateway = $this->gatewayService->findGatewayByKey($this->gatewayKey);

        if (!$gateway) {
            $errMessage = "Gateway not support";
            return $this->redirectResponse($decodeValue, $this->gatewayKey, InfoStatus::ERROR, OrderStatus::FAIL, $errMessage);
        }

        $data['type_payment']      = $decodeValue['type'];
        $data['total']             = $decodeValue['total'];
        $data['total_airwallex_f'] = round($data['total'] * config('currency.usd.rate') * 100, 0);
        $data['order_id']          = $decodeValue['order_id'];
        $data['order_f_id']        = $decodeValue['f_order_id'];
        $data['currency']          = config('gateway.currency.default');
        $data['gvcToken']          = $gvcToken;

        $data['ip']        = $req->ip();
        $data['site_id']   = $decodeValue['site_id'];
        $data['site_code'] = ReturnSiteCode($decodeValue['site_id']);

        $data['payment_gateway_key']  = $this->gatewayKey;
        $data['payment_gateway_id']   = $gateway->gateway_id;
        $data['payment_gateway_name'] = $gateway->gateway_name;

        if(isset($_SERVER['REMOTE_ADDR'])){
            $data['ip_cf'] = $_SERVER["REMOTE_ADDR"];
        }

        $dataCountryCodeCF = '';
        if(isset($_SERVER['HTTP_CF_IPCOUNTRY'])){
            $dataCountryCodeCF = $_SERVER["HTTP_CF_IPCOUNTRY"];
        }

        $this->loggerTazapayCheckout(['type' => 'createCheckoutSession', 'dataCountryCodeCF' => $dataCountryCodeCF]);

        $type = $decodeValue['type'];
        $descriptionType = "Order";

        switch ($type){
            case config('generate.type_payment.apply') :
                if($this->orderService->checkOrderIsAdmin($decodeValue['site_id'], $decodeValue['order_id'])) $data['total'] = 0.01;
                
                $this->orderService->setViewedStep4($data['site_id'], $data['order_id']);

                $orderUserInfo = $this->orderService->getOrderUserInfor($decodeValue['site_id'], $decodeValue['order_id']);
                if($orderUserInfo){
                    $data['order_user_email'] = $orderUserInfo->user_email;
                    $data['order_user_name'] = $orderUserInfo->user_name;
                    $data['order_user_country'] = !empty($dataCountryCodeCF) ? $dataCountryCodeCF : $orderUserInfo->user_country_id;
                }

                break;
            case config('generate.type_payment.make_payment') :
                $descriptionType = "Payment";
                $this->makePaymentService->setViewedStep4($data['site_id'], $data['order_id']);

                $orderUserInfo = $this->makePaymentService->getUserInfor($decodeValue['site_id'], $decodeValue['order_id']);
                if($orderUserInfo){
                    $data['order_user_email'] = $orderUserInfo->user_email;
                    $data['order_user_name'] = $orderUserInfo->user_name;
                    $data['order_user_country'] = !empty($dataCountryCodeCF) ? $dataCountryCodeCF : $orderUserInfo->user_country_id;
                }
                
                break;
        }

        $data['description_type'] = $descriptionType;

        $createCheckoutSession = $this->tazapayService->createSession($data);

        if(!$createCheckoutSession['status'])  return $this->sendError($createCheckoutSession['message']);

        $this->gatewayTransactionService->createGatewayTransaction($data, $createCheckoutSession['session']['id']);
        $this->setTransactionDetailSession($data, $createCheckoutSession['session']['id']);

        return $this->sendResponse($createCheckoutSession['data']);
    }

    public function tazapayRetrieve(Request $req)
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

        $checkoutId = $findTransaction->transaction_reference;

        $checkoutFetchData = $this->tazapayService->fetchCheckout($checkoutId, $decodeValue['site_id']);

        if(existAndNotEmpty($checkoutFetchData, 'billing_data')) {
           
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
                $sourceFullName = data_get($checkoutFetchData, 'billing_data.name');
                if ($sourceFullName === null || $sourceFullName === '') {
                    $sourceFullName = data_get($checkoutFetchData, 'customer_details.name', '');
                }

                $customerFirstName = '';
                $customerName = '';
                $parts = preg_split('/\s+/', trim($sourceFullName));
                if (count($parts) === 1) {
                    $customerFirstName = $parts[0];
                } else {
                    $customerFirstName = array_shift($parts);
                    $customerName = implode(' ', $parts);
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
                        data_get($checkoutFetchData, 'billing_data.address.country', ''),
                        data_get($checkoutFetchData, 'billing_data.address.state', ''),
                        data_get($checkoutFetchData, 'billing_data.address.line1', ''),
                        data_get($checkoutFetchData, 'billing_data.address.city', ''),
                        data_get($checkoutFetchData, 'billing_data.address.postal_code', ''),
                    );
                }
            }
        }
    
        $paymentDetail['transactionID']    = existAndNotEmpty($checkoutFetchData, 'transactionDate') ? $checkoutFetchData['transactionID'] : "";
        $paymentDetail['transactionDate']  = existAndNotEmpty($checkoutFetchData, 'transactionDate') ? $checkoutFetchData['transactionDate'] : "";
        $paymentDetail['cardFirstNumber']  = existAndNotEmpty($checkoutFetchData, 'cardFirstNumber') ? $checkoutFetchData['cardFirstNumber'] : "";
        $paymentDetail['cardMiddleNumber'] = existAndNotEmpty($checkoutFetchData, 'cardMiddleNumber') ? $checkoutFetchData['cardMiddleNumber'] : "";
        $paymentDetail['cardLastNumber']   = existAndNotEmpty($checkoutFetchData, 'cardLastNumber') ? $checkoutFetchData['cardLastNumber'] : "";
        $paymentDetail['isEnrolled']       = existAndNotEmpty($checkoutFetchData, 'isEnrolled') ? $checkoutFetchData['isEnrolled'] : "";
        $paymentDetail['isPassed3d']       = existAndNotEmpty($checkoutFetchData, 'isPassed3d') ? $checkoutFetchData['isPassed3d'] : "";
        $paymentDetail['cardType']         = existAndNotEmpty($checkoutFetchData, 'cardType') ? $checkoutFetchData['cardType'] : "";
        $paymentDetail['cardName']         = existAndNotEmpty($checkoutFetchData, 'cardName') ? $checkoutFetchData['cardName'] : "";

        if($checkoutFetchData['status']) {
            $paymentStatus = OrderStatus::SUCCESS;

            $statusInfo = InfoStatus::SUCCESS;
            $messageError = '';

            $dataInput = [
                'transaction_status' => 'Success',
                'transaction_response' => json_encode($checkoutFetchData),
                'transaction_pay_date' => time(),
            ];
        } else {
            $paymentStatus = OrderStatus::FAIL;

            $statusInfo = InfoStatus::ERROR;
            $messageError = $checkoutFetchData['message'];

            $dataInput = [
                'transaction_fail_reason' => $findTransaction->transaction_fail_reason.$checkoutFetchData['message'],
                'transaction_fail_count'  => $findTransaction->transaction_fail_count + 1,
            ];

            $findTransaction = $this->gatewayTransactionService->findFirstTransaction($findCondition);

            if ($findTransaction->transaction_status !== "Success") {
                $dataInput['transaction_status'] = 'Fail';
            }
        }

        $this->gatewayTransactionService->updateTransaction($findCondition, $dataInput);
        $this->removeTransactionSession($this->gatewayKey, $checkoutId);

        return $this->redirectResponse($decodeValue, $this->gatewayKey, $statusInfo, $paymentStatus, $messageError, $paymentDetail);

    }
}
