<footer>
    <div class="bg-blue-gray px-4">
        <div class="mx-auto max-w-[1304px]">
            <div class="flex gap-x-[145px] py-[60px] max-xl:justify-between max-xl:gap-x-0 max-lg:flex-wrap max-lg:gap-8 max-sm:flex-col max-sm:justify-start max-sm:gap-10 max-sm:gap-x-4 max-sm:py-[50px]">
                <div class="max-md:basis-[45%]">
                    <a href="/" class=""><img loading="lazy" src="{{assetS3('assets/frontend/images/logo/gvp-footer-logo-1.1.svg')}}" alt="GVP" title="GVP" width="164" height="60" /></a>
                    <div class="mt-[60px] max-sm:mt-11">
                        {!! getCache('txt_footer_social_network') !!}
                    </div>
                </div>
                <div class="text-white max-md:basis-[45%]">
                    <h3 class="mb-[30px] text-headline-3 max-md:mb-5 max-md:text-headline-3-mb" style="text-transform:uppercase">
                        {!! getCache('txt_about_us') !!}
                    </h3>
                    <div class="flex flex-col gap-y-5 text-body-1 max-md:flex-wrap max-md:gap-[15px] max-md:text-body-2 max-sm:flex-row">
                        @foreach($list_article_our_framework as $key => $item_our_framework)
                            <a href="/our-framework/{{$item_our_framework['article_keyword']}}" class="group max-sm:basis-[47%]" title="{{$item_our_framework['article_name']}}">
                                <span class="relative duration-300 after:absolute after:bottom-[-3px] after:left-0 after:h-px after:w-0 after:bg-white after:duration-300 after:content-[''] group-hover:after:w-full">
                                {{$item_our_framework['article_name']}}
                                </span>
                            </a>
                        @endforeach
                    </div>
                </div>
                <div class="text-white max-md:basis-[45%]">
                    <h3 class="mb-[30px] text-headline-3 max-md:mb-5 max-md:text-headline-3-mb" style="text-transform:uppercase">
                        {!! getCache('txt_services') !!}
                    </h3>
                    <div class="flex flex-col gap-y-5 text-body-1 max-md:flex-wrap max-md:gap-[15px] max-md:text-body-2 max-sm:flex-row">
                        @foreach($services_type_child as $key => $type)
                            <a href="/{{$type->type_keyword}}" class="group max-sm:basis-[47%]">
                                    <span class="relative duration-300
                                    after:absolute after:bottom-[-3px] after:left-0 after:h-px after:w-0 after:bg-white after:duration-300 after:content-[''] group-hover:after:w-full">{{$type->type_name}}</span>
                            </a>
                        @endforeach
                    </div>
                </div>
                <div class="text-white max-md:basis-[45%]">
                    <h3 class="mb-[30px] text-headline-3 max-md:mb-5 max-md:text-headline-3-mb" style="text-transform:uppercase">
                        {!! getCache('txt_contact_us') !!}
                    </h3>
                    <div class="flex flex-col gap-y-5 text-body-1 max-md:flex-wrap max-md:gap-[15px]">
                        <a href="mailto:support@gvpcorporation.com" class="group flex items-center gap-[10px] max-md:basis-[45%]">
                            <img loading="lazy" src="{{assetS3('assets/frontend/images/icon/email-icon.svg')}}" alt="support@gvpcorporation.com" title="support@gvpcorporation.com" width="24" height="24" />
                            <span class="relative duration-300 after:absolute after:bottom-[-3px] after:left-0 after:h-px after:w-0 after:bg-white after:duration-300 after:content-[''] group-hover:after:w-full">support@gvpcorporation.com</span>
                        </a>
                        <a href="tel:+19493469868" title="United States" class="group flex items-center gap-[10px] max-md:basis-[45%]">
                            <img loading="lazy" src="{{assetS3('assets/frontend/images/flag/us-flag.svg')}}" alt="+1 949 346 9868" title="+1 949 346 9868" width="24" height="24" />
                            <span class="relative duration-300 after:absolute after:bottom-[-3px] after:left-0 after:h-px after:w-0 after:bg-white after:duration-300 after:content-[''] group-hover:after:w-full">+1 949 346 9868</span>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</footer>
