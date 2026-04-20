<?php

namespace App\Models\VisaCorp;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ContactInformation extends Model
{
    use HasFactory;

    public $table      = 'contact_information';
    public $primaryKey = 'contact_id';
    public $timestamps = false;
    protected $connection = 'mysql';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'contact_id',
        'contact_type',
        'contact_name',
        'contact_gtm_chat_id',
        'contact_address',
        'contact_value',
        'contact_href',
        'contact_title',
        'contact_image',
        'contact_active',
    ];
}
