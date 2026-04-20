<?php

namespace App\Repositories\GvpCorporation;

use App\Models\VisaCorp\VisaCommunicationChannel;

class CommunicationChannelRepository
{
    public function getAll()
    {
        return VisaCommunicationChannel::query()->where('communication_channel_active', '=', 'Y')->orderBy('communication_channel_order')->get();
    }

    public function getCommunicationNameByID($id)
    {
        $communication_channel = VisaCommunicationChannel::query()->where('communication_channel_id', '=', $id)->first();
        return $communication_channel ? $communication_channel->communication_channel_name : '';
    }
}
