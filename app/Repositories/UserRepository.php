<?php

namespace App\Repositories;

use App\Models\VietNamVisaCorp\UserVietnam;
use App\Models\VietNamVisaCorp\VietnamUserSiteInfo;
use App\Models\VisaCorp\User;
use App\Models\VisaCorp\UserSiteInfo;
use App\Utils\NumVerify;

class UserRepository
{
    public static function findUserByEmail($site_id, $email)
    {
        if(CheckIsVietNamVisaCorp($site_id)) {
            return UserVietnam::where('user_email', $email)->first();
        } else {
            return User::where('user_email', $email)->first();
        }
    }

    public function findUserById($id)
    {
        return User::where('user_id', $id)->first();
    }

    public static function findByIDAndActive($id, $site_id)
    {
        if (CheckIsVietNamVisaCorp($site_id)){
            return UserVietnam::where('user_id', $id)->where('user_active', 'Y')->first();
        } else {
            return User::where('user_id', $id)->where('user_active', 'Y')->first();
        }
    }

    public static function findBySalesforceId($site_id, $account_id)
    {
        if (CheckIsVietNamVisaCorp($site_id)){
            return UserVietnam::where('user_salesforce_id', $account_id)->first();
        } else {
            return User::where('user_salesforce_id', $account_id)->first();
        }
    }

    public static function register ($site_id, $name, $email, $password, $tel, $address, $country_phone_code, $ipCountryCode){
        $arrMessage = array();
        $NumApi = NumVerify::info($tel);
        if($NumApi->status == 'true') {
            if(!$NumApi->valid) {
                $arrMessage["telapi-validate-fail"] = "TELAPI_VALIDATE_FAIL";
            }
        } else {
            $arrMessage["connect-server-telapi"] = "Connect server validate phone fail: " . $NumApi->message;
        }
        if(count($arrMessage) > 0){
            return array("status" => false, "message" => $arrMessage);
        }
        $data['user_name']                = $name;
        $data['user_email']               = $email;
        $data['user_password']            = encodePass($password);;
        $data['user_skype']               = '';
        $data['user_country_id']          = $ipCountryCode;
        $data['user_ip']                  = $_SERVER['REMOTE_ADDR'];
        $data['user_created_by_customer'] = 'N';
        $data['user_address']             = $address;
        $data['user_ip_country_code']     = $ipCountryCode;

        if($NumApi->international_format != "" && $NumApi->country_code != "") {
            $data['user_telapi_number']               = $NumApi->number;
            $data['user_telapi_local_format']         = $NumApi->local_format;
            $data['user_telapi_international_format'] = $NumApi->international_format;
            $data['user_telapi_country_prefix']       = $NumApi->country_prefix;
            $data['user_telapi_country_code']         = $NumApi->country_code;
            $data['user_telapi_country_name']         = $NumApi->country_name;
            $data['user_telapi_location']             = $NumApi->location;
            $data['user_telapi_carrier']              = $NumApi->carrier;
            $data['user_telapi_line_type']            = $NumApi->line_type;
            $data['user_tel']                         = $NumApi->local_format;
        } else {
            if(isset($NumApi) && isset($NumApi->number) && $NumApi->number != null && !empty($NumApi->number)) {
                $set_telapiInternationalFormat = "+" . $NumApi->number;
            } else {
                $set_telapiInternationalFormat = $tel;
            }
            $data['user_telapi_international_format'] = $set_telapiInternationalFormat;
            $data['user_telapi_country_code']         = strtoupper($country_phone_code);
            $data['user_tel']                         = $set_telapiInternationalFormat;
        }
        $data['user_address']       = '';
        $data['user_insert_time']   = time();
        $data['user_convience']     = 'email_tel';
        $data['user_active']        = 'Y';
        $data['user_role']          = 'user';
        $data['user_type']          = 0;
        $data['user_success_order'] = 0;
        $data['user_token']         = generateToken(12);
        if(CheckIsVietNamVisaCorp($site_id)) {
            $new_id = UserVietnam::insertGetId($data);
        } else {
            $new_id = User::insertGetId($data);
        }
        // Check result
        $data_site_info[ 'user_id']           = $new_id;
        $data_site_info[ 'user_site_id']      = $site_id;
        $data_site_info[ 'user_insert_time']  = time();
        $data_site_info[ 'user_is_subscribe'] = 'Y';
        if(CheckIsVietNamVisaCorp($site_id)) {
            VietnamUserSiteInfo::create($data_site_info);
        } else {
            UserSiteInfo::create($data_site_info);
        }
        $data['user_id']                     = $new_id;
        return array("status"  => true,
                     "data"    => $data,
                     "message" => "Save User Success");
    }

}
