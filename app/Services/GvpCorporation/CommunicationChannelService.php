<?php

namespace App\Services\GvpCorporation;

use App\Repositories\GvpCorporation\CommunicationChannelRepository;

class CommunicationChannelService
{
    private $communicationChannelRepository;

    public function __construct(CommunicationChannelRepository $communicationChannelRepository)
    {
        $this->communicationChannelRepository = $communicationChannelRepository;
    }

    public function getAll(){
        return $this->communicationChannelRepository->getAll();
    }

    public function getCommunicationNameByID($id){
        return $this->communicationChannelRepository->getCommunicationNameByID($id);
    }
}
