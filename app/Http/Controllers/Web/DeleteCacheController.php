<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;

class DeleteCacheController extends Controller
{
    public function index(){

        return \Illuminate\Support\Facades\Cache::forget('cache_config_data');
    }
}
