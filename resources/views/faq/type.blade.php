@include('shared.header')
<main>
    <section class="animate-[dropInBottom_1s_200ms_ease_backwards]">
        <div class="relative h-[400px] px-4 max-sm:h-[300px]">
            @if(!$isMobile)
            <img loading="lazy"
                    src="{{assetS3('assets/frontend/images/terms-of-service/term-of-service-bg.svg')}}"
                    alt="{{$type->type_name}}" title="{{$type->type_name}}"
                    class="absolute left-0 top-0 z-[-1] h-full w-full object-cover max-sm:hidden"
                    width="1920"
                    height="400"
            />
            @else
            <img loading="lazy"
                    src="{{assetS3('assets/frontend/images/terms-of-service/terms-of-service-mb-banner.png')}}"
                    alt="{{$type->type_name}}" title="{{$type->type_name}}"
                    class="absolute left-0 top-0 z-[-1] hidden h-full w-full object-cover max-sm:block"
                    width="375"
                    height="250"
            />
            @endif
            <div class="relative mx-auto flex h-full max-w-[1304px]">
                @include('shared.breadcrumb')
                <div  class="flex w-full flex-col items-center justify-center max-lg:flex-col max-lg:justify-center max-lg:gap-0 max-md:justify-center lg:items-center">
                    <h1 class="mb-[30px] flex animate-[dropInLeft_2s_300ms_ease_backwards] flex-wrap items-baseline justify-center gap-x-[10px] text-center text-headline-1 text-[#333] max-sm:mb-[10px] max-sm:text-headline-1-mb">
                        FAQs about {{$type->type_name}} Visa {{date('Y', time())}}
                    </h1>
                    <p class="mb-10 text-headline-4 max-sm:text-body-1 font-normal text-color-text max-sm:mb-5">
                        Find suitable answers to your questions
                    </p>
                    <div class="search-form search-box-wrapper w-100 shadow-[0px_20px_15px_-10px_#0A5AC833]">
                        @include('faq.searchquestion')
                    </div>
                </div>
            </div>
        </div>
    </section>
    <section>
        <div class="px-4">
            <div class="mx-auto max-w-[1304px]">
                <div class="min-[1200px]:flex min-[1200px]:gap-10">
                    <div class="z-[1] info__wrap table-of-content sticky top-[88px] bg-[#f9f9f9] max-[1200px]:-mx-4 max-[1200px]:px-4 max-[1200px]:py-4 max-[1200px]:pb-[14px] max-lg:top-16 min-[1200px]:h-auto min-[1200px]:w-[408px] min-[1200px]:flex-shrink-0 min-[1200px]:px-5 min-[1200px]:py-[50px]">
                        <div class="info__left relative">
                            <div class="info__left--heading mb-5 text-headline-4 max-sm:text-body-1 text-[#333] max-lg:mb-2">
                                FAQs by category
                            </div>
                            <div class="selected-option after:absolute after:right-[13px] after:h-5 after:w-5 after:content-[url(./images/icon/arrow-down-icon.svg)] min-[1200px]:hidden"></div>
                            <div class="selected-option-dropdown">
                                <ul class="scroll-custome">
                                    @foreach($faq_type as $faq_type_item)
                                        <li class="{{$faq_type_item->type_keyword == $type->type_keyword ? 'active' : ''}}">
                                            <a class="text-[#2D405B]" href="/{{$keyword}}/{{$faq_type_item->type_keyword}}" target="_self" title="{{$faq_type_item->type_name}}">{{$faq_type_item->type_name}}</a>
                                        </li>
                                    @endforeach
                                </ul>
                            </div>
                        </div>
                    </div>
                    <div class="info__right flex-1 pb-20 pt-[60px] max-sm:pt-10 max-sm:pb-[50px]">
                        <div class="content-format mb-[50px] max-sm:mb-10">
                            <p>
                                Need more information? Please scroll down below to find the
                                answers. If you haven’t got what you need, kindly get in
                                touch with us through the <a href="/contact-us">contact form</a> to
                                have more details about issues related to your inquiries.
                            </p>
                        </div>
                        <div class="mb-10 max-sm:mb-[30px]">
                            <ul>
                                @foreach($faqs['data'] as $key => $item)
                                    @php $typeOfArticle = $faqService->getTypeByID($item['faq_type_id']); @endphp
                                    <li class="mb-5 max-sm:mb-4">
                                        <a href="/{{$keyword}}/{{$typeOfArticle->type_keyword}}/{{$item['faq_keyword']}}" target="_self" title="{{$item['faq_name']}}" class="text-color-text flex justify-between items-center p-[15px] text-headline-4 font-normal border border-solid border-[#E4E9F1] rounded-xl max-sm:gap-[10px] max-sm:text-body-1 hover:text-[#0A5AC8]">
                                            {{($key + 1) + (($faqs['current_page'] - 1) * $faqs['per_page']) }}. {!! $item['faq_name'] !!}
                                            <img loading="lazy" src="{{assetS3('assets/frontend/images/faqs/arrow-next-icon.svg')}}" alt="{{$item['faq_name']}}" title="{{$item['faq_name']}}"/>
                                        </a>
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                        <div>
                            @include('shared.paginator', ['paginator' => $faqs])
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</main>
@include('shared.table-of-content-js')
@include('shared.footer')