<?php

namespace App\Models\GlobalVisaCorp;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class NewTemplateEmail extends Model
{
    use HasFactory;
    protected $table = 'new_template_email';
    protected $primaryKey = 'email_id ';
    protected $connection = 'mysql_globalvisacorp_com';

    protected $fillable = [
        'email_id',
        'email_type',
        'email_subject',
        'email_pre_header',
        'email_content',
        'email_status'
    ];
}
