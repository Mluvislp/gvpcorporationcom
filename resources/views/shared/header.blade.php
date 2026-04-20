<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta http-equiv="Content-Type" content="text/html;charset=UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>{{isset($meta_title) ? $meta_title : ''}}</title>
    <meta name="keywords" content="{{isset($meta_keyword) ? $meta_keyword : ''}}" />
    <meta name="description" content="{{isset($meta_description) ? $meta_description : ''}}" />
    <meta property="og:title" content="{{isset($meta_title) ? $meta_title : ''}}" />
    <meta property="og:description" content="{{isset($meta_description) ? $meta_description : ''}}" />
    <meta property="og:url" content="{{isset($current_url) ? $current_url : ''}}" />
    <meta property="og:site_name" content='{!! getCache('txt_branch_name') !!}' />
    <meta property="og:image" content="{{isset($meta_social_image) ? $meta_social_image : ''}}" />
    <meta property="og:image:secure_url" content="{{isset($meta_social_image) ? $meta_social_image : ''}}" />
    <meta property="og:image:width" content="1920" />
    <meta property="og:image:height" content="879" />
    <meta name="twitter:card" content="summary_large_image" />
    <meta name="twitter:description" content="{{isset($meta_description) ? $meta_description : ''}}" />
    <meta name="twitter:title" content="{{isset($meta_title) ? $meta_title : ''}}" />
    <meta name="twitter:image" content="{{isset($meta_social_image) ? $meta_social_image : ''}}" />
    <link rel="alternate" href="{{isset($current_url) ? $current_url : ''}}" hreflang="x-default" />
    <link rel="canonical" href="{{isset($canonical) ? $canonical : ''}}">
    <?php /*
    @if(in_array($controller_name, ['aboutus', 'contactus']))
        <link href="{{assetS3('assets/frontend/js/swiper/swiper-bundle.min.css')}}" rel="stylesheet">
    @endif
    @if(in_array($controller_name, ['contactus', 'index']))
        <link href="{{assetS3('assets/frontend/js/libs/select2/select2.min.css')}}" rel="stylesheet">
    @endif
    */ ?>
    @if(in_array($controller_name, ['contactus']))
        <link href="{{assetS3('assets/frontend/js/libs/intl-tel-input/intlTelInput.min.css')}}" rel="stylesheet">
    @endif
    <link id="mainCss" href="{{assetS3('assets/frontend/css/output-0-1.css')}}" rel="stylesheet">
    <link href="{{assetS3('assets/frontend/css/more-style.css')}}" rel="stylesheet">
    @if(in_array($controller_name, ['faq']))
        <link href="{{assetS3('assets/frontend/css/gscsearch.css')}}" rel="stylesheet">
    @endif
    <link rel="shortcut icon" href="{{assetS3('favicon.ico')}}" >
    <script type="text/javascript">
        var commands = [];
    </script>
    <script>
        (function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start': new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0], j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src= 'https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f); })(window,document,'script','dataLayer','GTM-PH3G2FFW');
    </script>
</head>
<body>
<noscript> <iframe src="https://www.googletagmanager.com/ns.html?id=GTM-PH3G2FFW" height="0" width="0" style="display:none;visibility:hidden"> </iframe> </noscript>
<style>
    .background_chat_salesforce {
        position: fixed;
        bottom: 0;
        right: 30px;
        width: fit-content;
        z-index: 10;
        {{$isMobile ? 'display:none;' : ''}}
    }
    .background_chat_salesforce img{
        height: 100%;
    }
</style>
<div class="relative z-[2] h-[50px] animate-[dropInTop_1s_200ms_ease_backwards] bg-[#2D405B] pl-4 pr-6 max-sm:h-10">
    <div class="mx-auto flex h-full max-w-[1304px] items-center justify-between text-white">
        <div class="flex">
            <a href="/" target="_self" title="GVP Global" class="flex h-10 items-center justify-center rounded-[20px] bg-[rgba(255,_255,_255,_0.15)] px-5 font-medium max-sm:h-8 max-sm:px-3 max-sm:text-sm">
                GVP Global
            </a>
            <a href="/services" target="_self" title="GVP Services" class="flex h-10 items-center justify-center rounded-[20px] px-5 font-medium text-[#B5C3D8] hover:bg-[rgba(255,_255,_255,_0.15)] max-sm:h-8 max-sm:px-3 max-sm:text-sm">
                GVP Services
            </a>
        </div>
        <div class="flex gap-5">
            <a href="tel:+19493469868" class="flex items-center gap-2 font-medium max-sm:hidden"> <img src="{{assetS3('assets/frontend/images/icon/phone-icon.svg')}}" alt="+1 949 346 9868" title="+1 949 346 9868" width="24" height="24" />+1 949 346 9868 </a>
            {{--<div class="h-5 w-[1px] bg-white opacity-20 max-sm:hidden"></div>
            <a href="/login" class="flex items-center gap-2 font-medium max-sm:hidden">
                <img src="{{assetS3('assets/frontend/images/icon/person-icon.svg')}}" alt="{!! getCache('txt_sign_in') !!}" title="{!! getCache('txt_sign_in') !!}" width="24" height="24" />
                {!! getCache('txt_sign_in') !!}
            </a>
            <div class="h-5 w-[1px] bg-white opacity-20 max-sm:hidden"></div>
            <a href=""><img src="{{assetS3('assets/frontend/images/icon/search-icon.svg')}}" alt="Search" title="Search" width="24" height="24" /></a>--}}
        </div>
    </div>
