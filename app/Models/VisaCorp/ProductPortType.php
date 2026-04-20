<?php

namespace App\Models\VisaCorp;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProductPortType extends Model
{
    use HasFactory;

    public $table         = 'product_port_type';
    protected $primaryKey = 'type_id';
    public $incrementing  = false;
    public $timestamps    = false;
    protected $connection = 'mysql';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'type_id',
        'type_site_id',
        'type_name',
        'type_arrival_id',
        'type_visa_type_id',
        'type_product_code',
        'type_group',
        'type_order',
        'type_active'
    ];

}
