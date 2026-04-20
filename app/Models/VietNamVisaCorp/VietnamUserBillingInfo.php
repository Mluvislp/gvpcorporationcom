<?php

namespace App\Models\VietNamVisaCorp;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class VietnamUserBillingInfo extends Model
{
    use HasFactory;

    public $table         = 'user_billing_info';
    public $timestamps    = false;
    protected $connection = 'mysql_globalvisacorp_com_idcorp';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'billing_user_id',
        'billing_first_name',
        'billing_last_name',
        'billing_country',
        'billing_state',
        'billing_address',
        'billing_city',
        'billing_zipcode'
    ];

}
