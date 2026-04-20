<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class VisaPortType extends Model
{
    use HasFactory;

    public    $timestamps = false;
    protected $primaryKey = 'type_id';
    protected $table      = 'visa_port_type';
    protected $guarded    = [];

}
