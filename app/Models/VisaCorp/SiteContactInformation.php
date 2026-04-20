<?php

namespace App\Models\VisaCorp;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SiteContactInformation extends Model
{
    use HasFactory;

    public $table      = 'site_contact_information';
    public $timestamps = false;
    protected $connection = 'mysql';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'site_id',
        'contact_id',
        'site_contact_position',
        'site_contact_order',
    ];
}
