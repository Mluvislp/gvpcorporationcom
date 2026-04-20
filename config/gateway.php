<?php
    return [
        'paypal_direct'    => [
            'client_id'     => env('PAYPAL_CLIENT_ID'),
            'client_secret' => env('PAYPAL_CLIENT_SECRET'),
            'environment'   => env('PAYPAL_ENVIRONMENT'),
        ],
        'paypal_sub_account_ovia'    => [
            'client_id'     => env('PAYPAL_CLIENT_ID_SUB_ACCOUNT_OVIA'),
            'client_secret' => env('PAYPAL_CLIENT_SECRET_SUB_ACCOUNT_OVIA'),
            'environment'   => env('PAYPAL_ENVIRONMENT_SUB_ACCOUNT_OVIA'),
        ],
        'paypal_sub_account_nexa'    => [
            'client_id'     => env('PAYPAL_CLIENT_ID_SUB_ACCOUNT_NEXA'),
            'client_secret' => env('PAYPAL_CLIENT_SECRET_SUB_ACCOUNT_NEXA'),
            'environment'   => env('PAYPAL_ENVIRONMENT_SUB_ACCOUNT_NEXA'),
        ],
        'paypal_smart_buttons'    => [
            'client_id'     => env('PAYPAL_CLIENT_ID_SMART_BUTTONS'),
            'client_secret' => env('PAYPAL_CLIENT_SECRET_SMART_BUTTONS'),
            'environment'   => env('PAYPAL_ENVIRONMENT_SMART_BUTTONS'),
        ],
        'paypal_test_env_account'    => [
            'client_id'     => env('PAYPAL_CLIENT_ID_TEST_ENV_ACCOUNT'),
            'client_secret' => env('PAYPAL_CLIENT_SECRET_TEST_ENV_ACCOUNT'),
            'environment'   => env('PAYPAL_ENVIRONMENT_TEST_ENV_ACCOUNT'),
        ],
        'paypal_checkout' => [
            'api_user_name'   => env('PAYPAL_API_USER_NAME'),
            'api_password'    => env('PAYPAL_API_PASSWORD'),
            'api_signature'   => env('PAYPAL_API_SIGNATURE'),
            'api_endpoint'    => 'https://api-3t.paypal.com/nvp',
            'api_endpoint_sb' => 'https://api-3t.sandbox.paypal.com/nvp',
            'url'             => 'https://www.sandbox.paypal.com/webscr?cmd=_express-checkout&token=',
            'url_sb'          => 'https://www.paypal.com/cgi-bin/webscr?cmd=_express-checkout&token=',
            'type'            => "Sale",
            'environment'     => env('PAYPAL_ENVIRONMENT'),
        ],
        'american_express' => [
            'merchant_id'  => env('AMEX_MERCHANT_ID'),
            'api_password' => env('AMEX_API_PASSWORD'),
            'environment'  => env('AMEX_ENVIRONMENT'),
            'card_supported' => [
                'amex'
            ]
        ],
        'stripe'           => [
            'secret_key'      => env('STRIPE_SECRET_KEY'),
            'publishable_key' => env('STRIPE_PUBLISHABLE_KEY'),
            'environment'     => env('STRIPE_ENVIRONMENT'),
            'card_supported' => [
                'mastercard',
                'visa',
                'unionpay'
            ]
        ],
        'airwallex'          => [
            'client_id'      => env('AIRWALLEX_CLIENT_ID'),
            'api_key'        => env('AIRWALLEX_API_KEY'),
            'environment'    => env('AIRWALLEX_ENVIRONMENT'),
        ],
        'transaction_limit' => [
            'credit_debit_card5' => [
                'max_amount'     => [
                    'USD' => 5000,
                ],
                'min_amount'     => [
                    'USD' => 0.01,
                ],
            ],
        ],
        'api_currency' => [
            'key' => env('API_KEY_CURRENCY')
        ],
        'currency' => [
            'default'      => 'USD',
            'default_rate' => 1,
            'paypal_currency' => [
                'currency' => "USD",
                'offset_rate' => 1,
            ]
        ],
        'adyen'          => [
            'client_key'      => env('ADYEN_CLIENT_KEY'),
            'api_key'        => env('ADYEN_API_KEY'),
            'environment'    => env('ADYEN_ENVIRONMENT'),
            'merchant_account'    => env('ADYEN_MERCHANT_ACCOUNT'),
            'username_account'    => env('ADYEN_USERNAME_ACCOUNT'),
            'password_account'    => env('ADYEN_PASSWORD_ACCOUNT'),
            'hmac_key'    => env('ADYEN_HMAC_KEY'),
            'url_prefix'    => env('ADYEN_URL_PREFIX' , null),
            'google_merchant_id'    => env('ADYEN_GOOGLE_MERCHANT_ID'),
            'country_accept_billing_info' => ['AR', 'AM', 'AZ', 'AU', 'AT', 'BH', 'BY', 'BE', 'BR', 'BG', 'CA', 'CL', 'CN', 'CO', 'HR', 'CY', 'CZ', 'DK', 'EG', 'EE', 'FI', 'FR', 'GE', 'DE', 'GH', 'GI', 'GR', 'GG', 'HK', 'HU', 'IS', 'IN', 'ID', 'IQ', 'IE', 'IM', 'IL', 'IT', 'CI', 'JP', 'JE', 'JO', 'KZ', 'KE', 'KW', 'LV', 'LT', 'LB', 'LU', 'MY', 'MT', 'MX', 'MD', 'MA', 'MZ', 'NL', 'NZ', 'NG', 'NO', 'OM', 'PK', 'PE', 'PH', 'PL', 'PT', 'PR', 'QA', 'RO', 'SA', 'SN', 'RS', 'SG', 'SK', 'SI', 'ZA', 'KR', 'ES', 'SE', 'CH', 'TW', 'TZ', 'TH', 'TR', 'UG', 'UA', 'AE', 'GB', 'US', 'VN', 'ZM', 'ZW'],
            'app_return_url' => env('APP_URL'),
        ],
        
        'worldpay'          => [
            'environment'        => env('WORLDPAY_ENVIRONMENT', 'sandbox'),
            'merchant_username'  => env('WORLDPAY_MERCHANT_USERNAME'),
            'merchant_password'  => env('WORLDPAY_MERCHANT_PASSWORD'),
            'checkout_id'        => env('WORLDPAY_CHECKOUT_ID'),
            'merchant_entity'    => env('WORLDPAY_MERCHANT_ENTITY'),
        ],

        'tazapay' => [
            'env'      => env('TAZAPAY_ENV', 'sandbox'),
            'key'      => env('TAZAPAY_KEY'),
            'secret'   => env('TAZAPAY_SECRET'),
            'publishable_key' => env('TAZAPAY_PUBLISHABLE_KEY'),
            'wh_secret'=> env('TAZAPAY_WEBHOOK_SECRET'),
            'base_uri' => env('TAZAPAY_ENV','sandbox') === 'live'? 'https://service.tazapay.com/v3': 'https://service-sandbox.tazapay.com/v3',
            'sdk_js'   => env('TAZAPAY_ENV','sandbox') === 'live'? 'https://js.tazapay.com/v2.0.js': 'https://js-sandbox.tazapay.com/v2.0-sandbox.js',
        ],

        'hitpay' => [
            'api_key'     => env('HITPAY_API_KEY'),
            'salt'        => env('HITPAY_SALT'),
            'environment' => env('HITPAY_ENVIRONMENT', 'sandbox'),

            'api_base_url' => [
                'sandbox' => 'https://api.sandbox.hit-pay.com',
                'live'    => 'https://api.hit-pay.com',
            ],
        ],
    ];
?>
