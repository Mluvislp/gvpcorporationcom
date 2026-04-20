<?php

namespace App\Jobs;

use App\Libraries\My;
use App\Models\VisaOrder;
use App\Models\VisaPayment;
use App\Models\VisaPaymentExtends;
use App\Repositories\UserRepository;
use App\Services\ConfigService;
use App\Services\EmailOrderService;
use App\Services\MakepaymentService;
use App\Services\OrderService;
use App\Services\SiteService;
use App\Services\TemplateEmailService;
use App\Services\UserService;
use App\Services\WebhookLogService;
use App\Traits\SendmailTrait;
use App\Traits\SiteTrait;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

class UpdateStatusHookJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;
    use SiteTrait,SendmailTrait;


    protected $hookData;
    public    $siteService;
    public    $orderService;
    public    $configService;
    public    $paymentService;
    public    $emailOrderService;
    public    $webhookLogService;
    public    $templateEmailService;
    public    $userService;

    /**
     * Create a new job instance.
     *
     * @param array $hookData
     * @param SiteService $siteService
     * @param ConfigService $configService
     * @param OrderService $orderService
     * @param MakepaymentService $paymentService
     * @param WebhookLogService $webhookLogService
     * @param TemplateEmailService $templateEmailService
     * @param UserService $userService
     * @param EmailOrderService $emailOrderService
     */
    public function __construct(
        array $hookData,
        $siteService,
        $configService,
        $orderService,
        $paymentService,
        $webhookLogService,
        $templateEmailService,
        $userService,
        $emailOrderService
    ) {
        $this->hookData             = $hookData;
        $this->siteService          = $siteService;
        $this->userService          = $userService;
        $this->orderService         = $orderService;
        $this->configService        = $configService;
        $this->paymentService       = $paymentService;
        $this->emailOrderService    = $emailOrderService;
        $this->webhookLogService    = $webhookLogService;
        $this->templateEmailService = $templateEmailService;
    }

    /**
     * Execute the job.
     *
     * @return void
     */
    public function handle()
    {
        $hookData             = $this->hookData;
        $sourceId             = $hookData['sourceId'];
        $object               = $hookData['data']['object'];
        $metaData             = $hookData['data']['object']['metadata'];
        $latestPaymentAttempt = $hookData['data']['object']['latest_payment_attempt'];
        $authenticationData   = $latestPaymentAttempt['authentication_data'];
        $paymentMethod        = $latestPaymentAttempt['payment_method'];
        $cardInfo             = $paymentMethod['card'];
        $referSiteID          = existAndNotEmpty($metaData, 'site_id') ? $metaData['site_id'] : '';
        $referType            = existAndNotEmpty($metaData, 'type') ? $metaData['type'] : '';
        $referID              = existAndNotEmpty($metaData, 'id') ? $metaData['id'] : '';

        if (empty($referSiteID)) {
            Log::error('Refer site id');
            return;
        }

        $logData = [
            'log_key'               => $hookData['id'],
            'log_reference_site_id' => $referSiteID,
            'log_event'             => $hookData['name'],
            'log_data'              => json_encode($hookData),
            'log_insert_time'       => time(),
        ];

        $logCreatedId = $this->webhookLogService->createLog($logData);

        $getSiteInfo = $this->genSiteInfo($referSiteID);

        $updateStatus = false;
        $message = '';

        try {
            switch ($referType) {
                case 'apply':
                    $findOrder = $this->orderService->findOrderById($getSiteInfo, $referID);

                    if (!$findOrder) {
                        $message = 'Can not find order : ' . $referID . ' of site id : ' . $getSiteInfo['id'];
                        break;
                    }

                    if ($findOrder->order_status == VisaOrder::STATUS_SUCCESS) {
                        $message = 'Order status : ' . $findOrder->order_status;
                        break;
                    }

                    if($this->orderService->checkExistReceipt($getSiteInfo, $referID)){
                        $message = 'Order receipt exist';
                        break;
                    }

                    $otherDataUpdate = [
                        'order_payment_method' => VisaOrder::METHOD_AIRWALLEX,
                        'order_cardtype'       => ucfirst($cardInfo['brand']),
                        'order_isenrolled3d'   => existAndNotEmpty($authenticationData['ds_data'], 'enrolled') ? $authenticationData['ds_data']['enrolled'] : "N",
                        'order_ispassed3d'     => "Y",
                        'order_fail_reason'    => "",
                    ];

                    $updateStatus = $this->orderService->updateOrderStatus($getSiteInfo, $referID, VisaOrder::STATUS_SUCCESS, $otherDataUpdate);

                    $this->orderService->createReceipt($getSiteInfo, [
                        'receipt_order_id'        => $referID,
                        'receipt_pay_date'        => time(),
                        'receipt_pay_method'      => VisaOrder::METHOD_AIRWALLEX,
                        'receipt_total'           => $object['amount'],
                        'receipt_transation_id'   => $sourceId,
                        'receipt_transation_date' => $object['updated_at'],
                        'receipt_transaction_fee' => getTransactionFee($object['amount']),
                        'receipt_subsidiary'      => "Global Immigration Services Limited - HK",
                        'receipt_creditcard'      => 'xxxx - xxxx - xxxx - ' . $cardInfo['last4'],
                        'receipt_creditname'      => $cardInfo['name'],
                        'receipt_currency'        => $object['currency'],
                    ]);

                    $user = (new UserRepository())->findUserById($findOrder->order_user_id);

                    $mailOrderData = [
                        'order_total'      => formatUSD($findOrder->order_total),
                        'order_pay_date'   => $object['updated_at'],
                        'order_f_id'       => formatOrderID($findOrder->order_register_date, $findOrder->order_id, ReturnSiteNumber($getSiteInfo['id'])),
                        'order_user_f_id'  => $user ? formatUserID($user->user_insert_time, $findOrder->order_user_id, ReturnSiteNumber($getSiteInfo['id'])) : '',
                        'order_user_email' => $user ? $user->user_email : '',
                        'order_type'       => "Order",
                    ];

                    $sendEmail = $this->sendEmailReminder($getSiteInfo, $mailOrderData);


                    break;
                case 'payment':
                    $findPayment = $this->paymentService->findPaymentById($getSiteInfo, $referID);

                    if (!$findPayment) {
                        $message = 'Can not find payment : ' . $referID . ' of site id : ' . $getSiteInfo['id'];
                        break;
                    }

                    if ($findPayment->payment_status == VisaPayment::STATUS_SUCCESS) {
                        $message = 'Payment status : ' . $findPayment->payment_status;
                        break;
                    }

                    $user = (new UserRepository())->findUserById($findPayment->payment_user_id);

                    $mailPaymentData = [
                        'order_total'      => formatUSD($findPayment->payment_amount),
                        'order_pay_date'   => $object['updated_at'],
                        'order_f_id'       => formatPaymentID($findPayment->payment_insertdate, $findPayment->payment_id, ReturnSiteNumber($getSiteInfo['id'])),
                        'order_user_f_id'  => $user ? formatUserID($user->user_insert_time, $findPayment->payment_user_id, ReturnSiteNumber($getSiteInfo['id'])) : '',
                        'order_user_email' => $user ? $user->user_email : '',
                        'order_type'       => "Make payment",
                    ];

                    if (CheckExistTable($getSiteInfo['id'], 'visa_payment_extends')) {
                        if (existAndNotEmptyObj($findPayment, 'paymentExtends')) {
                            if ($findPayment->paymentExtends->payment_source == VisaPaymentExtends::SOURCE_INSURANCE) {
                                $mailPaymentData['order_f_id'] = (new My())->formatInsuranceID($findPayment->payment_insertdate, $findPayment->payment_id, $getSiteInfo['id'], 0);
                            }
                        }
                    }

                    $sendEmail = $this->sendEmailReminder($getSiteInfo, $mailPaymentData);

                    $otherDataUpdate = [
                        'payment_method'          => VisaOrder::METHOD_AIRWALLEX,
                        'payment_cardtype'        => ucfirst($cardInfo['brand']),
                        'payment_isenrolled3d'    => existAndNotEmpty($authenticationData['ds_data'], 'enrolled') ? $authenticationData['ds_data']['enrolled'] : "N",
                        'payment_ispassed3d'      => "Y",
                        'payment_date'            => time(),
                        'payment_transation_id'   => $sourceId,
                        'payment_transation_date' => $object['updated_at'],
                        'payment_creditcard'      => 'xxxx - xxxx - xxxx - ' . $cardInfo['last4'],
                        'payment_creditname'      => $cardInfo['name'],
                        'payment_currency'        => $object['currency'],
                        'payment_fail_reason'     => '',
                    ];

                    $updateStatus = $this->paymentService->updatePaymentStatus($getSiteInfo, $referID, VisaOrder::STATUS_SUCCESS, $otherDataUpdate);
                    break;
                default:
                    $message = 'Refer type';
                    break;
            }

            if ($logCreatedId) {
                $triggered = "Fail";

                if ($updateStatus) $triggered = "Success";

                $logUpdate = [
                    'log_reference_type' => $referType,
                    'log_reference_id'   => $referID,
                    'log_triggered'      => $triggered,
                    'log_email_sent'     => isset($sendEmail) ? json_encode($sendEmail) : '',
                    'log_exception'      => $message,
                ];

                $this->webhookLogService->findAndUpdateLog($logCreatedId, $logUpdate);
            }else{
                Log::error("WebHook failed : ".$message);
            }

        } catch (\Exception $ex) {
            $errorMessage = $ex->getMessage();
            $file = $ex->getFile();
            $line = $ex->getLine();
            if ($logCreatedId) {
                $logUpdate = [
                    'log_triggered' => "Fail",
                    'log_exception' => $errorMessage . "|| file : $file" . "|| line : $line",
                ];

                $this->webhookLogService->findAndUpdateLog($logCreatedId, $logUpdate);
            } else {
                Log::error("WebHook failed : " .$errorMessage . "|| file : $file" . "|| line : $line");
            }
        }
    }

    private function sendEmailReminder($site_info, $order_data)
    {
        $mailPartial = $this->templateEmailService->getEmailPartials($site_info['id']);
        $mailBody    = $this->templateEmailService->findFirstEmailNewTemplateEmailByType('REMINDER_TO_CHECK_TRANSACTION_AIRWALLEX');

        if (!$mailBody || !$mailPartial['status']) {
            return [
                'status'  => false,
                'message' => 'template not found'
            ];
        }

        $mailSubject = str_replace(["|||ORDER_F_ID|||", "|||TYPE|||"], [$order_data['order_f_id'], $order_data['order_type']], $mailBody->email_subject);

        $site_info['url_site'] = $site_info['domain'];
        $siteEmailSetup = ReturnSiteInfo($site_info['id']);

        $ccTo = [];

        switch (config('app.env')) {
            case 'local':
                $subjectPrefix = "LOCAL_";
                $sendTo = config('mail.gvp_mail.pm');
                break;
            case 'sandbox':
                $subjectPrefix         = "SANDBOX_";
                $findEmailTesterConfig = $this->configService->findConfigByKey(6, 'txt_email_tester');
                $sendTo                = $findEmailTesterConfig ? $findEmailTesterConfig : config('mail.gvp_mail.pm');
                $site_info['url_site'] = 'sandbox.' . $site_info['domain'];
                break;
            default:
                $sendTo = $siteEmailSetup['email_system'];
                $ccTo   = [
                    config('mail.gvp_mail.pm')
                ];
                $subjectPrefix = '';
                break;
        }
        $mailSubject = $subjectPrefix . $mailSubject;

        $mailBody = str_replace(
            ["|||ORDER_SITE|||", "|||ORDER_TOTAL|||", "|||ORDER_PAYMENT_DATE|||", "|||ORDER_F_ID|||", "|||USER_F_ID|||", "|||USER_EMAIL|||", "|||TYPE|||"],
            [$site_info['url_site'], $order_data['order_total'], $order_data['order_pay_date'], $order_data['order_f_id'], $order_data['order_user_f_id'], $order_data['order_user_email'], $order_data['order_type']],
            $mailBody->email_content
        );

        $email = [
            'header_content' => $mailPartial['data']['header_content'],
            'content'        => $mailBody,
            'footer_content' => $mailPartial['data']['footer_content'],
            'pre_header'     => ''
        ];

        $emailFull = $this->emailOrderService->completeHtml($email, $site_info);

        $sendFrom = [
            'from_email'      => $siteEmailSetup['from_email'],
            'from_brand_name' => $siteEmailSetup['brand_name'],
        ];

        return $this->sendEmail($sendTo, $mailSubject, $emailFull, $sendFrom, '', $ccTo);
    }
}
