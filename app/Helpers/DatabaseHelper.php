<?php
    use Illuminate\Support\Facades\Schema;
    if(!function_exists('checkSchemaBySite')){
        function checkSchemaBySite ($site_id, $query, $arr_col){
            $res = [];
            foreach($arr_col as $col){
                if(Schema::connection(ReturnConnect($site_id))->hasColumn($query->getModel()->getTable(), $col)){
                    $res[] = $col;
                }
            }
            return $res;
        }
    }
    if(!function_exists('CheckExistTable')){
        function CheckExistTable ($site_id, $table){
            if(Schema::connection(ReturnConnect($site_id))->hasTable($table)){
                return true;
            }
            return false;
        }
    }
    if(!function_exists('CheckExistColumn')){
        function CheckExistColumn ($site_id, $table , $column){
            if(Schema::connection(ReturnConnect($site_id))->hasColumn($table, $column)){
                return true;
            }
            return false;
        }
    }
    if(!function_exists('ListSite')){
        function ListSite (){
            return config('site');
        }
    }
    if(!function_exists('ListSitePaymentGateway')){
        function ListSitePaymentGateway (){
            return config('site_payment_gateway');
        }
    }
    if(!function_exists('ReturnConnect')){
        function ReturnConnect ($site_id){
            $arr_connect = ListSite();
            if(array_key_exists($site_id, $arr_connect) && isset($arr_connect[ $site_id ])){
                return $arr_connect[ $site_id ][ 'site_connect' ];
            }
            return false;
        }
    }
    if(!function_exists('ReturnDomain')){
        function ReturnDomain ($site_id){
            $arr_connect = ListSite();
            if(array_key_exists($site_id, $arr_connect) && isset($arr_connect[ $site_id ])){
                return $arr_connect[ $site_id ][ 'site_domain' ];
            }
            return false;
        }
    }
    if(!function_exists('ReturnUrlSite')){
        function ReturnUrlSite ($site_id){
            $arr_connect = ListSite();
            if(array_key_exists($site_id, $arr_connect) && isset($arr_connect[ $site_id ])){
                return $arr_connect[ $site_id ][ 'site_url' ];
            }
            return false;
        }
    }
    if(!function_exists('ReturnSiteTimeZone')){
        function ReturnSiteTimeZone ($site_id){
            $arr_connect = ListSite();
            if(array_key_exists($site_id, $arr_connect) && isset($arr_connect[ $site_id ])){
                return $arr_connect[ $site_id ][ 'site_timezone' ];
            }
            return false;
        }
    }
    if(!function_exists('ReturnUrlSiteSandbox')){
        function ReturnUrlSiteSandbox ($site_id){
            $arr_connect = ListSite();
            if(array_key_exists($site_id, $arr_connect) && isset($arr_connect[ $site_id ])){
                return $arr_connect[ $site_id ][ 'site_url_sandbox' ];
            }
            return false;
        }
    }
    if(!function_exists('ReturnSiteCode')){
        function ReturnSiteCode ($site_id){
            $arr_connect = ListSite();
            if(array_key_exists($site_id, $arr_connect) && isset($arr_connect[ $site_id ])){
                return $arr_connect[ $site_id ][ 'site_code' ];
            }
            return false;
        }
    }
    if(!function_exists('ReturnSiteName')){
        function ReturnSiteName ($site_id){
            $arr_connect = ListSite();
            if(array_key_exists($site_id, $arr_connect) && isset($arr_connect[ $site_id ])){
                return $arr_connect[ $site_id ][ 'site_name' ];
            }
            return false;
        }
    }
    if(!function_exists('ReturnSiteNumber')){
        function ReturnSiteNumber ($site_id){
            $arr_connect = ListSite();
            if(array_key_exists($site_id, $arr_connect) && isset($arr_connect[ $site_id ])){
                return $arr_connect[ $site_id ][ 'site_number' ];
            }
            return false;
        }
    }
    if(!function_exists('ReturnStatusDateArrival')){
        function ReturnStatusDateArrival ($site_id){
            $arr_connect = ListSite();
            if(array_key_exists($site_id, $arr_connect) && isset($arr_connect[ $site_id ])){
                if(isset($arr_connect[ $site_id ][ 'date_arrival_utc' ])){
                    return $arr_connect[ $site_id ][ 'date_arrival_utc' ];
                }
            }
            return false;
        }
    }
    if(!function_exists('ReturnSiteInfo')){
        function ReturnSiteInfo ($site_id){
            $arr_connect = ListSite();
            if(array_key_exists($site_id, $arr_connect) && isset($arr_connect[ $site_id ])){
                if(isset($arr_connect[ $site_id ][ 'site_info' ])){
                    return $arr_connect[ $site_id ][ 'site_info' ];
                }
            }
            return false;
        }
    }
    if(!function_exists('ReturnSitePortFromFeeItem')){
        function ReturnSitePortFromFeeItem ($site_id){
            $arr_connect = ListSite();
            if(array_key_exists($site_id, $arr_connect) && isset($arr_connect[ $site_id ])){
                if(isset($arr_connect[ $site_id ][ 'site_port_from_fee_item_table' ])){
                    return $arr_connect[ $site_id ][ 'site_port_from_fee_item_table' ];
                }
            }
            return false;
        }
    }
    if(!function_exists('ReturnSiteStatusNewPayment')){
        function ReturnSiteStatusNewPayment ($site_id){
            $arr_connect = ListSite();
            if(array_key_exists($site_id, $arr_connect) && isset($arr_connect[ $site_id ])){
                if(isset($arr_connect[ $site_id ][ 'site_new_payment' ])){
                    return $arr_connect[ $site_id ][ 'site_new_payment' ];
                }
            }
            return false;
        }
    }
    if(!function_exists('CheckIsVietNamVisaCorp')) {
        function CheckIsVietNamVisaCorp ($site_id){
            $arr_connect = ListSite();
            if(array_key_exists($site_id, $arr_connect) && isset($arr_connect[ $site_id ])){
                if($site_id == 39){
                    return true;
                }
            }
            return false;
        }
    }
    if (!function_exists('ReturnSitePortType')) {
        function ReturnSitePortType($site_id)
        {
            $arr_connect = ListSite();
            if (array_key_exists($site_id, $arr_connect) && isset($arr_connect[$site_id])) {
                if(existAndNotEmpty($arr_connect[$site_id], 'site_port')){
                    return $arr_connect[$site_id]['site_port'];
                }
            }
            return false;
        }
    }
    if(!function_exists('GetAdyenCountry3Ds')) {
        function GetAdyenCountry3Ds ($site_id){
            $arr_connect = ListSite();
            if(array_key_exists($site_id, $arr_connect) && isset($arr_connect[ $site_id ])){
                if(existAndNotEmpty($arr_connect[$site_id], 'adyen_country_3ds')){
                    return $arr_connect[ $site_id ][ 'adyen_country_3ds' ];
                }
            }
        }
    }
    if(!function_exists('CheckSiteNextjs')) {
        function CheckSiteNextjs ($site_id){
            $arr_connect = ListSite();
            if(array_key_exists($site_id, $arr_connect) && isset($arr_connect[ $site_id ])){
                if(existAndNotEmpty($arr_connect[$site_id], 'site_nextjs')){
                    return $arr_connect[ $site_id ][ 'site_nextjs' ];
                     }
            }
            return false;
        }
    }
    if(!function_exists('CheckGTMCloudflare')) {
        function CheckGTMCloudflare ($site_id){
            $arr_connect = ListSite();
            if(array_key_exists($site_id, $arr_connect) && isset($arr_connect[ $site_id ])){
                if(existAndNotEmpty($arr_connect[$site_id], 'use_gtm_cloudflare')){
                    return $arr_connect[ $site_id ][ 'use_gtm_cloudflare' ];
                     }
            }
            return false;
        }
    }
    if(!function_exists('CheckTextInsurance')) {
        function CheckTextInsurance ($site_id){
            $arr_connect = ListSite();
            if(array_key_exists($site_id, $arr_connect) && isset($arr_connect[ $site_id ])){
                if(existAndNotEmpty($arr_connect[$site_id], 'text_insurance')){
                    return $arr_connect[ $site_id ][ 'text_insurance' ];
                }
            }
            return false;
        }
    }
    if(!function_exists('CheckUseDateOfArrival')) {
        function CheckUseDateOfArrival ($site_id){
            $arr_connect = ListSite();
            if(array_key_exists($site_id, $arr_connect) && isset($arr_connect[ $site_id ])){
                if(existAndNotEmpty($arr_connect[$site_id], 'use_date_of_arrival')){
                    return $arr_connect[ $site_id ][ 'use_date_of_arrival' ];
                }
            }
            return false;
        }
    }
    if(!function_exists('CheckSiteUseDiscountSpecial')) {
        function CheckSiteUseDiscountSpecial ($site_id){
            $arr_connect = ListSite();
            if(array_key_exists($site_id, $arr_connect) && isset($arr_connect[ $site_id ])){
                if(existAndNotEmpty($arr_connect[$site_id], 'use_discount_special')){
                    return $arr_connect[ $site_id ][ 'use_discount_special' ];
                }
            }
            return false;
        }
    }
    if(!function_exists('CheckVersionMenuMobile')) {
        function CheckVersionMenuMobile ($site_id){
            $arr_connect = ListSite();
            if(array_key_exists($site_id, $arr_connect) && isset($arr_connect[ $site_id ])){
                if(existAndNotEmpty($arr_connect[$site_id], 'version_menu_mobile')){
                    return $arr_connect[ $site_id ][ 'version_menu_mobile' ];
                     }
            }
            return [
                'version' => 1,
                'color' => '#094E8E'
            ];
        }
    }
    if(!function_exists('ReturnGatewayList')) {
        function ReturnGatewayList($site_id) {
            $arr_connect = ListSitePaymentGateway();
            if(array_key_exists($site_id, $arr_connect) && isset($arr_connect[ $site_id ])){
                if(existAndNotEmpty($arr_connect[$site_id], 'gateway_list')){
                    return $arr_connect[ $site_id ][ 'gateway_list' ];
                }
            }

            $defaultConfig = config('site_payment_gateway_normal');
            if (is_array($defaultConfig) && existAndNotEmpty($defaultConfig, 'gateway_list')) {
                return $defaultConfig['gateway_list'];
            }

            return [];
        }
    }
?>
