<?php

namespace App\Models\VisaCorp;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Notifications\Notifiable;

class User extends Model
{
    use Notifiable;

    public $table      = 'user';
    public $primaryKey = 'user_id';
    public $connection = 'mysql';
    public $timestamps = false;
    protected static $allPermissions = null;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'user_id',
        'user_token',
        'user_name',
        'user_email',
        'user_type',
        'user_country_id',
        'user_telapi_international_format',
        'user_role_api',
        'user_insert_time',
        'user_success_order'
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'user_password',
        'user_tel',
        'user_birthday',
        'user_address',
        'user_skype',
        'user_convience',
        'user_role',
        'user_active',
        'user_payment_fails',
        'user_avatar',
        'user_url_facebook',
        'user_telapi_number',
        'user_telapi_local_format',
        'user_telapi_country_prefix',
        'user_telapi_country_code',
        'user_telapi_country_name',
        'user_telapi_location',
        'user_telapi_carrier',
        'user_telapi_line_type',
        'user_unsubscribe_token',
        'user_reset_token',
    ];
}
