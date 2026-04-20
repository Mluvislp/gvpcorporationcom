<?php

namespace App\Services;

use App\Repositories\ConfigRepository;

class ConfigService
{
    protected $configRepository;

    public function __construct(ConfigRepository $configRepository)
    {
        $this->configRepository = $configRepository;
    }

    public function findConfigByKey($site_id, $key)
    {
        return $this->configRepository->findConfigByKey($site_id, $key);
    }
}
