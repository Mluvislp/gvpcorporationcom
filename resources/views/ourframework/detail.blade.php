@include('shared.header')
<section class="relative z-[1] animate-[dropInBottom_1s_200ms_ease_backwards]">
    <div class="relative h-[400px] px-4 max-sm:h-[250px]">
        @if(!$isMobile)
        <img src="{{assetS3('assets/frontend/images/our-framework/our-framework-bg.jpg')}}" alt="{{$article->article_name}}" title="{{$article->article_name}}"
             class="absolute left-0 top-0 z-[-1] h-full w-full object-cover max-sm:hidden" width="1920" height="400" />
        @else
        <img src="{{assetS3('assets/frontend/images/our-framework/our-framework-mb-bg.jpg')}}" alt="{{$article->article_name}}" title="{{$article->article_name}}"
             class="absolute left-0 top-0 z-[-1] hidden h-full w-full object-cover max-sm:block" width="375" height="250" />
        @endif
        <div class="relative mx-auto flex h-full max-w-[1304px]">
            @include('shared.breadcrumb')
            <div class="flex w-full flex-col items-center justify-center max-lg:flex-col max-lg:justify-center max-lg:gap-0 max-md:justify-center lg:items-center">
                <h1 class="mb-4 flex animate-[dropInLeft_2s_300ms_ease_backwards] flex-wrap items-baseline justify-center gap-x-[10px] text-center text-headline-1 text-[#333] max-sm:mb-2 max-sm:text-headline-1-mb">
                    {!! $article->article_name !!}
                </h1>
                {!! $article->article_top_content !!}
            </div>
        </div>
    </div>
</section>
{!! $article->article_content !!}
@if(count($list_related_article) > 0)
<section>
    <div class="px-4">
        <div class="relative mx-auto max-w-[1304px] pb-20 pt-[230px] max-lg:pt-[315px] max-sm:pb-[50px] max-sm:pt-[330px]">
            <p class="mb-2 text-lg font-medium leading-[26px] text-[#7e90aa] max-sm:mb-1">EXPLORE MORE</p>
            <h2 class="mb-[50px] text-headline-1 text-[#333] max-sm:mb-[30px] max-sm:text-headline-1-mb">You May Be <span class="bg-blue-linear bg-clip-text text-transparent">Interested</span></h2>
            <div class="flex gap-[150px] max-xl:justify-between max-xl:gap-0 max-lg:flex-wrap max-lg:gap-y-[15px] max-sm:gap-x-[15px]">
                @foreach($list_related_article as $item_related_article)
                <div class="flex flex-col gap-5 max-lg:flex-[0_0_47%] max-md:gap-[10px]">
                    <div class="relative flex h-20 w-20 items-center justify-center before:absolute before:bottom-0 before:h-[30px] before:w-20 before:rounded-xl before:bg-gradient-to-r before:from-[#0A5AC8_0%] before:to-[#0CF_100%] before:opacity-20 before:content-[''] max-md:h-16 max-md:w-16 max-md:before:h-6 max-md:before:w-16">
                        <img loading="lazy" alt="{{$item_related_article->article_name}}" title="{{$item_related_article->article_name}}"
                             class="z-[1] max-sm:h-12 max-sm:w-12" height="60" width="60"
                             src="{{$item_related_article->article_icon}}" />
                    </div>

                    <div class="flex flex-col grow max-lg:justify-between gap-[10px] max-md:gap-2">
                        <h4 class="text-headline-3 text-color-text max-lg:text-xl max-lg:leading-[30px]">{{$item_related_article->article_name}}</h4>
                        <a href="/our-framework/{{$item_related_article->article_keyword}}" class="inline-flex items-center gap-[10px] text-lg font-medium leading-[26px] text-sea underline group-hover:text-white max-xl:gap-2 max-xl:text-body-1 max-xl:leading-6 max-lg:mt-[2px] lg:mt-[10px]">
                            Explore More
                            <span class="rounded-md bg-linear-menu-mb-bg px-[6px] py-[2px] group-hover:bg-[rgba(255,255,255,0.15)] group-hover:bg-none">
                                <img loading="lazy" alt="Explore More" class="max-xl:h-[16px] max-xl:w-[16px]" src="https://d253s9ebiwz0fw.cloudfront.net/uploads/arrow-right-btn.svg" title="Explore More" />
                            </span>
                        </a>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>
</section>
@endif
@include('shared.footer')