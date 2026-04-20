<?php

namespace App\Models\GvpCorporation;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class GvpConfig extends Model
{
    use HasFactory;

    public $table      = 'gvp_config';
    public $primaryKey = 'config_key';
    public $timestamps = false;
    protected $connection = 'mysql_gvpcorporation_com';

    protected $fillable = [
        'config_key',
        'config_content'
    ];
}
