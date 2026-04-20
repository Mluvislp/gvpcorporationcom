<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class VisaConfig extends Model
{
    use HasFactory;
    protected $table = 'visa_config';
    protected $primaryKey = 'config_key';
    public $timestamps = false;
    protected $connection = 'mysql_globalvisacorp_com';
    protected $fillable = [
        'config_key',
        'config_content'
    ];

    public function setField($object)
    {
        if (isset($object)) {
            foreach ($object as $key => $binCodeDbKey) {
                $fieldName = 'config_'.strtolower($key);
                $this->$fieldName = $binCodeDbKey;
            }
        }
    }
}
