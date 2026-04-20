<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class VisaPromotion extends Model
{
    use HasFactory;

    public    $timestamps = false;
    protected $primaryKey = 'promotion_id';
    protected $table      = 'visa_promotion';
    protected $guarded    = [];

}
