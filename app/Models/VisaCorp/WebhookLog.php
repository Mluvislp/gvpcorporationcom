<?php

namespace App\Models\VisaCorp;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class WebhookLog extends Model
{
    use HasFactory;
    public $table      = 'webhook_log';
    public $primaryKey = 'log_id';
    public $timestamps = false;
    protected $connection = 'mysql';

    const REFERENCE_TYPE_APPLY   = 'apply';
    const REFERENCE_TYPE_PAYMENT = 'payment';
    const REFERENCE_TYPE_OTHER   = 'other';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'log_id',
        'log_key',
        'log_event',
        'log_reference_type',
        'log_reference_id',
        'log_data',
        'log_triggered',
        'log_email_sent',
        'log_insert_time',
        'log_exception',
    ];
}
