@include('shared.header')
<main>
    <section class="animate-[dropInBottom_1s_200ms_ease_backwards]">
        <div class="relative h-[400px] px-4 max-sm:h-[300px]">
            @if(!$isMobile)
            <img loading="lazy" src="{{assetS3('assets/frontend/images/terms-of-service/term-of-service-bg.svg')}}" alt="Find suitable answers to your questions" title="Find suitable answers to your questions" class="absolute left-0 top-0 z-[-1] h-full w-full object-cover max-sm:hidden" width="1920" height="400" />
            @else
            <img loading="lazy" src="{{assetS3('assets/frontend/images/terms-of-service/terms-of-service-mb-banner.png')}}" alt="Find suitable answers to your questions" title="Find suitable answers to your questions" class="absolute left-0 top-0 z-[-1] hidden h-full w-full object-cover max-sm:block" width="375" height="250" />
            @endif
            <div class="relative mx-auto flex h-full max-w-[1304px]">
                @include('shared.breadcrumb')
                <div class="flex w-full flex-col items-center justify-center max-lg:flex-col max-lg:justify-center max-lg:gap-0 max-md:justify-center lg:items-center">
                    <h1 class="text-center mb-[30px] flex animate-[dropInLeft_2s_300ms_ease_backwards] flex-wrap items-baseline justify-center gap-x-[10px] text-headline-1 text-[#333] max-sm:mb-[10px] max-sm:text-headline-1-mb">
                        FAQs for <span class="gcse-keyword">“{{$key_search}}”</span>
                    </h1>
                    <p class="mb-10 text-headline-4 max-sm:text-body-1 font-normal text-color-text max-sm:mb-5">
                        Find suitable answers to your questions
                    </p>
                    <div class="search-box-wrapper shadow-[0px_20px_15px_-10px_#0A5AC833]">
                        <div class="gcse-searchbox"></div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <section>
        <div class="px-4 pb-20 pt-[60px] max-sm:pt-[40px] max-lg:pb-[30px]">
            <div class="mx-auto max-w-[960px]">
                <div class="gcse-searchresults"
                     data-gl="en"
                     data-lr="lang_en"
                     data-noResultsString="No Result"
                     data-enableAutoComplete="true"
                     data-queryParameterName="q"
                     data-autoCompleteValidLanguages="en"
                     data-enableHistory="true"
                     data-autoCompleteMaxCompletions="5"
                     data-autoCompleteMatchType='any'
                     data-as_sitesearch="{{config('app.url')}}/faq"></div>
            </div>
        </div>
    </section>
</main>
<script>
    commands.push(function () {
        const myWebResultsRenderedCallback = (gname, query) => {
            let text = $('.gsc-result-info').text();
            if(text) {
                $('.gsc-result-info').html(`About <span style="color:#F00032">${text.split('results')[0].split('About')[1].trim()}</span> results`);
            }
            $('.gcse-keyword').html(`“${query}”`);
            if($('.gs-no-results-result').length > 0) {
                $('.gsc-above-wrapper-area').hide();
                $('.gsc-webResult').css('padding',0);
                $('.gsc-control-cse').css('padding',0);
            } else {
                $('.gsc-above-wrapper-area').show();
            }
            $(".gs-no-results-result").html(`{!! getCache('txt_search_gcse_no_result') !!}`).parent().css('border', 'none');
        };
        window.__gcse || (window.__gcse = {});
        window.__gcse.searchCallbacks = {
            web: {
                rendered: myWebResultsRenderedCallback
            }
        };
        let watchCss = setInterval(function () {
            let inputHeaderSearch = $('.search-box-wrapper input.gsc-input');
            if (inputHeaderSearch.length > 0) {
                inputHeaderSearch.attr('placeholder', "Type your keywords...");
            }
            clearInterval(watchCss);
        }, 500);
        let reRenderGsceBox = setInterval(function () {
            $('td.gsc-search-button').insertBefore($('.gsc-search-box > table > tbody > tr > .gsc-input'));
            clearInterval(reRenderGsceBox);
        }, 400);
    });
</script>

@include('shared.footer')