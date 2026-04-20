<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class VisaProcessingFee extends Model
{
    use HasFactory;
    const GROUP_NORMAL = 'Normal';
    const GROUP_URGENT = 'Urgent';
    const GROUP_SUPER_URGENT = 'Super Urgent';
    
    protected $primaryKey = 'processing_id';
    protected $table = 'visa_processing_fee';
    protected $guarded = [];

}
