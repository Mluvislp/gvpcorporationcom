<?php

namespace App\Models\VisaCorp;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SiteConfig extends Model
{
    use HasFactory;

    public $table      = 'site_config';
    public $primaryKey = 'config_id';
    public $timestamps = false;
    protected $connection = 'mysql';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'config_id ',
        'config_site_id',
        'config_site_code',
        'config_color_code',
        'config_local_gmt',
        'config_local_gmt_location',
        'config_information',
        'config_logo',
        'config_image',
        'config_description',
        'config_description',
        'config_content',
    ];
}
