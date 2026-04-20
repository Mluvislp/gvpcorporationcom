<?php

namespace App\Models\VisaCorp;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Notifications\Notifiable;

class UserSiteInfo extends Model
{
    use Notifiable;

    protected $table = 'user_site_info';
    protected $primaryKey = ['user_id', 'user_site_id'];
    public $incrementing = false;
    public $connection = 'mysql';
    public $timestamps = false;

    protected $fillable = [
        'user_id',
        'user_site_id',
        'user_insert_time',
        'user_is_subscribe'
    ];
}
