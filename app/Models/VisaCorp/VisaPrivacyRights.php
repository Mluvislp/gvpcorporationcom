<?php

namespace App\Models\VisaCorp;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class VisaPrivacyRights extends Model
{
    use HasFactory;
    public $table      = 'visa_privacy_rights';
    public $primaryKey = 'privacy_id';
    public $timestamps = false;
    protected $connection = 'mysql';

}
