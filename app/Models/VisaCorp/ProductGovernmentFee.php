<?php

namespace App\Models\VisaCorp;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProductGovernmentFee extends Model
{
    use HasFactory;

    public $table         = 'product_government_fee';
    protected $primaryKey = ['fee_visatype_id','fee_country_code'];
    public $incrementing  = false;
    public $timestamps    = false;
    protected $connection = 'mysql';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'fee_visatype_id',
        'fee_country_code ',
        'fee_value',
        'fee_note',
        'fee_product_code'
    ];

}
