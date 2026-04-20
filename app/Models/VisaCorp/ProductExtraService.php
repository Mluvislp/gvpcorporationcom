<?php

namespace App\Models\VisaCorp;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProductExtraService extends Model
{
    use HasFactory;

    public $table         = 'product_extra_service';
    protected $primaryKey = 'service_id';
    public $incrementing  = false;
    public $timestamps    = false;
    protected $connection = 'mysql';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'service_id',
        'service_name',
        'service_name_variant',
        'service_product_code',
        'service_group_id',
        'service_discount',
        'service_description',
        'service_description_email',
        'service_tooltip',
        'service_price',
        'service_listed_price',
        'service_order',
        'service_active',
        'service_default_check'
    ];

}