<div class="border-t border-gray-500 bg-blue-gray px-4">
    <div class="mx-auto max-w-[1304px]">
        <div class="py-5 text-center text-white">
            <div class="flex justify-center gap-[30px] text-body-2 max-sm:gap-5">
                @foreach($list_info_footer as $key => $item_info_footer)
                    <a href="/{{$item_info_footer['article_keyword']}}" target="_self" title="{{$item_info_footer['article_name']}}" class="group">
                        <span class="relative duration-300 after:absolute after:bottom-[-3px] after:left-0 after:h-px after:w-0 after:bg-white after:duration-300 after:content-[''] group-hover:after:w-full">{{$item_info_footer['article_name']}}</span>
                    </a>
                    @if ($key !== count($list_info_footer) - 1)
                        <div class="h-4 w-px bg-white opacity-30"></div>
                    @endif
                @endforeach
            </div>
            {!! str_replace('|||CURRENTYEAR|||', date('Y', time()), getCache('txt_copyright')) !!}
        </div>
    </div>
</div>
<div class="background_chat_salesforce">
    <img src="https://d3e5x5g6n8is1m.cloudfront.net/uploads/livechat-1724057520-1724117387.png" alt="Livechat" title="Livechat">
</div>
@include('shared.l-validator')
<script src="{{assetS3('assets/frontend/js/libs/parallax/jquery-2.1.3.min.js')}}"></script>
<script src="{{assetS3('assets/frontend/js/libs/parallax/jquery.parallax-scroll.js')}}"></script>
@if(in_array($controller_name, ['aboutus', 'contactus']))
    <script>
        var loadSwiper = function() {
            $('body').append(`<link id="cssLoadSwiper" rel="stylesheet" href="{{assetS3('assets/frontend/js/swiper/swiper-bundle.min.css')}}"><\/link>`);
            $('body').append(`<script id="scriptLoadSwiper" src="{{assetS3('assets/frontend/js/swiper/swiper-bundle.min.js')}}"><\/script>`);
        };
    </script>
@endif
@if(in_array($controller_name, ['contactus', 'index']))
    <script>
        var loadSelect2 = function() {
            $(`<link id="cssLoadSelect2" href="{{assetS3('assets/frontend/js/libs/select2/select2.min.css')}}" rel="stylesheet"></link>`).insertBefore($("#mainCss"));
            $('body').append(`<script id="scriptLoadSelect2" src="{{assetS3('assets/frontend/js/libs/select2/select2.min.js')}}"><\/script>`);
        };
    </script>
@endif
@if(in_array($controller_name, ['contactus', 'unsubscribe']))
    <script src="{{assetS3('assets/frontend/js/libs/intl-tel-input/intlTelInput-0.1.min.js')}}"></script>
    <script src="{{assetS3('assets/shared/js/knockout-3.2.0.js')}}"></script>
    <script>
        var loadRecaptcha = function() {
            $('body').append(`<script id="scriptLoadRecaptcha" src="https://www.google.com/recaptcha/enterprise.js?render={{config('generate.recaptcha_sitekey_enterprise')}}"><\/script>`);
        };
    </script>
@endif
@if(in_array($controller_name, ['faq']))
    <script src="https://www.google.com/cse/cse.js?cx={{config('generate.programmable_search_engine_cx_key')}}"></script>
@endif
<!--Salesforce -->
    {!! getCache('script_chat_salesforce_homepage') !!}
<!--End Salesforce-->
<script src="{{assetS3('assets/frontend/js/main.js')}}"></script>
<script>
    window.onload = function() {
        setTimeout(function(){
            if(typeof(loadSelect2) !== 'undefined') {
                loadSelect2();
            }
            if(typeof(loadSwiper) !== 'undefined') {
                loadSwiper();
            }
            if(typeof(loadRecaptcha) !== 'undefined') {
                loadRecaptcha();
            }
        }, 1000);
    };
</script>
<script>
    $(document).ready(function () {
        arr = [];
        rowEle = $(".js_row");
        rowEle.each(function () {
            var dataClass = $(this).attr('data-row');
            var newClass = 'js_row_' + dataClass;
            $(this).addClass(newClass);
        });
        var countRow = $('.js_max_data').attr("data-row");
        for (var i = 1; i < countRow + 1; i++) {
            ar = [];
            $(".js_row_" + [i]).each(function () {
                ar.push($(this).height());
            });

            $(".js_row_" + [i]).height(Math.max(...ar));
        };
    });
    for (var __i = 0; __i < commands.length; __i++) {
        commands[__i]();
    }
</script>
</body>
</html>
