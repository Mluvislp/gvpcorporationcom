<?php

namespace App\Models\GvpCorporation;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class GvpPage extends Model
{
    use HasFactory;

    public $table      = 'gvp_page';
    public $primaryKey = 'page_id';
    public $timestamps = false;
    protected $connection = 'mysql_gvpcorporation_com';

    protected $fillable = [
        'page_id',
        'page_name',
        'page_title',
        'page_meta_keyword',
        'page_meta_description',
        'page_active',
        'page_keyword',
        'page_content'
    ];
}
