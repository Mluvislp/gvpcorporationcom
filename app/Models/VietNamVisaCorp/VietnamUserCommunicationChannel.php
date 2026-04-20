<?php

namespace App\Models\VietNamVisaCorp;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class VietnamUserCommunicationChannel extends Model
{
    use HasFactory;

    public $table         = 'user_communication_channel';
    public $timestamps    = false;
    protected $connection = 'mysql_globalvisacorp_com_idcorp';

}
