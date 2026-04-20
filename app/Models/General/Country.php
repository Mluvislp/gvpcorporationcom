<?php

namespace App\Models\General;

use App\Models\VisaCorp\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Country extends Model
{
    use HasFactory;

    public $table      = 'country';
    public $primaryKey = 'country_id';
    public $timestamps = false;
    protected $connection = 'mysql_general';

    protected $fillable = [
        'country_id',
        'country_name',
        'country_iso_alpha2',
        'country_iso_alpha3',
        'country_iso_numeric',
        'country_phone_code',
        'country_continent_code',
        'country_currency_code',
        'country_area_id',
        'country_order',
        'country_active',
        'country_lang_code',
        'sms_active',
        'sms_alpha_support'
    ];
}
