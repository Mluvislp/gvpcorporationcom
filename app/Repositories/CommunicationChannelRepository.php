<?php

namespace App\Repositories;

use App\Models\VietNamVisaCorp\VietnamUserCommunicationChannel;
use App\Models\VisaCorp\UserCommunicationChannel;
use App\Models\VisaCorp\VisaCommunicationChannel;

class CommunicationChannelRepository
{
    public static function findUserCommunicationChannelByID($site_id, $id)
    {
        if(CheckIsVietNamVisaCorp($site_id)) {
            return VietnamUserCommunicationChannel::where('communication_id', $id)->first();
        } else {
            return UserCommunicationChannel::where('communication_id', $id)->first();
        }
    }

    public static function findCommunicationChannelByID($id)
    {
        return VisaCommunicationChannel::where('communication_channel_id', $id)->first();
    }
}
