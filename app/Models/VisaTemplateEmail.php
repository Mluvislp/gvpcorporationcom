<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class VisaTemplateEmail extends Model
{
    use HasFactory;
    protected $primaryKey = 'email_id ';
    protected $table = 'visa_template_email';
    protected $guarded = [];
}
