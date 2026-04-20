<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <link rel="icon" type="image/svg+xml" href="/vite.svg" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta name="description" content="Payment step 3" />
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link
        href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;700&display=swap"
        rel="stylesheet"
    />
    <title>@yield('site_title', 'GVC')</title>

    <link rel="shortcut icon" href="@yield('fav_icon', '')" >

    <meta name="keywords" content="@yield('site_meta_keywords')" />
    <meta name="description" content="@yield('site_meta_description')" />

    <script src="{{URL::asset('assets/frontend/js/jquery.min.js') }}"></script>
    <script src="{{URL::asset('assets/shared/js/jquery-ui-1.12.1.min.js') }}"></script>

    <link href="{{ asset('css/app.css?v=1') }}" rel="stylesheet">

    <meta name="csrf-token" content="{{ csrf_token() }}" />
    @php
    if(in_array(config('generate.site_environment'), ['sandbox','local'])) {
        $isCallGTM = false;
    } else {
        $isCallGTM = true;
    }
    @endphp
    @if($isCallGTM)
    <!-- Google Tag Manager -->
        <script>
            (function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':
                new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],
                j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src=
                '{{$configData['gtm_url']}}/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);
            })(window,document,'script','dataLayer','GTM-{{$configData['gtm']}}');
        </script>
        <!-- End Google Tag Manager -->
    @else
        <script>dataLayer = [];</script>
    @endif
    <style>
        body #orderSummaryWrap #popupContent span {
            font-size:13px !important;
        }
        input::-webkit-outer-spin-button,
        input::-webkit-inner-spin-button {
            -webkit-appearance: none;
            margin: 0;
        }
        input[type=number] {
            -moz-appearance: textfield;
        }
        .hover-step:hover svg path  {
            fill: {{$configData['color_code']['main_color']}};
        }
    </style>
</head>
<body>
    @if($isCallGTM)
        <!-- Google Tag Manager (noscript) -->
        <noscript>
            <iframe src="{{$configData['gtm_url']}}/ns.html?id=GTM-{{$configData['gtm']}}" height="0" width="0" style="display:none;visibility:hidden">
            </iframe>
        </noscript>
        <!-- End Google Tag Manager (noscript) -->
    @else
        <script>dataLayer = [];</script>
    @endif
    @include('payment.partials.loading_bar')
    @include('payment.partials.header')
    @yield('content')
</body>
</html>
<script>
    window.dataLayer = window.dataLayer || [];
    function gtag(){dataLayer.push(arguments)};
    gtag('js', new Date());
    gtag('set', 'linker', {'domains': ['https://www.gvpcorporation.com'], 'decorate_forms': true});
    gtag('config', 'G-{{$configData['tag_id']}}');
</script>
<script>
    gtag('set', 'url_passthrough', true);
    let consent_obj_default = {
        analytics_storage:  '{{$configData['user_consent']['analytics_storage']}}',
        ad_storage:         '{{$configData['user_consent']['ad_storage']}}',
        ad_user_data:       '{{$configData['user_consent']['ad_user_data']}}',
        ad_personalization: '{{$configData['user_consent']['ad_personalization']}}',
        wait_for_update: 2000
    };
    gtag("consent", "default", consent_obj_default);
    dataLayer.push({
        'event': 'default_consent'
    });
</script>
<script>
    let dataLayerGeneral = {
        'client_id': '{{$configData['user_ga_client_id']}}',
        'dynx_userIp': '{{$_SERVER['REMOTE_ADDR']}}',
        'dynx_userID': '{{$user_id}}',
        'email': '{{$user_email}}',
        'phone_number': '{{$user_telapi_international_format}}'
    };

    dataLayerGeneral.rdp_status = {{ $rdp_status ? 'true' : 'false'}};
    dataLayerGeneral.region_traffic = '{{$region_traffic}}';
    @if($siteId == 49 || $siteId == 85 || $siteId == 81 || $siteId == 76 || $siteId == 33 || $siteId == 99 || $siteId == 100 || $siteId == 113 || $siteId == 101 || $siteId == 87 
        || $siteId == 52 || $siteId == 111 || $siteId == 106 || $siteId == 105 || $siteId == 109 || $siteId == 114 || $siteId == 110 || $siteId == 116 || $siteId == 118
        || $siteId == 119)
        dataLayerGeneral.rdp_status = {{ $rdp_status ? 'true' : 'false'}};
        dataLayerGeneral.region_traffic = '{{$region_traffic}}';
    @endif
    
    dataLayer.push(dataLayerGeneral);
</script>