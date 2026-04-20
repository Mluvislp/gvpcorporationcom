<?php

    namespace App\Traits;

    use App\Models\GlobalVisaCorp\NewArrival;

    trait TimeZoneTrait
    {
        public function getLocalTimeZone ( $country_code = false )
        {
            if( !$country_code ){
                return false;
            }
            if($country_code == 'GX'){
                return '7.00';
            }
           /* $timezone_by_arrival_table = NewArrival::select( 'arrival_country_timezone' )
                                                   ->where( 'arrival_country_code' , $country_code )->first();
            if( !$timezone_by_arrival_table ){
                return false;
            }
            return $timezone_by_arrival_table->arrival_country_timezone;*/
            return "3.00";
        }
    }
