<?php

namespace App\Models\VisaCorp;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProductCountry extends Model
{
    use HasFactory;

    public $table         = 'product_country';
    protected $primaryKey = 'country_id';
    public $incrementing  = false;
    public $timestamps    = false;
    protected $connection = 'mysql';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'country_id',
        'country_name',
        'country_code',
        'country_value',
        'country_order',
        'country_active',
        'country_logo',
        'country_logo_circle'
    ];

}
