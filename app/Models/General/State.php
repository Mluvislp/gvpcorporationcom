<?php

namespace App\Models\General;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class State extends Model
{
    use HasFactory;

    public $table      = 'state';
    public $primaryKey = 'state_id';
    public $timestamps = false;
    protected $connection = 'mysql_general';

    protected $fillable = [
        'state_id',
        'state_country_code',
        'state_code',
        'state_name',
    ];
}
