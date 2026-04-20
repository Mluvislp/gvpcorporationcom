<?php
return [
    'IP_API_KEY' => env('IP_API_KEY', ''),
    'BIN_CODES_KEY' => env('BIN_CODES_KEY', ''),
    'NUM_VERIFY_KEY' => env('NUM_VERIFY_KEY', ''),
    'NUM_VERIFY_KEY_2' => env('NUM_VERIFY_KEY_2', ''),
    'PAYMENT_FAILS_LIMIT' => 10,
    'MAP_SITE_ID' => array(
        '33' => array (
            'countryCode' => 'KE',
            'siteNumber' => 1
        ),
        '50' => array (
            'countryCode' => 'EG',
            'siteNumber' => 1
        ),
        '94' => array (
            'countryCode' => 'MY',
            'siteNumber' => 1
        ),
        '90' => array (
            'countryCode' => 'AE',
            'siteNumber' => 3
        ),
        '6' => array (
            'countryCode' => 'GX',
            'siteNumber' => ''
        )
    ),
    'IP_XAPI_ACCESS_KEY' => env('IP_XAPI_ACCESS_KEY', ''),
    'BACKOFFICE_DOMAIN' => env('BACKOFFICE_DOMAIN', ''),
    'BACKOFFICE_IP' => env('BACKOFFICE_IP', ''),
    'IS_LOCAL' => env('IS_LOCAL', false),
    'RDP_US_STATE' => ['CA','VA','CO','CT','UT','IA','TN','FL','TX','IN','KY','MD','MN','MT','NE','NH','NJ','OR','DE','RI']
];
?>
