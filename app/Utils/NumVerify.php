<?php
namespace App\Utils;

class NumVerify {
    static $options = array(
        CURLOPT_RETURNTRANSFER => true,     // return web page
        CURLOPT_SSL_VERIFYPEER => false     // Disabled SSL Cert checks
    );

    public $valid, $number, $local_format, $international_format, $country_prefix, $country_code, $country_name, $location, $carrier, $line_type;

    public static function info($phone_number){
        $phone_number = trim($phone_number);
        $result = new static;
        if(strlen($phone_number) > 0){
            $ch_2 = curl_init();
            curl_setopt_array($ch_2, array(
                CURLOPT_URL => "https://apilayer.net/api/validate?access_key=".env('NUMVERIFYKEY_2', '')."&format=0&number=" . str_replace(' ', '', $phone_number . ''),
                CURLOPT_HTTPHEADER => array(
                    "Content-Type: application/json"
                ),
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_SSL_VERIFYPEER => false,
                CURLOPT_ENCODING => "",
                CURLOPT_MAXREDIRS => 10,
                CURLOPT_TIMEOUT => 30,
                CURLOPT_FOLLOWLOCATION => true,
                CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
                CURLOPT_CUSTOMREQUEST => "GET"
            ));
            $json = curl_exec($ch_2);
            curl_close($ch_2);
            $data = json_decode($json);
            if ($data && isset($data->valid) && $data->valid) {
                $result->status = "true";
                $result->message = 'Success';
                foreach($data as $key => $val) {
                    $result->$key = $val;
                }
            } else {
                /* Continue call API Numverify 1 */
                $ch = curl_init();
                curl_setopt_array($ch, array(
                    CURLOPT_URL => "https://api.apilayer.com/number_verification/validate?number=".str_replace(' ', '', $phone_number . ''),
                    CURLOPT_HTTPHEADER => array(
                        "Content-Type: text/plain",
                        "apikey: ".env('NUMVERIFYKEY', ''),
                    ),
                    CURLOPT_RETURNTRANSFER => true,
                    CURLOPT_SSL_VERIFYPEER => false,
                    CURLOPT_ENCODING => "",
                    CURLOPT_MAXREDIRS => 10,
                    CURLOPT_TIMEOUT => 30,
                    CURLOPT_FOLLOWLOCATION => true,
                    CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
                    CURLOPT_CUSTOMREQUEST => "GET"
                ));
                $json = curl_exec($ch);
                curl_close($ch);
                $data = json_decode($json);
                if ($data && !isset($data->message)) {
                    $result->status = "true";
                    $result->message = 'Success';
                    foreach($data as $key => $val) {
                        $result->$key = $val;
                    }
                } else {
                    $result->status = "fail";
                    $result->message = 'Cannot connect to numverify server!';
                }
            }
        } else {
            $result->status = "fail";
            $result->message = 'Phone number is empty!';
        }
        return $result;
    }

    public static function getDbKeys() {
        return array('valid', 'number', 'local_format', 'international_format', 'country_prefix', 'country_code', 'country_name', 'location', 'carrier', 'line_type');
    }
}