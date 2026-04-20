<?php

namespace App\Models\VisaCorp;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProductPort extends Model
{
    use HasFactory;

    public $table         = 'product_port';
    protected $primaryKey = 'port_id';
    public $incrementing  = false;
    public $timestamps    = false;
    protected $connection = 'mysql';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'port_id',
        'port_name',
        'port_type_id',
        'port_product_code',
        'port_order',
        'port_active'
    ];

}
