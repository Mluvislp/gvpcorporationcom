@include('shared.header')
<style>
    .table-flags {
        margin-top:40px;
    }
    .content-format .list-advance ul li div:last-child h4 {
        margin-top:0
    }
    .content-format h3 {
        scroll-margin-top: 7rem;
    }
    .table-of-content .info__left ul li ul,
    .table-of-content .info__left.active ul ul {
        display: block;
    }
    .table-of-content .info__left ul li.active a {
        background-color: transparent;
        color: inherit;
    }
    .table-of-content .info__left ul li.active > a {
        background-color: rgb(231 239 249);
        color: rgb(10 90 200);
    }
    @media not all and (min-width: 1024px) {
        .content-format h3 {
            scroll-margin-top: 12rem;
        }
    }
    .table-of-content .info__left ul > li > ul > li {
        margin-left:20px;
    }
    .content-format .list-advance p {
        margin-bottom: 1rem;
    }
    @media not all and (min-width: 640px) {
        .content-format .list-advance {
            margin-bottom: 40px;
        }
        .table-flags {
            margin-top:30px;
        }
    }
</style>
<section class="animate-[dropInBottom_1s_200ms_ease_backwards]">
    <div class="relative h-[400px] px-4 max-sm:h-[250px]">
        @if(!$isMobile)
        <img loading="lazy" src="{{assetS3('assets/frontend/images/our-service/our-service-banner.jpg')}}" alt="{{$article->article_name}}" title="{{$article->article_name}}" class="absolute left-0 top-0 z-[-1] h-full w-full object-cover max-sm:hidden" width="1920" height="400" />
        @else
        <img loading="lazy" src="{{assetS3('assets/frontend/images/our-service/our-service-banner-mb.svg')}}" alt="{{$article->article_name}}" title="{{$article->article_name}}" class="absolute left-0 top-0 z-[-1] hidden h-full w-full object-cover max-sm:block" width="375" height="250" />
        @endif
        <div class="relative mx-auto flex h-full max-w-[1304px]">
            @include('shared.breadcrumb')
            <div class="flex w-full flex-col items-center justify-center max-lg:flex-col max-lg:justify-center max-lg:gap-0 max-md:justify-center lg:items-center">
                <h1 class="mb-[30px] flex animate-[dropInLeft_2s_300ms_ease_backwards] flex-wrap items-baseline justify-center gap-x-[10px] text-center text-headline-1 text-[#333] max-sm:mb-[10px] max-sm:text-headline-1-mb">
                    {{$article->article_name}}
                </h1>
                {!! $article->article_summary !!}
            </div>
        </div>
    </div>
</section>
<section>
    <div class="px-4">
        <div class="mx-auto max-w-[1304px]">
            <div class="pb-20 max-sm:pb-[30px] min-[1200px]:flex min-[1200px]:gap-10">
                <div class="info__wrap table-of-content sticky top-[88px] z-[1] bg-[#f9f9f9] max-[1200px]:-mx-4 max-[1200px]:px-4 max-[1200px]:py-4 max-[1200px]:pb-[14px] max-lg:top-16 min-[1200px]:h-[1098px] min-[1200px]:w-[408px] min-[1200px]:flex-shrink-0 min-[1200px]:px-5 min-[1200px]:py-[50px]">
                    <div class="info__left relative">
                        <div class="info__left--heading mb-5 text-headline-4 text-[#333] max-lg:mb-2 max-sm:text-body-1">
                            Table of contents
                        </div>
                        <div class="selected-option after:absolute after:right-[13px] after:h-5 after:w-5 after:content-[url(./images/icon/arrow-down-icon.svg)] min-[1200px]:hidden"></div>
                        <div class="selected-option-dropdown">
                            {!! $article->article_table_of_content !!}
                        </div>
                    </div>
                </div>
                <div class="info__right flex-1 pt-[60px] max-sm:pt-10">
                    <div class="content-format" style="margin-top:-1rem">
                        {!! $article->article_content !!}
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<section class="bg-[#F9F9F9]">
    <div class="px-4">
        <div class="mx-auto max-w-[1304px]">
            <div class="flex flex-wrap justify-between gap-5 max-sm:gap-[30px] max-sm:pb-[316px] max-sm:pt-[50px] {{count($listFaq) > 0 ? 'pt-20 pb-[286px]' : 'pb-[164px]'}}">
                @if(count($listFaq) > 0)
                <h2 class="mb-[60px] xl:w-[370px] text-left text-headline-1 text-[#333] max-lg:mb-0 max-sm:text-headline-1-mb">
                    FAQs about<br />
                    <span class="bg-blue-linear bg-clip-text text-transparent">{{$article->article_name}}</span>
                </h2>
                <div class="max-w-[856px] flex-shrink-0 max-[1277px]:max-w-full">
                    @foreach($listFaq as $key => $itemFaq)
                        <div class="relative overflow-hidden {{$key == count($listFaq) - 1 ? '' : 'mb-5 max-sm:mb-4'}}">
                            <div class="collapse-faq relative w-full cursor-pointer items-center overflow-hidden rounded-xl border border-solid border-[#E4E9F1] bg-white">
                                <div class="relative">
                                    <h3 class="font-medium p-4 pr-[50px] text-headline-4 text-color-text max-sm:text-body-1">
                                        {{$itemFaq->faq_name}}
                                    </h3>
                                    <div class="absolute right-4 top-1/2 -translate-y-1/2 rotate-0 transition-transform">
                                        <img loading="lazy" src="{{assetS3('assets/frontend/images/icon/arrow-down-icon.svg')}}" alt="{{$itemFaq->faq_name}}" title="{{$itemFaq->faq_name}}" />
                                    </div>
                                </div>
                                <div class="content-body -mb-px max-h-0 border-t border-solid border-[#E4E9F1] bg-white transition-[max-height] duration-500">
                                    <div class="p-6 text-color-text max-sm:p-4">
                                        {!! $itemFaq->faq_content !!}
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
                @endif
            </div>
        </div>
    </div>
