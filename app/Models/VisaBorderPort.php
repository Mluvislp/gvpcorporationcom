<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class VisaBorderPort extends Model
{
    use HasFactory;
    protected $primaryKey = 'port_id';
    protected $table = 'visa_border_port';
    protected $guarded = [];
}