</div>
<header class="sticky top-0 z-[4] h-[88px] animate-[dropInTop_1s_300ms_ease_backwards] bg-white px-4 shadow-[0_2px_4px_0_rgba(0,0,0,0.10)] max-lg:h-16">
    <div class="mx-auto flex h-full max-w-[1304px] items-center gap-x-52 max-lg:justify-between max-lg:gap-x-0">
        <a href="/" target="_self" title="{!! getCache('txt_branch_name') !!}">
            <img src="{{assetS3('assets/frontend/images/logo/gvp-logo-1.1.svg')}}" alt="{!! getCache('txt_branch_name') !!}" title="{!! getCache('txt_branch_name') !!}" width="153" height="56" class="max-lg:w-[99px]" />
        </a>
        <input type="checkbox" name="" class="peer hidden" id="nav-input-mb" />
        <div class="h-full max-lg:fixed max-lg:left-0 max-lg:top-0 max-lg:z-10 max-lg:w-full max-lg:translate-y-full max-lg:overflow-y-scroll max-lg:bg-[#f5f8fd] max-lg:bg-linear-menu-mb-bg max-lg:px-4 max-lg:pt-3 max-lg:opacity-0 max-lg:transition-all max-lg:duration-500 max-lg:peer-checked:translate-y-0 max-lg:peer-checked:opacity-100">
            <div class="mb-5 flex lg:hidden" style="justify-content:end">
                {{--<a href="/login" class="flex items-center gap-3 font-medium text-[#4A4A4A] lg:hidden">
                    <img src="{{assetS3('assets/frontend/images/icon/person-icon.svg')}}" alt="{!! getCache('txt_sign_in') !!}" title="{!! getCache('txt_sign_in') !!}" width="32" height="32" style="filter: brightness(26%) contrast(67%)" />
                    {!! getCache('txt_sign_in') !!}
                </a>--}}
                <label for="nav-input-mb">
                    <img src="{{assetS3('assets/frontend/images/icon/close-icon.svg')}}" alt="Close" title="Close" width="36" height="36" />
                </label>
            </div>
            <div class="menu-text mb-4 text-xl font-bold leading-[30px] text-[#7E90AA] lg:hidden" style="text-transform:uppercase">
                {!! getCache('txt_menu') !!}
            </div>
            <div class="goback-text mb-4 hidden lg:hidden">
                <div class="flex items-center gap-2 text-xl font-bold leading-[30px] text-[#333]">
                    <img src="{{assetS3('assets/frontend/images/icon/caret-left-icon.svg')}}" alt="{!! getCache('btn_go_back') !!}" title="{!! getCache('btn_go_back') !!}" />
                    {!! getCache('btn_go_back') !!}
                </div>
            </div>
            <div class="h-full max-lg:h-auto">
                <ul id="nav-menu" class="flex h-full items-center text-lg font-medium leading-[26px] text-[#4A4A4A] max-lg:h-auto max-lg:flex-col max-lg:items-start max-lg:rounded-2xl max-lg:bg-white max-lg:p-4">
                    <li class="h-full max-lg:h-auto max-lg:w-full max-lg:py-3">
                        <a href="/about-us" title="About GVP" class="relative flex h-full items-center after:absolute after:bottom-0 after:h-[2px] after:w-0 after:rounded-[4px_4px_0px_0px] after:bg-[linear-gradient(86deg,_#0CF_0%,_#14BE8C_100%)] after:duration-300 after:content-[''] hover:bg-[linear-gradient(86deg,_#0CF_0%,_#14BE8C_100%)] hover:bg-clip-text hover:text-transparent hover:duration-700 hover:after:w-[70%] hover:after:duration-300 lg:px-5">
                            About GVP
                        </a>
                    </li>
                    <li class="group h-full max-lg:h-auto max-lg:w-full max-lg:py-3">
                        <div id="nav-child-1" class="relative flex h-full items-center gap-x-2 after:absolute after:bottom-0 after:h-[2px] after:w-0 after:rounded-[4px_4px_0px_0px] after:bg-[linear-gradient(86deg,_#0CF_0%,_#14BE8C_100%)] after:duration-300 after:content-[''] group-hover:bg-[linear-gradient(86deg,_#0CF_0%,_#14BE8C_100%)] group-hover:bg-clip-text group-hover:text-transparent group-hover:duration-700 group-hover:after:w-[70%] group-hover:after:duration-300 max-lg:justify-between lg:px-5">
                            <a href="/services" target="_self" title="{!! getCache('txt_our_services') !!}">{!! getCache('txt_our_services') !!}</a>
                            <img style="pointer-events: none" src="{{assetS3('assets/frontend/images/icon/caret-down-gradient-icon.svg')}}" class="active max-lg:-rotate-90 group-hover:rotate-[180deg] hidden group-hover:d-block" alt="{!! getCache('txt_select') !!}" title="{!! getCache('txt_select') !!}">
                            <img src="{{assetS3('assets/frontend/images/icon/caret-down-icon.svg')}}" class="max-lg:-rotate-90 group-hover:rotate-[180deg] d-block group-hover:d-none" alt="{!! getCache('txt_select') !!}" title="{!! getCache('txt_select') !!}">
                        </div>
                    </li>
                    <li class="group h-full max-lg:h-auto max-lg:w-full max-lg:py-3">
                        <a href="#" id="nav-child-2" target="_self" title="Our Framework"
                           class="relative flex h-full items-center gap-x-2
                           after:absolute after:bottom-0 after:h-[2px] after:w-0 after:rounded-[4px_4px_0px_0px] after:bg-[linear-gradient(86deg,_#0CF_0%,_#14BE8C_100%)] after:duration-300 after:content-['']
                           group-hover:bg-[linear-gradient(86deg,_#0CF_0%,_#14BE8C_100%)] group-hover:bg-clip-text group-hover:text-transparent group-hover:duration-700 group-hover:after:w-[70%] group-hover:after:duration-300
                           max-lg:justify-between lg:px-5">
                            Our Framework
                            <img loading="lazy" src="{{assetS3('assets/frontend/images/icon/caret-down-gradient-icon.svg')}}" class="active max-lg:-rotate-90 group-hover:rotate-[180deg] hidden group-hover:d-block" alt="{!! getCache('txt_select') !!}" title="{!! getCache('txt_select') !!}">
                            <img loading="lazy" src="{{assetS3('assets/frontend/images/icon/caret-down-icon.svg')}}" class="max-lg:-rotate-90 group-hover:rotate-[180deg] d-block group-hover:d-none" alt="{!! getCache('txt_select') !!}" title="{!! getCache('txt_select') !!}">
                        </a>
                    </li>
                    <li class="h-full max-lg:h-auto max-lg:w-full max-lg:py-3">
                        <a href="/contact-us" title="{!! getCache('txt_contact_us') !!}"
                           class="relative flex h-full items-center
                           after:absolute after:bottom-0 after:h-[2px] after:w-0 after:rounded-[4px_4px_0px_0px] after:bg-[linear-gradient(86deg,_#0CF_0%,_#14BE8C_100%)] after:duration-300 after:content-['']
                           hover:bg-[linear-gradient(86deg,_#0CF_0%,_#14BE8C_100%)] hover:bg-clip-text hover:text-transparent hover:duration-700 hover:after:w-[70%] hover:after:duration-300 lg:px-5">
                            {!! getCache('txt_contact_us') !!}
                        </a>
                    </li>
                </ul>
                <div id="child-menu-2" class="absolute left-0 top-[88px] hidden w-full bg-white px-4 max-lg:relative max-lg:top-0 max-lg:bg-transparent max-lg:px-0">
                    <div class="mx-auto flex max-w-[1304px] gap-x-10 py-[30px] max-lg:flex-col max-lg:p-0">
                        <div class="max-lg:mb-4 flex-shrink-0">
                            <div class="relative max-lg:max-w-[343px] max-md:max-w-full">
                                <img loading="lazy" src="{{assetS3('assets/frontend/images/homepage/our-card.png')}}" alt="Our Framework" title="Our Framework" width="320" height="188" class="block max-lg:hidden" />
                                <img loading="lazy" src="{{assetS3('assets/frontend/images/homepage/our-card-mb.png')}}" alt="Our Framework" title="Our Framework" width="343" height="94" class="hidden max-lg:block max-md:w-full" />
                                <p class="absolute left-0 right-0 top-2/4 -translate-y-2/4 text-center text-[32px] font-bold leading-[48px] text-[#333]">
                                    Our Framework
                                </p>
                            </div>
                        </div>
                        <div class="max-lg:rounded-2xl max-lg:bg-white max-lg:p-4 w-full">
                            <div class="flex max-md:flex-col" style="flex-wrap:wrap;">
                                @foreach($list_article_our_framework as $key => $article_our_framework)
                                    <a href="/our-framework/{{$article_our_framework->article_keyword}}" class="flex items-center gap-x-5 p-5 max-xl:gap-x-3 max-xl:px-0 max-xl:py-3" style="width:{{!$isMobile ? '50%' : '100%'}}">
                                        <img loading="lazy" class="max-md:h-9 max-md:w-9" src="{{$article_our_framework->article_icon}}" alt="{{$article_our_framework->article_name}}" title="{{$article_our_framework->article_name}}" width="48" height="48" />
                                        <div>
                                            <div class="mb-1 bg-blue-linear bg-clip-text text-lg font-medium leading-[26px] text-transparent">
                                                {{$article_our_framework->article_name}}
                                            </div>
                                            <span class="text-body-1 text-[#7E90AA] max-xl:text-base">{{$article_our_framework->article_summary}}</span>
                                        </div>
                                    </a>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>
                <div id="child-menu-1" class="absolute left-0 top-[88px] hidden w-full bg-white px-4 max-lg:relative max-lg:top-0 max-lg:bg-transparent max-lg:px-0">
                    <div class="mx-auto flex max-w-[1304px] gap-x-10 py-[30px] max-lg:flex-col max-lg:p-0">
                        <div class="max-lg:mb-4 flex-shrink-0">
                            <div class="relative max-lg:max-w-[343px] max-md:max-w-full">
                                <img loading="lazy" src="{{assetS3('assets/frontend/images/homepage/our-card.png')}}" alt="{!! getCache('txt_our_services') !!}" title="{!! getCache('txt_our_services') !!}" width="320" height="188" class="block max-lg:hidden" />
                                <img loading="lazy" src="{{assetS3('assets/frontend/images/homepage/our-card-mb.png')}}" alt="{!! getCache('txt_our_services') !!}" title="{!! getCache('txt_our_services') !!}" width="343" height="94" class="hidden max-lg:block max-md:w-full" />
                                <p class="absolute left-0 right-0 top-2/4 -translate-y-2/4 text-center text-[32px] font-bold leading-[48px] text-[#333]">
                                    {!! getCache('txt_our_services') !!}
                                </p>
                            </div>
                        </div>
                        <div class="max-lg:rounded-2xl max-lg:bg-white max-lg:p-4">
                            <div class="flex max-md:flex-col" style="flex-wrap:wrap;">
                                @foreach($services_type_child as $key => $type)
                                    <a href="/{{$type->type_keyword}}" class="flex items-center gap-x-5 p-5 max-xl:gap-x-3 max-xl:px-0 max-xl:py-3" style="width:{{!$isMobile ? '50%' : '100%'}}">
                                        <img loading="lazy" class="max-md:h-9 max-md:w-9" src="{{$type->type_icon_active}}" alt="{{$type->type_name}}" title="{{$type->type_name}}" width="48" height="48" />
                                        <div>
                                            <div class="mb-1 bg-blue-linear bg-clip-text text-lg font-medium leading-[26px] text-transparent">
                                                {{$type->type_name}}
                                            </div>
                                            <span class="text-body-1 text-[#7E90AA] max-xl:text-base">{{$type->type_summary}}</span>
                                        </div>
                                    </a>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <a href="tel:+19493469868" class="mb-16 mt-4 flex h-12 items-center justify-center gap-2 rounded-2xl bg-white text-base font-medium text-[#4A4A4A] lg:hidden">
                <img loading="lazy" src="{{assetS3('assets/frontend/images/icon/phone-2-icon.svg')}}" alt="+1 949 346 9868" title="+1 949 346 9868" width="24" height="24" />
                +1 949 346 9868
            </a>
        </div>
        <div class="flex items-center gap-4 lg:hidden">
            <a href="/contact-us" class="flex h-10 w-[105px] items-center justify-center rounded-xl bg-blue-linear text-sm font-medium text-white">{!! getCache('txt_contact_us') !!}</a>
            <label for="nav-input-mb">
                <img loading="lazy" src="{{assetS3('assets/frontend/images/icon/menu-icon.svg')}}" alt="{!! getCache('txt_menu') !!}" title="{!! getCache('txt_menu') !!}" width="24" height="24" />
            </label>
        </div>
    </div>
</header>
<div id="overlay-menu" class="fixed left-0 top-0 z-[2] hidden h-full w-full bg-overlay"></div>