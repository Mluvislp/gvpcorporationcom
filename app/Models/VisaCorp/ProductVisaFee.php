<?php

namespace App\Models\VisaCorp;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProductVisaFee extends Model
{
    use HasFactory;

    public $table         = 'product_visa_fee';
    protected $primaryKey = ['group_id','visa_type_id'];
    public $incrementing  = false;
    public $timestamps    = false;
    protected $connection = 'mysql';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'visa_type_id',
        'group_id',
        'visa_fee'
    ];

}
