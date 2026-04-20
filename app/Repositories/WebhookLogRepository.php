<?php

namespace App\Repositories;

use App\Models\VisaCorp\WebhookLog;

class WebhookLogRepository
{

    public function createLog($log_data)
    {
        return WebhookLog::insertGetId($log_data);
    }

    public function findAndUpdateLog($id, $log_data)
    {
        $find = WebhookLog::where('log_id', $id)->first();

        if(!$find) return false;

        return $find->update($log_data);
    }
}
