<?php

namespace App\Models\GvpCorporation;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class GvpContactus extends Model
{
    use HasFactory;

    public $table      = 'gvp_contactus';
    public $primaryKey = 'contact_id';
    public $timestamps = false;
    protected $connection = 'mysql_gvpcorporation_com';

    protected $fillable = [
        'contact_id',
        'contact_format_id',
        'contact_title',
        'contact_name',
        'contact_number',
        'contact_number_prefix',
        'contact_number_country_code',
        'contact_phone_code',
        'contact_email',
        'contact_country_code',
        'contact_inquiries',
        'contact_content',
        'contact_communication_channel_id',
        'contact_communication_channel_name',
        'contact_communication_channel_number',
        'contact_insert_time'
    ];
}
