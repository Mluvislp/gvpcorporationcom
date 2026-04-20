<?php

namespace App\Models\VisaCorp;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProductGroupExtraService extends Model
{
    use HasFactory;

    public $table         = 'product_group_extra_service';
    protected $primaryKey = 'group_id';
    public $incrementing  = false;
    public $timestamps    = false;
    protected $connection = 'mysql';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'group_id',
        'group_site_id',
        'group_arrival_id',
        'group_name',
        'group_description',
        'group_note',
        'group_order',
        'group_active'
    ];

}
