<?php

namespace App\Models\VisaCorp;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PaymentShortcut extends Model
{
    use HasFactory;
    public $table      = 'payment_shortcut';
    public $primaryKey = 'id';
    public $timestamps = false;
    protected $connection = 'mysql';

}
