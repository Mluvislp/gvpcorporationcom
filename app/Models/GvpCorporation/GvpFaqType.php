<?php

namespace App\Models\GvpCorporation;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class GvpFaqType extends Model
{
    use HasFactory;

    public $table      = 'gvp_faq_type';
    public $primaryKey = 'type_id';
    public $timestamps = false;
    protected $connection = 'mysql_gvpcorporation_com';
}
