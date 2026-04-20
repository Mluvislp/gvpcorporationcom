<?php

namespace App\Models\VisaCorp;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Notifications\Notifiable;

class EmailUnsubscribe extends Model
{
    protected $table = 'email_unsubscribe';
    protected $primaryKey = 'email';
    public $connection = 'mysql';
    public $timestamps = false;

    protected $fillable = [
        'email',
        'user_id_insert',
        'site_ids',
        'bounce',
        'spamreport',
        'dropped',
        'dropped_reason',
        'note',
        'source_input',
        'email_insert_time'
    ];
}
