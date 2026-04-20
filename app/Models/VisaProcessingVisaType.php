<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class VisaProcessingVisaType extends Model
{
    use HasFactory;

    protected $table = 'visa_processing_visatype';
    public $incrementing = false;
    public $timestamps = false;
    protected $primaryKey = null;
    protected $fillable = [
        'visa_type_id',
        'processing_id',
    ];
}
