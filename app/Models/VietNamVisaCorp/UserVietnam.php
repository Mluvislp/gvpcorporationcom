<?php

namespace App\Models\VietNamVisaCorp;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UserVietnam extends Model
{
    use HasFactory;
    public $table      = 'user';
    public $primaryKey = 'user_id';
    public $connection = 'mysql_globalvisacorp_com_idcorp';
    public $timestamps = false;

    protected $fillable = [
        'user_id',
        'user_name',
        'user_email',
        'user_type',
        'user_country_id',
        'user_telapi_international_format',
        'user_insert_time',
    ];

    protected $hidden = [
        'user_password',
        'user_token'
    ];
}
