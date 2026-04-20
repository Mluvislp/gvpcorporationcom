<?php

namespace App\Models\VisaCorp;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProductGroupApplicant extends Model
{
    use HasFactory;

    public $table         = 'product_group_applicant';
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
        'group_name',
        'group_value',
        'group_order',
        'group_active'
    ];

}
