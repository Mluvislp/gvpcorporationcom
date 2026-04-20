<?php

namespace App\Models\GvpCorporation;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class GvpType extends Model
{
    use HasFactory;

    public $table      = 'gvp_type';
    public $primaryKey = 'type_id';
    public $timestamps = false;
    protected $connection = 'mysql_gvpcorporation_com';

    protected $fillable = [
        'type_id',
        'type_name',
        'type_summary',
        'type_title',
        'type_icon',
        'type_icon_active',
        'type_meta_keyword',
        'type_meta_description',
        'type_active',
        'type_keyword',
        'type_content',
        'type_parent_id',
        'type_order'
    ];
}
