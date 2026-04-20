<?php

namespace App\Models\GvpCorporation;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class GvpFaq extends Model
{
    use HasFactory;

    public $table      = 'gvp_faq';
    public $primaryKey = 'faq_id';
    public $timestamps = false;
    protected $connection = 'mysql_gvpcorporation_com';
}
