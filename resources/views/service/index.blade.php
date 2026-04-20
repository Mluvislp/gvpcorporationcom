@include('shared.header')
<section class="relative z-[1] animate-[dropInBottom_1s_200ms_ease_backwards]">
    <div class="relative h-[400px] px-4 max-sm:h-[250px]">
        <img loading="lazy" src="{{assetS3('assets/frontend/images/our-service/our-service-banner.jpg')}}"
             alt="{{$page->page_name}}" title="{{$page->page_name}}" width="1920" height="400"
             class="absolute left-0 top-0 z-[-1] h-full w-full object-cover max-sm:hidden" />
        <img loading="lazy" src="{{assetS3('assets/frontend/images/our-service/our-service-banner-mb.svg')}}"
             alt="{{$page->page_name}}" title="{{$page->page_name}}" width="375" height="250"
             class="absolute left-0 top-0 z-[-1] hidden h-full w-full object-cover max-sm:block" />
        <div class="relative mx-auto flex h-full max-w-[1304px]">
            @include('shared.breadcrumb')
            <div class="flex w-full flex-col items-center justify-center max-lg:flex-col max-lg:justify-center max-lg:gap-0 max-md:justify-center lg:items-center">
                <h1 class="mb-4 flex animate-[dropInLeft_2s_300ms_ease_backwards] flex-wrap items-baseline justify-center gap-x-[10px] text-center text-headline-1 text-[#333] max-sm:mb-2 max-sm:text-headline-1-mb">
                    {{$page->page_name}}
                </h1>
                <p class="text-center text-body-1 font-normal text-[#6F6F6F] max-sm:text-body-1">
                    Whether for business or leisure, trust us to simplify the complexities of international travel
                </p>
            </div>
        </div>
    </div>
</section>
{!! $page->page_content !!}
@include('shared.footer')