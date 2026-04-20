<?php

namespace App\Models\GvpCorporation;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class GvpCountry extends Model
{
    use HasFactory;

    public $table      = 'gvp_country';
    public $primaryKey = 'country_id';
    public $timestamps = false;
    protected $connection = 'mysql_gvpcorporation_com';

    protected $fillable = [
        'country_id',
        'country_name',
        'country_code',
        'country_order',
        'country_active',
        'country_logo'
    ];
}
