<?php
return [
    'site_environment'       => env('GVCGL_ENVIRONMENT', 'local'),
    'site_dev_email'         =>  [
        'haidang@mobcec.com'
    ],
    'site_error_group_email' => [
        'technical-error@gvpcorporation.com',
        'haidang@mobcec.com'
    ],
    'admin_email' => [
        'thamle.pix@gmail.com',
        'linhvi@bin.com.vn',
        'thamle@bin.com.vn',
        'duyduc@bin.com.vn'
    ],
    'tester_email' => [
        'phuongdinhfail@yopmail.com',
        'haidangfail@yopmail.com'
    ],
    'system_email' => [
        'visa'        => env('ADMIN_VISA_EMAIL', 'visa@gvpcorporation.com'),
        'contact'     => 'contact@gvpcorporation.com',
        'noreply'     => 'noreply@gvpcorporation.com',
        'branch_name' => 'GVP Corporation Group'
    ],
    'type_payment' => [
        'apply'        => 'ApplyVisa',
        'make_payment' => 'MakePayment',
    ],
    'type_transaction' => [
        'apply'        => 'order',
        'make_payment' => 'payment',
    ],
    'gateway'      => [
        'active' => 'Y',
    ],
    'order'        => [
        'viewed' => 'N',
    ],
    'hidden_country' => [
        'SD',
        'SS',
        'MM',
        'CF'
    ],
    'type_id' => [
        'insights' => 1,
        'services' => 2,
        'information' => 7,
        'our_framework' => 9
    ],
    'visa_communication_channel' => [
        'TYPE_TEXT' => 'Text',
        'TYPE_OTHER' => 'Other',
        'TYPE_PHONE' => 'Phone'
    ],
    'site_id' => 96,
    'programmable_search_engine_cx_key' => '67c5b592ef6ae4cb4',
    'recaptcha_site_key' => env('RECAPTCHA_API_KEY', ''),
    'captcha_project_id' => env('CAPCHA_PROJECT_ID', ''),
    'recaptcha_sitekey_enterprise' => env('RECAPTCHA_SITEKEY_ENTERPRISE', ''),
    'NumVerifyKey' => env('NUMVERIFYKEY', ''),
    'NumVerifyKey_2' => env('NUMVERIFYKEY_2', ''),
    'UserAgentKey' => env('USER_AGENT_KEY', ''),
    'IpApiKey' => env('IP_API_KEY', ''),
    'style_pdf' => '<style>@page{size: portrait;margin:80px 0 150px 0;margin-header:0;margin-footer:0;odd-header-name:html_myHTMLHeader;even-header-name:html_myHTMLHeader;odd-footer-name:html_myHTMLFooter;even-footer-name:html_myHTMLFooter;marks:none;}.paging{page-break-before:always}br.paging{page-break-after:always}body{font-family:Roboto,RobotoDraft,Arial,sans-serif;font-size:12px;line-height:1.15}p{margin-bottom:4pt;margin-top:0;display:block}hr{width:100%;height:1px;text-align:center;color:#999;margin-top:8pt;margin-bottom:8pt}a{color:#006;font-style:normal;text-decoration:underline;font-weight:400}ol,ul{text-indent:5mm;margin-bottom:9pt}body,table,td,tr,tfoot,th,p,ul,li,ol,a {font-family: Roboto,RobotoDraft,Arial,sans-serif !important;}body,table,td,tr,tfoot,th,p,ul,li,ol,a {font-family: Roboto,RobotoDraft,Arial,sans-serif;}</style>',
    'time_zone' => 7 * 3600,
    'MyCloudFrontURL' => 'https://d253s9ebiwz0fw.cloudfront.net/',
    'MyS3Bucket' => 'gvpcorporationcom',
    'airwallex_webhook_key' => 'YmluY29ycDIwMjQ=',
    'api_uaeimmigration_org_public_key' => env('API_UAEIMMIGRATION_ORG_PUBLIC_KEY', ''),
    'api_python_url' => [
        'apply' => 'https://api2.gvpcorporation.com/api/v1/apply/hook-update',
        'make-payment' => 'https://api2.gvpcorporation.com/api/v1/make-payment/hook-update',
    ],
    'api_python_url_sandbox' => [
        'apply' => 'https://backoffice-test.gvpcorporation.com/api/v1/apply/hook-update',
        'make-payment' => 'https://backoffice-test.gvpcorporation.com/api/v1/make-payment/hook-update',
    ],
];
