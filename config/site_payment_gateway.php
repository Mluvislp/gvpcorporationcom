<?php

use App\Utils\GatewayKey;

return [
    41 => [
        'site_domain'      => 'azerbaijanimmigration.com',
        'gateway_list'     => [
            GatewayKey::PAYPAL_DIRECT => [
                'environment' => config('app.env') == 'live' ? 'live' : 'test',
                'config' => config('gateway.paypal_sub_account_ovia'),
            ], 
            GatewayKey::AIRWALLEX => [
                'environment' => config('app.env') == 'live' ? 'live' : 'test',
                'config' => config('gateway.airwallex'),
            ],
            GatewayKey::TAZAPAY_CARD => [
                'environment' => config('app.env') == 'live' ? 'live' : 'test',
                'config' => config('gateway.tazapay'),
            ],
            GatewayKey::AMEX => [
                'environment' => config('app.env') == 'live' ? 'live' : 'test',
                'config' => config('gateway.american_express'),
            ],
            GatewayKey::PAYPAL_SMART_BUTTON => [
                'environment' => config('app.env') == 'live' ? 'live' : 'test',
                'config' => config('gateway.paypal_sub_account_ovia'),
            ],
            GatewayKey::PAYPAL_CHECKOUT_SMART_BUTTON => [
                'environment' => config('app.env') == 'live' ? 'live' : 'test',
                'config' => config('gateway.paypal_sub_account_ovia'),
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
                GatewayKey::PAYPAL_DIRECT,
                GatewayKey::AIRWALLEX,
                GatewayKey::AMEX,
                GatewayKey::PAYPAL_SMART_BUTTON,
                GatewayKey::PAYPAL_CHECKOUT_SMART_BUTTON,
                GatewayKey::AIRWALLEX_GOOGLE_PAY,
                GatewayKey::AIRWALLEX_APPLE_PAY,
                GatewayKey::BANK_TRANSFER,
            ]
        ],
        'gateway_list_make_payment' => [
            'default' => [
                GatewayKey::PAYPAL_DIRECT,
                GatewayKey::AIRWALLEX,
                GatewayKey::AMEX,
                GatewayKey::PAYPAL_SMART_BUTTON,
                GatewayKey::PAYPAL_CHECKOUT_SMART_BUTTON,
                GatewayKey::AIRWALLEX_GOOGLE_PAY,
                GatewayKey::AIRWALLEX_APPLE_PAY,
            ],
        ],
    ],
    7  => [
        'site_domain'      => 'cambodiaimmigration.org',
        'gateway_list'     => [
            GatewayKey::PAYPAL_DIRECT => [
                'environment' => config('app.env') == 'live' ? 'live' : 'test',
                'config' => config('gateway.paypal_sub_account_ovia'),
            ], 
            GatewayKey::AIRWALLEX => [
                'environment' => config('app.env') == 'live' ? 'live' : 'test',
                'config' => config('gateway.airwallex'),
            ],
            GatewayKey::AMEX => [
                'environment' => config('app.env') == 'live' ? 'live' : 'test',
                'config' => config('gateway.american_express'),
            ],
            GatewayKey::PAYPAL_SMART_BUTTON => [
                'environment' => config('app.env') == 'live' ? 'live' : 'test',
                'config' => config('gateway.paypal_sub_account_ovia'),
            ],
            GatewayKey::PAYPAL_CHECKOUT_SMART_BUTTON => [
                'environment' => config('app.env') == 'live' ? 'live' : 'test',
                'config' => config('gateway.paypal_sub_account_ovia'),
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
                GatewayKey::PAYPAL_DIRECT,
                GatewayKey::AIRWALLEX,
                GatewayKey::AMEX,
                GatewayKey::PAYPAL_SMART_BUTTON,
                GatewayKey::PAYPAL_CHECKOUT_SMART_BUTTON,
                GatewayKey::AIRWALLEX_GOOGLE_PAY,
                GatewayKey::AIRWALLEX_APPLE_PAY,
                GatewayKey::BANK_TRANSFER,
            ],
        ],
        'gateway_list_make_payment' => [
            'default' => [
                GatewayKey::PAYPAL_DIRECT,
                GatewayKey::AIRWALLEX,
                GatewayKey::AMEX,
                GatewayKey::PAYPAL_SMART_BUTTON,
                GatewayKey::PAYPAL_CHECKOUT_SMART_BUTTON,
                GatewayKey::AIRWALLEX_GOOGLE_PAY,
                GatewayKey::AIRWALLEX_APPLE_PAY,
            ],
        ],
    ],
    98  => [
        'site_domain'      => 'cambodiavisasonline.com',
        'gateway_list'     => [
            GatewayKey::AIRWALLEX => [
                'environment' => config('app.env') == 'live' ? 'live' : 'test',
                'config' => config('gateway.airwallex'),
            ],
            GatewayKey::AMEX => [
                'environment' => config('app.env') == 'live' ? 'live' : 'test',
                'config' => config('gateway.american_express'),
            ],
            GatewayKey::PAYPAL_SMART_BUTTON => [
                'environment' => config('app.env') == 'live' ? 'live' : 'test',
                'config' => config('gateway.paypal_smart_buttons'),
            ],
            GatewayKey::PAYPAL_CHECKOUT_SMART_BUTTON => [
                'environment' => config('app.env') == 'live' ? 'live' : 'test',
                'config' => config('gateway.paypal_smart_buttons'),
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
                GatewayKey::PAYPAL_SMART_BUTTON,
                GatewayKey::PAYPAL_CHECKOUT_SMART_BUTTON,
                GatewayKey::AIRWALLEX_GOOGLE_PAY,
                GatewayKey::AIRWALLEX_APPLE_PAY,
                GatewayKey::BANK_TRANSFER,
            ],
        ],
        'gateway_list_make_payment' => [
            'default' => [
                GatewayKey::AIRWALLEX,
                GatewayKey::AMEX,
                GatewayKey::PAYPAL_SMART_BUTTON,
                GatewayKey::PAYPAL_CHECKOUT_SMART_BUTTON,
                GatewayKey::AIRWALLEX_GOOGLE_PAY,
                GatewayKey::AIRWALLEX_APPLE_PAY,
            ],
        ],
    ],
    82 => [
        'site_domain'      => 'ethiopiaimmigration.org',
        'gateway_list'     => [
            GatewayKey::AIRWALLEX => [
                'environment' => config('app.env') == 'live' ? 'live' : 'test',
                'config' => config('gateway.airwallex'),
            ],
            GatewayKey::AMEX => [
                'environment' => config('app.env') == 'live' ? 'live' : 'test',
                'config' => config('gateway.american_express'),
            ],
            GatewayKey::PAYPAL_SMART_BUTTON => [
                'environment' => config('app.env') == 'live' ? 'live' : 'test',
                'config' => config('gateway.paypal_smart_buttons'),
            ],
            GatewayKey::PAYPAL_CHECKOUT_SMART_BUTTON => [
                'environment' => config('app.env') == 'live' ? 'live' : 'test',
                'config' => config('gateway.paypal_smart_buttons'),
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
                GatewayKey::PAYPAL_SMART_BUTTON,
                GatewayKey::PAYPAL_CHECKOUT_SMART_BUTTON,
                GatewayKey::AIRWALLEX_GOOGLE_PAY,
                GatewayKey::AIRWALLEX_APPLE_PAY,
                GatewayKey::BANK_TRANSFER,
            ],
        ],
        'gateway_list_make_payment' => [
            'default' => [
                GatewayKey::AIRWALLEX,
                GatewayKey::AMEX,
                GatewayKey::PAYPAL_SMART_BUTTON,
                GatewayKey::PAYPAL_CHECKOUT_SMART_BUTTON,
                GatewayKey::AIRWALLEX_GOOGLE_PAY,
                GatewayKey::AIRWALLEX_APPLE_PAY,
            ],
        ],
    ],
    52 => [
        'site_domain'      => 'qatarimmigration.org',
        'gateway_list'     => [
            GatewayKey::AIRWALLEX => [
                'environment' => config('app.env') == 'live' ? 'live' : 'test',
                'config' => config('gateway.airwallex'),
            ],
            GatewayKey::AMEX => [
                'environment' => config('app.env') == 'live' ? 'live' : 'test',
                'config' => config('gateway.american_express'),
            ],
            GatewayKey::PAYPAL_SMART_BUTTON => [
                'environment' => config('app.env') == 'live' ? 'live' : 'test',
                'config' => config('gateway.paypal_smart_buttons'),
            ],
            GatewayKey::PAYPAL_CHECKOUT_SMART_BUTTON => [
                'environment' => config('app.env') == 'live' ? 'live' : 'test',
                'config' => config('gateway.paypal_smart_buttons'),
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
                GatewayKey::PAYPAL_SMART_BUTTON,
                GatewayKey::PAYPAL_CHECKOUT_SMART_BUTTON,
                GatewayKey::AIRWALLEX_GOOGLE_PAY,
                GatewayKey::AIRWALLEX_APPLE_PAY,
                GatewayKey::BANK_TRANSFER,
            ],
            'with_country' => [
                'condition' => ['AU', 'DE', 'CA', 'IT', 'US', 'NZ', 'SG'],
                'list' => [
                    GatewayKey::AIRWALLEX,
                    GatewayKey::AMEX,
                    GatewayKey::AIRWALLEX_GOOGLE_PAY,
                    GatewayKey::AIRWALLEX_APPLE_PAY,
                    GatewayKey::BANK_TRANSFER,
                ],
            ]
        ],
        'gateway_list_make_payment' => [
            'default' => [
                GatewayKey::AIRWALLEX,
                GatewayKey::AMEX,
                GatewayKey::PAYPAL_SMART_BUTTON,
                GatewayKey::PAYPAL_CHECKOUT_SMART_BUTTON,
                GatewayKey::AIRWALLEX_GOOGLE_PAY,
                GatewayKey::AIRWALLEX_APPLE_PAY,
            ],
        ],
    ],
    71 => [
        'site_domain'      => 'rwandaimmigration.org',  
        'gateway_list'     => [
            GatewayKey::AIRWALLEX => [
                'environment' => config('app.env') == 'live' ? 'live' : 'test',
                'config' => config('gateway.airwallex'),
            ],
            GatewayKey::AMEX => [
                'environment' => config('app.env') == 'live' ? 'live' : 'test',
                'config' => config('gateway.american_express'),
            ],
            GatewayKey::PAYPAL_SMART_BUTTON => [
                'environment' => config('app.env') == 'live' ? 'live' : 'test',
                'config' => config('gateway.paypal_smart_buttons'),
            ],
            GatewayKey::PAYPAL_CHECKOUT_SMART_BUTTON => [
                'environment' => config('app.env') == 'live' ? 'live' : 'test',
                'config' => config('gateway.paypal_smart_buttons'),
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
                GatewayKey::PAYPAL_SMART_BUTTON,
                GatewayKey::PAYPAL_CHECKOUT_SMART_BUTTON,
                GatewayKey::AIRWALLEX_GOOGLE_PAY,
                GatewayKey::AIRWALLEX_APPLE_PAY,
                GatewayKey::BANK_TRANSFER,
            ],
        ],
        'gateway_list_make_payment' => [
            'default' => [
                GatewayKey::AIRWALLEX,
                GatewayKey::AMEX,
                GatewayKey::PAYPAL_SMART_BUTTON,
                GatewayKey::PAYPAL_CHECKOUT_SMART_BUTTON,
                GatewayKey::AIRWALLEX_GOOGLE_PAY,
                GatewayKey::AIRWALLEX_APPLE_PAY,
            ],
        ],    
    ],
    113 => [
        'site_domain'      => 'rwanda-immigration.org',
        'gateway_list'     => [
            GatewayKey::AIRWALLEX => [
                'environment' => config('app.env') == 'live' ? 'live' : 'test',
                'config' => config('gateway.airwallex'),
            ],
            GatewayKey::AMEX => [
                'environment' => config('app.env') == 'live' ? 'live' : 'test',
                'config' => config('gateway.american_express'),
            ],
            GatewayKey::PAYPAL_SMART_BUTTON => [
                'environment' => config('app.env') == 'live' ? 'live' : 'test',
                'config' => config('gateway.paypal_smart_buttons'),
            ],
            GatewayKey::PAYPAL_CHECKOUT_SMART_BUTTON => [
                'environment' => config('app.env') == 'live' ? 'live' : 'test',
                'config' => config('gateway.paypal_smart_buttons'),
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
                GatewayKey::PAYPAL_SMART_BUTTON,
                GatewayKey::PAYPAL_CHECKOUT_SMART_BUTTON,
                GatewayKey::AIRWALLEX_GOOGLE_PAY,
                GatewayKey::AIRWALLEX_APPLE_PAY,
                GatewayKey::BANK_TRANSFER,
            ],
        ],
        'gateway_list_make_payment' => [
            'default' => [
                GatewayKey::AIRWALLEX,
                GatewayKey::AMEX,
                GatewayKey::PAYPAL_SMART_BUTTON,
                GatewayKey::PAYPAL_CHECKOUT_SMART_BUTTON,
                GatewayKey::AIRWALLEX_GOOGLE_PAY,
                GatewayKey::AIRWALLEX_APPLE_PAY,
            ],
        ],
    ],
    55 => [
        'site_domain'      => 'ugandaimmigration.org',
        'gateway_list'     => [
            GatewayKey::PAYPAL_DIRECT => [
                'environment' => config('gateway.paypal_test_env_account.environment') == 'live' ? 'live' : 'test',
                'config' => config('gateway.paypal_test_env_account'),
            ],
            GatewayKey::AIRWALLEX => [
                'environment' => config('app.env') == 'live' ? 'live' : 'test',
                'config' => config('gateway.airwallex'),
            ],
            GatewayKey::AMEX => [
                'environment' => config('app.env') == 'live' ? 'live' : 'test',
                'config' => config('gateway.american_express'),
            ],
            GatewayKey::PAYPAL_SMART_BUTTON => [
                'environment' => config('gateway.paypal_test_env_account.environment') == 'live' ? 'live' : 'test',
                'config' => config('gateway.paypal_test_env_account'),
            ],
            GatewayKey::PAYPAL_CHECKOUT_SMART_BUTTON => [
                'environment' => config('gateway.paypal_test_env_account.environment') == 'live' ? 'live' : 'test',
                'config' => config('gateway.paypal_test_env_account'),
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
                GatewayKey::PAYPAL_DIRECT,
                GatewayKey::AIRWALLEX,
                GatewayKey::AMEX,
                GatewayKey::PAYPAL_SMART_BUTTON,
                GatewayKey::PAYPAL_CHECKOUT_SMART_BUTTON,
                GatewayKey::AIRWALLEX_GOOGLE_PAY,
                GatewayKey::AIRWALLEX_APPLE_PAY,
                GatewayKey::BANK_TRANSFER,
            ],
        ],
        'gateway_list_make_payment' => [
            'default' => [
                GatewayKey::PAYPAL_DIRECT,
                GatewayKey::AIRWALLEX,
                GatewayKey::AMEX,
                GatewayKey::PAYPAL_SMART_BUTTON,
                GatewayKey::PAYPAL_CHECKOUT_SMART_BUTTON,
                GatewayKey::AIRWALLEX_GOOGLE_PAY,
                GatewayKey::AIRWALLEX_APPLE_PAY,
            ],
        ],
    ],
    49 => [
        'site_domain'      => 'indianimmigration.org',
        'gateway_list'     => [
            GatewayKey::PAYPAL_DIRECT => [
                'environment' => config('app.env') == 'live' ? 'live' : 'test',
                'config' => config('gateway.paypal_sub_account_ovia'),
            ], 
            GatewayKey::AIRWALLEX => [
                'environment' => config('app.env') == 'live' ? 'live' : 'test',
                'config' => config('gateway.airwallex'),
            ],
            GatewayKey::TAZAPAY_CARD => [
                'environment' => config('app.env') == 'live' ? 'live' : 'test',
                'config' => config('gateway.tazapay'),
            ],
            GatewayKey::AMEX => [
                'environment' => config('app.env') == 'live' ? 'live' : 'test',
                'config' => config('gateway.american_express'),
            ],
            GatewayKey::PAYPAL_SMART_BUTTON => [
                'environment' => config('app.env') == 'live' ? 'live' : 'test',
                'config' => config('gateway.paypal_sub_account_ovia'),
            ],
            GatewayKey::PAYPAL_CHECKOUT_SMART_BUTTON => [
                'environment' => config('app.env') == 'live' ? 'live' : 'test',
                'config' => config('gateway.paypal_sub_account_ovia'),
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
                GatewayKey::PAYPAL_DIRECT,
                GatewayKey::AIRWALLEX,
                GatewayKey::AMEX,
                GatewayKey::PAYPAL_SMART_BUTTON,
                GatewayKey::PAYPAL_CHECKOUT_SMART_BUTTON,
                GatewayKey::AIRWALLEX_GOOGLE_PAY,
                GatewayKey::AIRWALLEX_APPLE_PAY,
                GatewayKey::BANK_TRANSFER,
            ],
            'with_country' => [
                'condition' => ['AU', 'DE', 'CA', 'IT', 'US', 'NZ', 'SG'],
                'list' => [
                    GatewayKey::AIRWALLEX,
                    GatewayKey::AMEX,
                    GatewayKey::AIRWALLEX_GOOGLE_PAY,
                    GatewayKey::AIRWALLEX_APPLE_PAY,
                    GatewayKey::BANK_TRANSFER,
                ],
            ]
        ],
        'gateway_list_make_payment' => [
            'default' => [
                GatewayKey::PAYPAL_DIRECT,
                GatewayKey::AIRWALLEX,
                GatewayKey::AMEX,
                GatewayKey::PAYPAL_SMART_BUTTON,
                GatewayKey::PAYPAL_CHECKOUT_SMART_BUTTON,
                GatewayKey::AIRWALLEX_GOOGLE_PAY,
                GatewayKey::AIRWALLEX_APPLE_PAY,
            ],
        ],
    ],
    50 => [
        'site_domain'      => 'egyptimmigration.org',   
        'gateway_list'     => [
            GatewayKey::AIRWALLEX => [
                'environment' => config('app.env') == 'live' ? 'live' : 'test',
                'config' => config('gateway.airwallex'),
            ],
            GatewayKey::AMEX => [
                'environment' => config('app.env') == 'live' ? 'live' : 'test',
                'config' => config('gateway.american_express'),
            ],
            GatewayKey::PAYPAL_SMART_BUTTON => [
                'environment' => config('app.env') == 'live' ? 'live' : 'test',
                'config' => config('gateway.paypal_smart_buttons'),
            ],
            GatewayKey::PAYPAL_CHECKOUT_SMART_BUTTON => [
                'environment' => config('app.env') == 'live' ? 'live' : 'test',
                'config' => config('gateway.paypal_smart_buttons'),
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
                GatewayKey::PAYPAL_SMART_BUTTON,
                GatewayKey::PAYPAL_CHECKOUT_SMART_BUTTON,
                GatewayKey::AIRWALLEX_GOOGLE_PAY,
                GatewayKey::AIRWALLEX_APPLE_PAY,
                GatewayKey::BANK_TRANSFER,
            ],
        ],
        'gateway_list_make_payment' => [
            'default' => [
                GatewayKey::AIRWALLEX,
                GatewayKey::AMEX,
                GatewayKey::PAYPAL_SMART_BUTTON,
                GatewayKey::PAYPAL_CHECKOUT_SMART_BUTTON,
                GatewayKey::AIRWALLEX_GOOGLE_PAY,
                GatewayKey::AIRWALLEX_APPLE_PAY,
            ],
        ],
    ],
    33 => [
        'site_domain'      => 'kenyaimmigration.org',
        'gateway_list'     => [
            GatewayKey::PAYPAL_DIRECT => [
                'environment' => config('app.env') == 'live' ? 'live' : 'test',
                'config' => config('gateway.paypal_sub_account_ovia'),
            ], 
            GatewayKey::AIRWALLEX => [
                'environment' => config('app.env') == 'live' ? 'live' : 'test',
                'config' => config('gateway.airwallex'),
            ],
            GatewayKey::TAZAPAY_CARD => [
                'environment' => config('app.env') == 'live' ? 'live' : 'test',
                'config' => config('gateway.tazapay'),
            ],
            GatewayKey::AMEX => [
                'environment' => config('app.env') == 'live' ? 'live' : 'test',
                'config' => config('gateway.american_express'),
            ],
            GatewayKey::PAYPAL_SMART_BUTTON => [
                'environment' => config('app.env') == 'live' ? 'live' : 'test',
                'config' => config('gateway.paypal_sub_account_ovia'),
            ],
            GatewayKey::PAYPAL_CHECKOUT_SMART_BUTTON => [
                'environment' => config('app.env') == 'live' ? 'live' : 'test',
                'config' => config('gateway.paypal_sub_account_ovia'),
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
                GatewayKey::PAYPAL_DIRECT,
                GatewayKey::AIRWALLEX,
                GatewayKey::AMEX,
                GatewayKey::PAYPAL_SMART_BUTTON,
                GatewayKey::PAYPAL_CHECKOUT_SMART_BUTTON,
                GatewayKey::AIRWALLEX_GOOGLE_PAY,
                GatewayKey::AIRWALLEX_APPLE_PAY,
                GatewayKey::BANK_TRANSFER,
            ],
            'have_insurance' => [
                'list' => [
                   GatewayKey::PAYPAL_DIRECT,
                    GatewayKey::PAYPAL_SMART_BUTTON,
                    GatewayKey::TAZAPAY_CARD,
                    GatewayKey::AMEX,
                    GatewayKey::PAYPAL_CHECKOUT_SMART_BUTTON,
                    GatewayKey::BANK_TRANSFER,
                ]
            ]
        ],
        'gateway_list_make_payment' => [
            'default' => [
               GatewayKey::PAYPAL_DIRECT,
                GatewayKey::AIRWALLEX,
                GatewayKey::AMEX,
                GatewayKey::PAYPAL_SMART_BUTTON,
                GatewayKey::PAYPAL_CHECKOUT_SMART_BUTTON,
                GatewayKey::AIRWALLEX_GOOGLE_PAY,
                GatewayKey::AIRWALLEX_APPLE_PAY,
            ],
        ],
    ],
    10 => [
        'site_domain'      => 'srilankaimmigration.org',
        'gateway_list'     => [
            // GatewayKey::PAYPAL_DIRECT => [
            //     'environment' => config('app.env') == 'live' ? 'live' : 'test',
            //     'config' => config('gateway.paypal_sub_account_ovia'),
            // ], 
            GatewayKey::AIRWALLEX => [
                'environment' => config('app.env') == 'live' ? 'live' : 'test',
                'config' => config('gateway.airwallex'),
            ],
            GatewayKey::TAZAPAY_CARD => [
                'environment' => config('app.env') == 'live' ? 'live' : 'test',
                'config' => config('gateway.tazapay'),
            ],
            GatewayKey::AMEX => [
                'environment' => config('app.env') == 'live' ? 'live' : 'test',
                'config' => config('gateway.american_express'),
            ],
            GatewayKey::PAYPAL_SMART_BUTTON => [
                'environment' => config('app.env') == 'live' ? 'live' : 'test',
                'config' => config('gateway.paypal_smart_buttons'),
            ],
            GatewayKey::PAYPAL_CHECKOUT_SMART_BUTTON => [
                'environment' => config('app.env') == 'live' ? 'live' : 'test',
                'config' => config('gateway.paypal_smart_buttons'),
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
                GatewayKey::PAYPAL_SMART_BUTTON,
                GatewayKey::PAYPAL_CHECKOUT_SMART_BUTTON,
                GatewayKey::AIRWALLEX_GOOGLE_PAY,
                GatewayKey::AIRWALLEX_APPLE_PAY,
                GatewayKey::BANK_TRANSFER,
            ],
            'with_country' => [
                'condition' => ['AU', 'DE', 'CA', 'IT', 'US', 'NZ', 'SG'],
                'list' => [
                    GatewayKey::AIRWALLEX,
                    GatewayKey::AMEX,
                    GatewayKey::AIRWALLEX_GOOGLE_PAY,
                    GatewayKey::AIRWALLEX_APPLE_PAY,
                    GatewayKey::BANK_TRANSFER,
                ],
            ],
            'have_insurance' => [
                'list' => [
                    //GatewayKey::PAYPAL_DIRECT,
                    GatewayKey::PAYPAL_SMART_BUTTON,
                    GatewayKey::TAZAPAY_CARD,
                    GatewayKey::AMEX,
                    GatewayKey::PAYPAL_CHECKOUT_SMART_BUTTON,
                    GatewayKey::BANK_TRANSFER,
                ]
            ]
        ],
        'gateway_list_make_payment' => [
            'default' => [
                GatewayKey::AIRWALLEX,
                GatewayKey::AMEX,
                GatewayKey::PAYPAL_SMART_BUTTON,
                GatewayKey::PAYPAL_CHECKOUT_SMART_BUTTON,
                GatewayKey::AIRWALLEX_GOOGLE_PAY,
                GatewayKey::AIRWALLEX_APPLE_PAY,
            ],
        ],
    ],
    51 => [
        'site_domain'      => 'kuwaitimmigration.org',
        'gateway_list'     => [
            GatewayKey::AIRWALLEX => [
                'environment' => config('app.env') == 'live' ? 'live' : 'test',
                'config' => config('gateway.airwallex'),
            ],
            GatewayKey::AMEX => [
                'environment' => config('app.env') == 'live' ? 'live' : 'test',
                'config' => config('gateway.american_express'),
            ],
            GatewayKey::PAYPAL_SMART_BUTTON => [
                'environment' => config('app.env') == 'live' ? 'live' : 'test',
                'config' => config('gateway.paypal_smart_buttons'),
            ],
            GatewayKey::PAYPAL_CHECKOUT_SMART_BUTTON => [
                'environment' => config('app.env') == 'live' ? 'live' : 'test',
                'config' => config('gateway.paypal_smart_buttons'),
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
                GatewayKey::PAYPAL_SMART_BUTTON,
                GatewayKey::PAYPAL_CHECKOUT_SMART_BUTTON,
                GatewayKey::AIRWALLEX_GOOGLE_PAY,
                GatewayKey::AIRWALLEX_APPLE_PAY,
                GatewayKey::BANK_TRANSFER,
            ],
        ],
        'gateway_list_make_payment' => [
            'default' => [
                GatewayKey::AIRWALLEX,
                GatewayKey::AMEX,
                GatewayKey::PAYPAL_SMART_BUTTON,
                GatewayKey::PAYPAL_CHECKOUT_SMART_BUTTON,
                GatewayKey::AIRWALLEX_GOOGLE_PAY,
                GatewayKey::AIRWALLEX_APPLE_PAY,
            ],
        ],
    ],
    76 => [
        'site_domain'      => 'laoevisa.org',
        'gateway_list'     => [
            GatewayKey::AIRWALLEX => [
                'environment' => config('app.env') == 'live' ? 'live' : 'test',
                'config' => config('gateway.airwallex'),
            ],
            GatewayKey::AMEX => [
                'environment' => config('app.env') == 'live' ? 'live' : 'test',
                'config' => config('gateway.american_express'),
            ],
            GatewayKey::PAYPAL_SMART_BUTTON => [
                'environment' => config('app.env') == 'live' ? 'live' : 'test',
                'config' => config('gateway.paypal_smart_buttons'),
            ],
            GatewayKey::PAYPAL_CHECKOUT_SMART_BUTTON => [
                'environment' => config('app.env') == 'live' ? 'live' : 'test',
                'config' => config('gateway.paypal_smart_buttons'),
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
                GatewayKey::PAYPAL_SMART_BUTTON,
                GatewayKey::PAYPAL_CHECKOUT_SMART_BUTTON,
                GatewayKey::AIRWALLEX_GOOGLE_PAY,
                GatewayKey::AIRWALLEX_APPLE_PAY,
                GatewayKey::BANK_TRANSFER,
            ],
        ],
        'gateway_list_make_payment' => [
            'default' => [
                GatewayKey::AIRWALLEX,
                GatewayKey::AMEX,
                GatewayKey::PAYPAL_SMART_BUTTON,
                GatewayKey::PAYPAL_CHECKOUT_SMART_BUTTON,
                GatewayKey::AIRWALLEX_GOOGLE_PAY,
                GatewayKey::AIRWALLEX_APPLE_PAY,
            ],
        ],
    ],
    85 => [
        'site_domain'      => 'saudiarabiaimmigration.org',
        'gateway_list'     => [
            GatewayKey::PAYPAL_DIRECT => [
                'environment' => config('app.env') == 'live' ? 'live' : 'test',
                'config' => config('gateway.paypal_sub_account_ovia'),
            ], 
            GatewayKey::AIRWALLEX => [
                'environment' => config('app.env') == 'live' ? 'live' : 'test',
                'config' => config('gateway.airwallex'),
            ],
            GatewayKey::AMEX => [
                'environment' => config('app.env') == 'live' ? 'live' : 'test',
                'config' => config('gateway.american_express'),
            ],
            GatewayKey::PAYPAL_SMART_BUTTON => [
                'environment' => config('app.env') == 'live' ? 'live' : 'test',
                'config' => config('gateway.paypal_sub_account_ovia'),
            ],
            GatewayKey::PAYPAL_CHECKOUT_SMART_BUTTON => [
                'environment' => config('app.env') == 'live' ? 'live' : 'test',
                'config' => config('gateway.paypal_sub_account_ovia'),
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
                GatewayKey::PAYPAL_SMART_BUTTON,
                GatewayKey::PAYPAL_CHECKOUT_SMART_BUTTON,
                GatewayKey::AIRWALLEX_GOOGLE_PAY,
                GatewayKey::AIRWALLEX_APPLE_PAY,
                GatewayKey::BANK_TRANSFER,
            ],
            'with_country' => [
                'condition' => ['AU', 'DE', 'CA', 'IT', 'US', 'NZ', 'SG'],
                'list' => [
                    GatewayKey::AIRWALLEX,
                    GatewayKey::AMEX,
                    GatewayKey::AIRWALLEX_GOOGLE_PAY,
                    GatewayKey::AIRWALLEX_APPLE_PAY,
                    GatewayKey::BANK_TRANSFER,
                ],
            ],
            'have_insurance' => [
                'list' => [
                    GatewayKey::PAYPAL_DIRECT,
                    GatewayKey::PAYPAL_SMART_BUTTON,
                    GatewayKey::AMEX,
                    GatewayKey::PAYPAL_CHECKOUT_SMART_BUTTON,
                    GatewayKey::BANK_TRANSFER,
                ]
            ]
        ],
        'gateway_list_make_payment' => [
            'default' => [
                GatewayKey::AIRWALLEX,
                GatewayKey::AMEX,
                GatewayKey::PAYPAL_SMART_BUTTON,
                GatewayKey::PAYPAL_CHECKOUT_SMART_BUTTON,
                GatewayKey::AIRWALLEX_GOOGLE_PAY,
                GatewayKey::AIRWALLEX_APPLE_PAY,
            ],
        ],
    ],
    99 => [
        'site_domain'      => 'indonesiaimmigration.org',
        'gateway_list'     => [
            // GatewayKey::PAYPAL_DIRECT => [
            //     'environment' => config('app.env') == 'live' ? 'live' : 'test',
            //     'config' => config('gateway.paypal_sub_account_ovia'),
            // ], 
            GatewayKey::AIRWALLEX => [
                'environment' => config('app.env') == 'live' ? 'live' : 'test',
                'config' => config('gateway.airwallex'),
            ],
            GatewayKey::WORLDPAY_CARD => [
                'environment' => config('app.env') == 'live' ? 'live' : 'test',
                'config' => config('gateway.worldpay'),
            ],
            GatewayKey::TAZAPAY_CARD => [
                'environment' => config('app.env') == 'live' ? 'live' : 'test',
                'config' => config('gateway.tazapay'),
            ],
            GatewayKey::AMEX => [
                'environment' => config('app.env') == 'live' ? 'live' : 'test',
                'config' => config('gateway.american_express'),
            ],
            GatewayKey::PAYPAL_SMART_BUTTON => [
                'environment' => config('app.env') == 'live' ? 'live' : 'test',
                'config' => config('gateway.paypal_smart_buttons'),
            ],
            GatewayKey::PAYPAL_GOOGLE_PAY => [
                'environment' => config('app.env') == 'live' ? 'live' : 'test',
                'config' => config('gateway.paypal_smart_buttons'),
            ],
            GatewayKey::PAYPAL_APPLE_PAY => [
                'environment' => config('app.env') == 'live' ? 'live' : 'test',
                'config' => config('gateway.paypal_smart_buttons'),
            ],
            GatewayKey::PAYPAL_CHECKOUT_SMART_BUTTON => [
                'environment' => config('app.env') == 'live' ? 'live' : 'test',
                'config' => config('gateway.paypal_smart_buttons'),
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
                GatewayKey::WORLDPAY_CARD,
                GatewayKey::AMEX,
                // GatewayKey::AIRWALLEX_GOOGLE_PAY,
                // GatewayKey::AIRWALLEX_APPLE_PAY,
                GatewayKey::PAYPAL_GOOGLE_PAY,
                GatewayKey::PAYPAL_APPLE_PAY,
                GatewayKey::BANK_TRANSFER,
            ],
            'with_country' => [
                'condition' => ['AU', 'NZ', 'US', 'DE'],
                'list' => [
                    GatewayKey::TAZAPAY_CARD,
                    GatewayKey::AIRWALLEX,
                    GatewayKey::AMEX,
                    // GatewayKey::AIRWALLEX_GOOGLE_PAY,
                    // GatewayKey::AIRWALLEX_APPLE_PAY,
                    GatewayKey::PAYPAL_GOOGLE_PAY,
                    GatewayKey::PAYPAL_APPLE_PAY,
                    GatewayKey::BANK_TRANSFER,
                ],
            ],
            'have_insurance' => [
                'list' => [
                    //GatewayKey::PAYPAL_DIRECT,
                    GatewayKey::PAYPAL_SMART_BUTTON,
                    GatewayKey::TAZAPAY_CARD,
                    GatewayKey::AMEX,
                    GatewayKey::PAYPAL_CHECKOUT_SMART_BUTTON,
                    GatewayKey::PAYPAL_GOOGLE_PAY,
                    GatewayKey::PAYPAL_APPLE_PAY,
                    GatewayKey::BANK_TRANSFER,
                ]
            ]
        ],
        'gateway_list_make_payment' => [
            'default' => [
                GatewayKey::AIRWALLEX,
                GatewayKey::WORLDPAY_CARD,
                GatewayKey::AMEX,
                GatewayKey::PAYPAL_SMART_BUTTON,
                GatewayKey::PAYPAL_CHECKOUT_SMART_BUTTON,
                // GatewayKey::AIRWALLEX_GOOGLE_PAY,
                // GatewayKey::AIRWALLEX_APPLE_PAY,
                GatewayKey::PAYPAL_GOOGLE_PAY,
                GatewayKey::PAYPAL_APPLE_PAY,
            ],
            'with_country' => [
                'condition' => ['AU', 'NZ', 'US', 'DE'],
                'list' => [
                    GatewayKey::TAZAPAY_CARD,
                    GatewayKey::AIRWALLEX,
                    GatewayKey::AMEX,
                    GatewayKey::PAYPAL_SMART_BUTTON,
                    GatewayKey::PAYPAL_CHECKOUT_SMART_BUTTON,
                    // GatewayKey::AIRWALLEX_GOOGLE_PAY,
                    // GatewayKey::AIRWALLEX_APPLE_PAY,
                    GatewayKey::PAYPAL_GOOGLE_PAY,
                    GatewayKey::PAYPAL_APPLE_PAY,
                ],
            ]
        ],
    ],
    100 => [
        'site_domain'      => 'bahrainimmigration.org',
        'gateway_list'     => [
            GatewayKey::AIRWALLEX => [
                'environment' => config('app.env') == 'live' ? 'live' : 'test',
                'config' => config('gateway.airwallex'),
            ],
            GatewayKey::AMEX => [
                'environment' => config('app.env') == 'live' ? 'live' : 'test',
                'config' => config('gateway.american_express'),
            ],
            GatewayKey::PAYPAL_SMART_BUTTON => [
                'environment' => config('app.env') == 'live' ? 'live' : 'test',
                'config' => config('gateway.paypal_smart_buttons'),
            ],
            GatewayKey::PAYPAL_CHECKOUT_SMART_BUTTON => [
                'environment' => config('app.env') == 'live' ? 'live' : 'test',
                'config' => config('gateway.paypal_smart_buttons'),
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
                GatewayKey::PAYPAL_SMART_BUTTON,
                GatewayKey::PAYPAL_CHECKOUT_SMART_BUTTON,
                GatewayKey::AIRWALLEX_GOOGLE_PAY,
                GatewayKey::AIRWALLEX_APPLE_PAY,
                GatewayKey::BANK_TRANSFER,
            ],
        ],
        'gateway_list_make_payment' => [
            'default' => [
                GatewayKey::AIRWALLEX,
                GatewayKey::AMEX,
                GatewayKey::PAYPAL_SMART_BUTTON,
                GatewayKey::PAYPAL_CHECKOUT_SMART_BUTTON,
                GatewayKey::AIRWALLEX_GOOGLE_PAY,
                GatewayKey::AIRWALLEX_APPLE_PAY,
            ],
        ],
    ],
];
?>
