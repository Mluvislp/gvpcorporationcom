<?php

namespace App\Services\GvpCorporation;

use App\Repositories\GvpCorporation\ActivityRepository;

class ActivityService
{
    private $activityRepository;

    public function __construct(ActivityRepository $activityRepository)
    {
        $this->activityRepository = $activityRepository;
    }

    public function setWithAgentInfo($userAgent, $act){
        return $this->activityRepository->setWithAgentInfo($userAgent, $act);
    }
}
