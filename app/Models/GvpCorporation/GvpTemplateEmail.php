<?php

namespace App\Models\GvpCorporation;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class GvpTemplateEmail extends Model
{
    use HasFactory;

    public $table      = 'gvp_template_email';
    public $primaryKey = 'email_id';
    public $timestamps = false;
    protected $connection = 'mysql_gvpcorporation_com';
}
