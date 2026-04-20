<?php

namespace App\Models\VisaCorp;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class VisaCommunicationChannel extends Model
{
    use HasFactory;

    public $table         = 'visa_communication_channel';
    public $timestamps    = false;
    protected $connection = 'mysql';

    const TYPE_TEXT  = 'Text';
    const TYPE_OTHER = 'Other';
    const TYPE_PHONE = 'Phone';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'communication_channel_id',
        'communication_channel_name',
        'communication_channel_icon',
        'communication_channel_type',
        'communication_channel_order',
        'communication_channel_active'
    ];
}
