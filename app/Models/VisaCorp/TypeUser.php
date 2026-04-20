<?php

namespace App\Models\VisaCorp;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TypeUser extends Model
{
    use HasFactory;
    public $table      = 'type_user';
    public $primaryKey = 'typeuser_id';
    public $timestamps = false;
    protected $connection = 'mysql';

}
