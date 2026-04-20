<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class VisaPort extends Model
{
    use HasFactory;

    public    $timestamps = false;
    protected $primaryKey = 'port_id';
    protected $table      = 'visa_port';
    protected $guarded    = [];

}
