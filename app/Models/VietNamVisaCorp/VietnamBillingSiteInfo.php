<?php

namespace App\Models\VietNamVisaCorp;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class VietnamBillingSiteInfo extends Model
{
    use HasFactory;

    public $table         = 'billing_site_info';
    protected $primaryKey = ['billing_id', 'billing_site_id'];
    public $incrementing  = false;
    public $timestamps    = false;
    protected $connection = 'mysql_globalvisacorp_com_idcorp';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'billing_id',
        'billing_site_id',
        'billing_insert_time',
    ];

}
