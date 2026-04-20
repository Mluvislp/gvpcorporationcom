<?php

namespace App\Http\Controllers\WebhookController;

use App\Http\Controllers\BaseController;
use App\Jobs\UpdateStatusHookJob;
use App\Libraries\My;
use App\Models\VisaOrder;
use App\Models\VisaPayment;
use App\Models\VisaPaymentExtends;
use App\Services\ConfigService;
use App\Services\EmailOrderService;
use App\Services\MakePaymentService;
use App\Services\OrderService;
use App\Services\SiteService;
use App\Services\TemplateEmailService;
use App\Services\UserService;
use App\Services\WebhookLogService;
use App\Traits\SendmailTrait;
use App\Traits\SiteTrait;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class AirwallexWebhookController extends BaseController
{
    public $orderService;
    public $siteService;
    public $configService;
    public $paymentService;
    public $emailOrderService;
    public $webhookLogService;
    public $templateEmailService;
    public $userService;

    use SiteTrait,SendmailTrait;

    public function __construct(ConfigService $configService, SiteService $siteService,OrderService $orderService,MakePaymentService $paymentService,WebhookLogService $webhookLogService, TemplateEmailService $templateEmailService, UserService $userService, EmailOrderService $emailOrderService)
    {
        $this->userService          = $userService;
        $this->siteService          = $siteService;
        $this->orderService         = $orderService;
        $this->configService        = $configService;
        $this->paymentService       = $paymentService;
        $this->emailOrderService    = $emailOrderService;
        $this->webhookLogService    = $webhookLogService;
        $this->templateEmailService = $templateEmailService;
    }

    public function updateStatusHook(Request $request)
    {
        $hookData = $request->all();

        if (empty($hookData)) {
            return $this->sendError('Invalid key 1');
        }

        if (!existAndNotEmpty($hookData, 'id')
            || !existAndNotEmpty($hookData, 'data')
            || !existAndNotEmpty($hookData, 'name')
            || !existAndNotEmpty($hookData, 'sourceId')
        ) {
            return $this->sendError('Invalid key 2');
        }

        if (!existAndNotEmpty($hookData['data'], 'object')) {
            return $this->sendError('Invalid key 3');
        }

        if (!existAndNotEmpty($hookData['data']['object'], 'metadata')
            || !existAndNotEmpty($hookData['data']['object'], 'latest_payment_attempt')
        ) {
            return $this->sendError('Invalid key 4');
        }

        if (!existAndNotEmpty($hookData['data']['object']['latest_payment_attempt'], 'authentication_data')
            || !existAndNotEmpty($hookData['data']['object']['latest_payment_attempt'], 'authentication_data')
            || !existAndNotEmpty($hookData['data']['object']['latest_payment_attempt'], 'payment_method')
        ) {
            return $this->sendError('Invalid key 5');
        }

        UpdateStatusHookJob::dispatch(
            $hookData,
            $this->siteService,
            $this->configService,
            $this->orderService,
            $this->paymentService,
            $this->webhookLogService,
            $this->templateEmailService,
            $this->userService,
            $this->emailOrderService
        )->delay(now()->addMinutes(2));

        return $this->sendResponse([], 'Request will be processed after 2 minutes');
    }
}
