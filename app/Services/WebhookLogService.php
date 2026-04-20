<?php

namespace App\Services;

use App\Repositories\WebhookLogRepository;

class WebhookLogService
{
    public $webhookLogRepository;

    public function __construct(WebhookLogRepository $webhookLogRepository)
    {
        $this->webhookLogRepository = $webhookLogRepository;
    }

    public function createLog($log_data)
    {
        return $this->webhookLogRepository->createLog($log_data);
    }

    public function findAndUpdateLog($id, $log_data)
    {
        return $this->webhookLogRepository->findAndUpdateLog($id, $log_data);
    }
}
