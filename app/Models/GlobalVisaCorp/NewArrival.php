<?php

namespace App\Models\GlobalVisaCorp;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class NewArrival extends Model
{
    use HasFactory;
    public $table      = 'new_arrival';
    public $primaryKey = 'arrival_id ';
    public $timestamps = false;
    protected $connection = 'mysql_globalvisacorp_com';

    protected $guarded = [];
}
