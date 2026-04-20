<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class VisaOrderMember extends Model
{
    use HasFactory;

    public    $timestamps = false;
    protected $primaryKey = 'member_id';
    protected $table      = 'visa_order_member';
    protected $guarded    = [];

}
