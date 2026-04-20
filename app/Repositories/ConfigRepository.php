<?php

namespace App\Repositories;

use App\Models\VisaConfig;

class ConfigRepository{

    public function findConfigByKey ($site_id, $char){
        $config = VisaConfig::on(ReturnConnect($site_id))->where('config_key' , $char)->first();
        if($config){
            return $config->config_content;
        }
        return '';
    }
}
