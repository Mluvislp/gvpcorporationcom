<?php

namespace App\Providers;

use App\Models\GvpCorporation\GvpConfig;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\ServiceProvider;

class ConfigCacheServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     *
     * @return void
     */
    public function register()
    {
        //
    }

    /**
     * Bootstrap services.
     *
     * @return void
     */
    public function boot()
    {
        if (!Cache::has('cache_config_data')) {
            $this->updateConfigCache();
        }
    }

    private function updateConfigCache()
    {
        $cacheConfigData = GvpConfig::pluck('config_content', 'config_key')->all();
        Cache::forever('cache_config_data', $cacheConfigData);
    }
}
