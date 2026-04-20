<?php

namespace App\Models\GvpCorporation;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class GvpArticle extends Model
{
    use HasFactory;

    public $table      = 'gvp_article';
    public $primaryKey = 'article_id';
    public $timestamps = false;
    protected $connection = 'mysql_gvpcorporation_com';
}
