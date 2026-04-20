<?php

namespace App\Models\VisaCorp;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProductVisaType extends Model
{
    use HasFactory;

    public $table         = 'product_visa_type';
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
        'type_group_name',
        'type_name',
        'type_name_variant',
        'type_keyword',
        'type_arrival_id',
        'type_service_icon',
        'type_site_id',
        'type_facebook_image',
        'type_seo_title',
        'type_seo_description',
        'type_description',
        'type_document_requirement',
        'type_product_code',
        'type_order',
        'type_active',
        'type_show_destination_email'
    ];

}
