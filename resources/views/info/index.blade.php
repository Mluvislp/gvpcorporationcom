@include('shared.header')
<main>
    <section class="animate-[dropInBottom_1s_200ms_ease_backwards]">
        <div class="relative h-[400px] overflow-hidden px-4 max-sm:h-[250px]">
            @if(!$isMobile)
            <img loading="lazy" src="{{assetS3('assets/frontend/images/terms-of-service/term-of-service-bg.svg')}}"
                    alt="{{$article->article_name}}" title="{{$article->article_name}}"
                    class="absolute left-0 top-0 z-[-1] h-full w-full object-cover max-sm:hidden" width="1920" height="400" />
            @else
            <img loading="lazy" src="{{assetS3('assets/frontend/images/terms-of-service/terms-of-service-mb-banner.png')}}"
                 alt="{{$article->article_name}}" title="{{$article->article_name}}"
                 class="absolute left-0 top-0 z-[-1] hidden h-full w-full object-cover max-sm:block" width="375" height="250" />
            @endif
            <div class="relative mx-auto flex h-full max-w-[1304px]">
                @include('shared.breadcrumb')
                <div class="flex w-full items-center justify-center gap-3 max-lg:flex-col max-lg:justify-center max-lg:gap-0 max-md:justify-center lg:items-center">
                    <div class="self-center">
                        <h1 class="mb-[30px] flex animate-[dropInLeft_2s_300ms_ease_backwards] flex-wrap items-baseline gap-x-[10px] text-headline-1 text-[#333] max-lg:justify-center max-sm:mb-[10px] max-sm:text-headline-1-mb">
                            {{$article->article_name}}
                        </h1>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <section>
        <div class="px-4 pb-20 max-lg:pb-[50px]">
            <div class="mx-auto max-w-[1304px]">
                <div class="min-[1200px]:flex min-[1200px]:gap-10">
                    <div class="info__wrap table-of-content sticky top-[88px] bg-[#f9f9f9] max-[1200px]:-mx-4 max-[1200px]:px-4 max-[1200px]:py-3 max-[1200px]:pb-[14px] max-lg:top-16 min-[1200px]:h-[1098px] min-[1200px]:w-[408px] min-[1200px]:flex-shrink-0 min-[1200px]:px-5 min-[1200px]:py-[50px]">
                        <div class="info__left relative">
                            <div class="info__left--heading mb-5 max-lg:mb-[10px] text-headline-4 text-[#333]">
                                Table of Contents
                            </div>
                            <div class="selected-option after:absolute after:right-[13px] after:h-5 after:w-5 after:content-[url(./images/icon/arrow-down-icon.svg)] min-[1200px]:hidden"></div>
                            <div class="selected-option-dropdown">
                                {!! $article->article_table_of_content !!}
                            </div>
                        </div>
                    </div>
                    <div class="info__right flex-1">
                        <div class="content-format mt-[50px] max-lg:mt-10">
                            {!! $article ? $article->article_content : '' !!}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</main>
@include('shared.table-of-content-js')
@include('shared.footer')