</section>
<section>
    <div class="px-4">
        <div class="relative mx-auto max-w-[1304px] pb-20 max-lg:pt-[315px] max-sm:pb-[50px]">
            <div class="relative -mt-[164px] mb-20 rounded-2xl pb-[60px] pt-[50px] max-lg:pb-0 max-sm:-mt-[581px] max-sm:mb-[50px]">
                {!! getCache('txt_247_help_center') !!}
            </div>
            <p class="mb-2 text-lg font-medium leading-[26px] text-[#7e90aa] max-sm:mb-1">
                EXPLORE MORE
            </p>
            <h2 class="mb-[50px] text-headline-1 text-[#333] max-sm:mb-[30px] max-sm:text-headline-1-mb">
                You May Be <span class="bg-blue-linear bg-clip-text text-transparent">Interested</span>
            </h2>
            <div class="flex gap-[150px] max-xl:justify-between max-xl:gap-0 max-lg:flex-wrap max-lg:gap-y-[30px] max-sm:flex-col max-sm:gap-x-[15px]">
                @foreach($services_type_child as $item_service)
                    @if($type->type_id !== $item_service->type_id)
                    <div class="flex flex-col gap-5 max-lg:flex-[0_0_47%] max-md:gap-[10px]">
                        <div class="relative flex h-20 w-20 items-center justify-center before:absolute before:bottom-0 before:h-[30px] before:w-20 before:rounded-xl before:bg-gradient-to-r before:from-[#0A5AC8_0%] before:to-[#0CF_100%] before:opacity-20 before:content-[''] max-md:h-16 max-md:w-16 max-md:before:h-6 max-md:before:w-16">
                            <img loading="lazy" src="{{$item_service->type_icon_active}}" width="60" height="60" class="max-sm:h-12 max-sm:w-12" alt="{{$item_service->type_name}}" title="{{$item_service->type_name}}" />
                        </div>
                        <div class="flex flex-col gap-[10px] max-md:gap-2">
                            <h4 class="text-headline-3 text-color-text max-lg:text-xl max-lg:leading-[30px]">
                                {{$item_service->type_name}}
                            </h4>
                            <a href="/{{$item_service->type_keyword}}" class="inline-flex items-center gap-[10px] text-lg font-medium leading-[26px] text-sea underline group-hover:text-white max-xl:gap-[6px] max-xl:text-body-1 max-xl:leading-5 max-lg:mt-[2px] lg:mt-[10px]">
                                Explore More
                                <div class="rounded-md bg-linear-menu-mb-bg px-[6px] py-[2px] group-hover:bg-[rgba(255,255,255,0.15)] group-hover:bg-none">
                                    <img loading="lazy" class="max-xl:h-[16px] max-xl:w-[16px]" src="{{assetS3('assets/frontend/images/icon/arrow-right-icon.svg')}}" width="20" alt="Explore More" title="Explore More">
                                </div>
                            </a>
                        </div>
                    </div>
                    @endif
                @endforeach
            </div>
        </div>
    </div>
</section>
@include('shared.table-of-content-js')
@include('shared.footer')