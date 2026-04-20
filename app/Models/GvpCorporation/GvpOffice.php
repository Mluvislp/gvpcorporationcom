<?php

namespace App\Models\GvpCorporation;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class GvpOffice extends Model
{
    use HasFactory;

    public $table      = 'gvp_office';
    public $primaryKey = 'office_id';
    public $timestamps = false;
    protected $connection = 'mysql_gvpcorporation_com';

    protected $fillable = [
        'office_id',
        'office_country_code',
        'office_city',
        'office_name',
        'office_icon',
        'office_order',
        'office_active',
        'office_lat',
        'office_lng',
        'office_address',
        'office_phone'
    ];

    public function country() {
        return $this->hasOne(GvpCountry::class, 'country_code','office_country_code');
    }
}
