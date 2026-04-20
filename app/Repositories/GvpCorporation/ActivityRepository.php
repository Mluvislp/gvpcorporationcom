<?php

namespace App\Repositories\GvpCorporation;

class ActivityRepository
{
    public function setWithAgentInfo($userAgent, $act){
        foreach($userAgent as $key => $value) {
            if(in_array($key, array('extra_info','extra_info_table','detected_addons','operating_system_frameworks','browser_capabilities','browser_capabilities'))) { /* Value is array */
                $act['act_'.$key] = json_encode($value);
            } else {
                $act['act_'.$key] = $value;
            }
        }
        return $act;
    }
}
