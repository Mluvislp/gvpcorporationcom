<?php

namespace App\Libraries;
class My
{
    public function formatID($idType, $insertTime, $id, $siteID, $suffix = '')
    {
        $site_number = config('constants.MAP_SITE_ID')[$siteID]['siteNumber'];
        $insertYear  = date('Y', $insertTime);
        $y           = substr($insertYear, strlen($insertYear) - 1);

        return $site_number . sprintf("%s%s%04d%s", $idType, $y, $id, $suffix);
    }

    // Format Payment ID
    public function formatPaymentID($insertTime, $id, $siteID, $timezone)
    {
        $idType = 3;

        return $this->formatID($idType, $this->localTime($insertTime, $timezone), $id, $siteID);
    }

    public function formatInsuranceID($insertTime, $id, $siteID, $timezone)
    {
        $idType = 8;

        return $this->formatID($idType, $this->localTime($insertTime, $timezone), $id, $siteID);
    }

    // Format New Payment ID
    public function formatNewPaymentID($insertTime, $id, $siteID, $timezone, $suffix = 'GX')
    {
        $idType = 3;

        switch ($siteID) {
            case 33 :
                $idType = 3;
                break;
            default:
                break;
        }

        $insertYear = date('Y', $this->localTime($insertTime, $timezone));
        $y          = substr($insertYear, strlen($insertYear) - 1);

        return $suffix . sprintf("%s%s%04d%s", $idType, $y, $id, '');
    }

    //convert WS time to local site time
    public function localTime($time, $timeZone)
    {
        return $time + $timeZone;
    }

    function getIdFromFormatID($formattedId, $hasSub = false)
    {
        if (intval($formattedId) != 0) {
            if ($hasSub && strlen($formattedId) > 6) {
                return intval(substr($formattedId, 3));
            } else {
                if (strlen($formattedId) > 5) {
                    return intval(substr($formattedId, 2));
                }
            }

            return $formattedId;
        } else {
            if ($hasSub && strlen($formattedId) > 8) {
                return intval(substr($formattedId, 5));
            } else {
                if (strlen($formattedId) > 7) {
                    return intval(substr($formattedId, 4));
                }
            }

            return $formattedId;
        }
    }

    public function userIpInfo($ip)
    {
        $curl = curl_init();
        curl_setopt_array($curl, array (
            CURLOPT_URL            => "https://ipxapi.com/api/ip?ip=$ip",
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING       => "",
            CURLOPT_MAXREDIRS      => 10,
            CURLOPT_TIMEOUT        => 30,
            CURLOPT_HTTP_VERSION   => CURL_HTTP_VERSION_1_1,
            CURLOPT_HTTPHEADER     => array (
                "Accept: application/json",
                "Authorization: Bearer " . config('constants.IP_XAPI_ACCESS_KEY'),
                "Content-Type: application/json",
                "cache-control: no-cache"
            ),
        )
        );
        $response = curl_exec($curl);
        curl_close($curl);

        return $response;
    }
}
