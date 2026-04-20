<?php

namespace App\Models\VisaCorp;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UserCommunicationChannel extends Model
{
    use HasFactory;

    public $table         = 'user_communication_channel';
    public $timestamps    = false;
    protected $connection = 'mysql';

}
