<?php

namespace App\Models\VisaCorp;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProductProcessingFee extends Model
{
    use HasFactory;

    public $table         = 'product_processing_fee';
    protected $primaryKey = 'processing_id';
    public $incrementing  = false;
    public $timestamps    = false;
    protected $connection = 'mysql';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'processing_id',
        'processing_site_id',
        'processing_name',
        'processing_fee',
        'processing_order',
        'processing_active',
        'processing_date',
        'processing_arrival_id',
        'processing_time_number',
        'processing_time_type',
        'processing_product_code',
        'processing_group'
    ];

}
