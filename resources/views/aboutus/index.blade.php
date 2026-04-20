@include('shared.header')
@include('shared.banner')
{!! $aboutus_article ? $aboutus_article->article_content : '' !!}
<section class="relative overflow-hidden">
    <div class="relative px-4">
        <div class="relative mx-auto max-w-[1304px] py-20 max-lg:py-[50px]">
            <p class="mb-2 text-lg font-medium leading-[26px] text-[#7e90aa] max-sm:mb-1">EXPLORE OUR SERVICES</p>
            <h2 class="mb-[50px] text-headline-1 text-[#333] max-sm:mb-[30px] max-sm:text-headline-1-mb">You May Be <span class="bg-blue-linear bg-clip-text text-transparent">Interested</span></h2>
            <div class="flex gap-[100px] max-xl:justify-between max-xl:gap-0 max-lg:flex-wrap max-lg:gap-y-[30px]">
                @foreach($services_type_child as $key => $type)
                    <div class="flex flex-col gap-5 max-lg:flex-[0_0_50%] max-md:gap-[10px] max-sm:flex-[0_0_100%]">
                        <div class="relative flex h-20 w-20 items-center justify-center before:absolute before:bottom-0 before:h-[30px] before:w-20 before:rounded-xl before:bg-gradient-to-r before:from-[#0A5AC8_0%] before:to-[#0CF_100%] before:opacity-20 before:content-[''] max-md:h-16 max-md:w-16 max-md:before:h-6 max-md:before:w-16">
                            <img loading="lazy" width="60" class="max-md:h-12 max-md:w-12" src="{{$type->type_icon_active}}" alt="{{$type->type_name}}" title="{{$type->type_name}}">
                        </div>
                        <div class="flex flex-col gap-[10px] max-md:gap-2">
                            <h4 class="text-headline-3 text-color-text max-lg:text-xl max-lg:leading-[30px]">
                                {{$type->type_name}}
                            </h4>
                            <p class="text-color-text">{{$type->type_summary}}</p>
                            <a href="/{{$type->type_keyword}}" class="inline-flex items-center gap-[10px] text-lg font-medium leading-[26px] text-sea underline group-hover:text-white max-xl:gap-[6px] max-xl:text-body-1 max-xl:leading-5 max-lg:mt-[2px] lg:mt-[10px]">
                                Explore More
                                <div class="rounded-md bg-linear-menu-mb-bg px-[6px] py-[2px] group-hover:bg-[rgba(255,255,255,0.15)] group-hover:bg-none">
                                    <img loading="lazy" width="20" class="max-xl:h-[16px] max-xl:w-[16px]" src="{{assetS3('assets/frontend/images/icon/arrow-right-xs-icon.svg')}}" alt="{!! getCache('btn_read_more') !!}" title="{!! getCache('btn_read_more') !!}">
                                </div>
                            </a>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</section>
<script>
    commands.push(function () {
        var myIntervalSwiper = setInterval(function () {
            if(typeof(Swiper) !== 'undefined') {
                clearInterval(myIntervalSwiper);
                var swiper = new Swiper(".mySwiperOurHonor", {
                    spaceBetween: 20,
                    slidesPerView: "auto",
                    breakpoints: {
                        1024: {
                            slidesPerView: 3,
                            spaceBetween: 40,
                            navigation: {
                                nextEl: ".swiper-button-next",
                                prevEl: ".swiper-button-prev"
                            }
                        }
                    }
                });
            }
        }, 100);
    });
</script>
@include('shared.footer')