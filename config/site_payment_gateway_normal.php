<?php

use App\Utils\GatewayKey;

return [
    'gateway_list'     => [
        GatewayKey::AIRWALLEX => [
            'environment' => config('app.env') == 'live' ? 'live' : 'test',
            'config' => config('gateway.airwallex'),
        ],
        GatewayKey::AMEX => [
            'environment' => config('app.env') == 'live' ? 'live' : 'test',
            'config' => config('gateway.american_express'),
        ],
        GatewayKey::AIRWALLEX_GOOGLE_PAY => [
            'environment' => config('app.env') == 'live' ? 'live' : 'test',
            'config' => config('gateway.airwallex'),
        ],
        GatewayKey::AIRWALLEX_APPLE_PAY => [
            'environment' => config('app.env') == 'live' ? 'live' : 'test',
            'config' => config('gateway.airwallex'),
        ],
        GatewayKey::BANK_TRANSFER => [],
    ],
    'gateway_list_apply' => [
        'default' => [
            GatewayKey::AIRWALLEX,
            GatewayKey::AMEX,
            GatewayKey::AIRWALLEX_GOOGLE_PAY,
            GatewayKey::AIRWALLEX_APPLE_PAY,
            GatewayKey::BANK_TRANSFER,
        ],
    ],
    'gateway_list_make_payment' => [
        'default' => [
            GatewayKey::AIRWALLEX,
            GatewayKey::AMEX,
            GatewayKey::AIRWALLEX_GOOGLE_PAY,
            GatewayKey::AIRWALLEX_APPLE_PAY,
        ],
    ],
]
?>
