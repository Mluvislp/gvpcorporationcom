<?php

namespace App\Models\GvpCorporation;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class GvpActivity extends Model
{
    use HasFactory;

    public $table      = 'gvp_activity';
    public $primaryKey = 'act_id';
    public $timestamps = false;
    protected $connection = 'mysql_gvpcorporation_com';

    protected $fillable = [
        'act_id',
        'act_controller',
        'act_action',
        'act_create_date',
        'act_action_id',
        'act_user_id',
        'act_ip',
        'act_location',
        'act_computer_screen',
        'act_browser_window_size',
        'act_hardware_type',
        'act_operating_system_name',
        'act_software_sub_type',
        'act_simple_sub_description_string',
        'act_simple_browser_string',
        'act_browser_version',
        'act_software_type',
        'act_extra_info',
        'act_operating_platform',
        'act_extra_info_table',
        'act_layout_engine_name',
        'act_operating_system_flavour_code',
        'act_detected_addons',
        'act_operating_system_flavour',
        'act_operating_system_frameworks',
        'act_browser_name_code',
        'act_simple_minor',
        'act_operating_system_version',
        'act_simple_operating_platform_string',
        'is_abusive',
        'act_simple_medium',
        'act_layout_engine_version',
        'act_browser_capabilities',
        'act_operating_platform_vendor_name',
        'act_operating_system',
        'act_hardware_architecture',
        'act_operating_system_version_full',
        'act_operating_platform_code',
        'act_browser_name',
        'act_operating_system_name_code',
        'act_user_agent',
        'act_simple_major',
        'act_browser_version_full',
        'act_browser'
    ];
}
