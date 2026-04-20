<?php

namespace App\Models\GvpCorporation;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class GvpBanner extends Model
{
    use HasFactory;

    public $table      = 'gvp_banner';
    public $primaryKey = 'banner_id';
    public $timestamps = false;
    protected $connection = 'mysql_gvpcorporation_com';

    protected $fillable = [
        'banner_id',
        'banner_controller',
        'banner_title',
        'banner_image',
        'banner_image_mobile',
        'banner_image_prefix_class',
        'banner_content',
        'banner_active',
        'banner_order',
        'banner_link'
    ];
}
