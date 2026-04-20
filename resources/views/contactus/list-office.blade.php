<h2 class="mb-10 text-center text-headline-1 text-[#333] max-sm:text-headline-1-mb lg:mb-[50px]">
    Meet Our
    <span class="bg-blue-linear bg-clip-text text-transparent">Global Team</span>
</h2>
<div id="swiperWrapper" style="display:none;">
    <div thumbsSlider="" class="swiper mySwiperMeetOur max-[1024px]:-mx-4">
        <div class="swiper-wrapper pb-[30px] min-[950px]:justify-center">
            @foreach($offices as $itemOffice)
                <div class="swiper-slide relative basis-[200px] cursor-pointer overflow-hidden rounded-2xl max-xl:basis-[175px]">
                    <img loading="lazy" src="{{$itemOffice->office_icon}}" style="width:200px;height:{{$isMobile?'70px':'80px'}};object-fit:cover" alt="{{$itemOffice['country']->country_name}}" title="{{$itemOffice['country']->country_name}}" />
                    <span class="absolute left-0 right-0 top-1/2 z-10 mx-auto -translate-y-1/2 text-center text-headline-4 text-white max-sm:text-body-1">{{($itemOffice->office_city ? ($itemOffice->office_city . ' - ') : '') . ($itemOffice->office_country_code == 'US' ? 'USA' : $itemOffice['country']->country_name)}}</span>
                    <div class="overlay absolute left-0 top-0 h-full w-full rounded-2xl bg-[linear-gradient(80.91deg,rgba(10,90,200,0.7)_0%,rgba(0,204,255,0.7)_100%)]"></div>
                </div>
            @endforeach
        </div>
    </div>
    <div class="swiper mySwiperMeetOur2 rounded-2xl">
        <div class="swiper-wrapper">
            @foreach($offices as $itemOffice)
                <div class="swiper-slide relative">
                    <img loading="lazy" src="{{$itemOffice->office_icon}}" class="min-h-[440px] object-cover" alt="{{$itemOffice['country']->country_name}}" title="{{$itemOffice['country']->country_name}}" />
                    <div class="absolute w-full h-full left-0 top-0" style="background-color:rgba(0,0,0,0.2)">
                        <div class="absolute bottom-8 left-8 max-w-[750px] text-white max-lg:left-6 max-sm:bottom-6 max-sm:pr-6">
                            <h3 class="mb-6 flex items-center gap-4 text-headline-2 max-sm:mb-4 max-sm:gap-3 max-sm:text-headline-2-mb">
                                <img loading="lazy" src="https://d3e5x5g6n8is1m.cloudfront.net/flag/{{strtolower($itemOffice->office_country_code)}}.svg" class="rounded-[10px] border-[2px] border-white shadow-[0_6px_6px_-2px_rgba(10,90,200,0.20)] max-sm:h-7 max-sm:w-[42px] h-8 w-12" alt="{{$itemOffice->office_name}}" title="{{$itemOffice->office_name}}" />
                                {{$itemOffice->office_name}}
                            </h3>
                            @if($itemOffice->office_company_name)
                            <div class="mb-4 flex items-start gap-3 text-headline-4 font-medium max-sm:mb-2 max-sm:text-body-1">
                                <img loading="lazy" src="{{assetS3('assets/frontend/images/icon/location-icon.svg')}}" class="max-sm:w-5 max-sm:h-5" alt="Company Name" title="Company Name" />
                                Company Name: {{$itemOffice->office_company_name}}
                            </div>
                            @endif
                            <div class="mb-4 flex items-start gap-3 text-headline-4 font-medium max-sm:mb-2 max-sm:text-body-1">
                                <img loading="lazy" src="{{assetS3('assets/frontend/images/icon/location-icon.svg')}}" class="max-sm:w-5 max-sm:h-5" alt="Address" title="Address" />
                                {{$itemOffice->office_address}}
                            </div>
                            @if($itemOffice->office_email)
                            <a href="mailto:{{$itemOffice->office_email}}" class="inline-flex items-center gap-3 text-headline-4 font-medium" title="{{$itemOffice->office_email}}">
                                <img loading="lazy" src="{{assetS3('assets/frontend/images/icon/phone-3-icon.svg')}}" class="max-sm:w-5 max-sm:h-5" alt="{{$itemOffice->office_email}}" title="{{$itemOffice->office_email}}" />
                                {{$itemOffice->office_email}}
                            </a>
                            @else
                            <a href="tel:{{str_replace(' ', '', $itemOffice->office_phone)}}" class="inline-flex items-center gap-3 text-headline-4 font-medium" title="{{$itemOffice->office_phone}}">
                                <img loading="lazy" src="{{assetS3('assets/frontend/images/icon/phone-3-icon.svg')}}" class="max-sm:w-5 max-sm:h-5" alt="{{$itemOffice->office_phone}}" title="{{$itemOffice->office_phone}}" />
                                {{$itemOffice->office_phone}}
                            </a>
                            @endif
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</div>
<script>
    commands.push(function () {
        var myIntervalSwiper = setInterval(function () {
            if(typeof(Swiper) !== 'undefined') {
                $('#swiperWrapper').show();
                clearInterval(myIntervalSwiper);
                var swiper2 = new Swiper(".mySwiperMeetOur", {
                    loop: true,
                    spaceBetween: 16,
                    slidesPerView: "auto",
                    watchSlidesProgress: true,
                    centeredSlides: true,
                    initialSlide: {{isset($office_order) && $office_order ? $office_order : 0}},
                    breakpoints: {
                        950: {
                            slidesPerView: 5,
                            centeredSlides: false
                        }
                    }
                });
                var swiper3 = new Swiper(".mySwiperMeetOur2", {
                    loop: true,
                    allowTouchMove:false,
                    spaceBetween: 10,
                    effect: "fade",
                    initialSlide: {{isset($office_order) && $office_order ? $office_order : 0}},
                    thumbs: {
                        swiper: swiper2
                    }
                });
            }
        }, 100);
    });
</script>