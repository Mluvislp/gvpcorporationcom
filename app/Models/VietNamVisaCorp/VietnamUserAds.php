<?php

namespace App\Models\VietNamVisaCorp;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Notifications\Notifiable;

class VietnamUserAds extends Model
{
    use Notifiable;

    const USER_STEP_1     = 'Step 1';
    const USER_STEP_2     = 'Step 2';
    const USER_STEP_3     = 'Step 3';
    const USER_STEP_4     = 'Step 4';
    const USER_STEP_LOGIN = 'Login';

    public $table      = 'user_ads';
    public $primaryKey = ['user_email', 'user_site_id'];
    public $incrementing = false;
    public $timestamps = false;
    protected $connection = 'mysql_globalvisacorp_com_idcorp';
    protected $guarded = [];

    protected $fillable = [
        'user_email',
        'user_site_id',
        'user_id',
        'user_gclick',
        'user_gclick_insert_time',
        'user_last_payment_time',
        'user_total_payment',
        'user_step',
        'user_ga_client_id',
        'user_ga_session_id',
        'user_analytics_storage',
        'user_ad_storage',
        'user_ad_user_data',
        'user_ad_personalization',
        'user_cookie_ip_country_code',
        'user_cookie_default_analytics_storage',
        'user_cookie_default_ad_storage',
        'user_cookie_default_ad_user_data',
        'user_cookie_default_ad_personalization',
        'user_update_time',
    ];
}
