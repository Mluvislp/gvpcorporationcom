@include('shared.header')
<main>
    <section>
        <div class="px-4">
            <div class="relative mx-auto max-w-[1304px]">
                @include('shared.breadcrumb')
                <div class="min-[1200px]:flex min-[1200px]:flex-row-reverse min-[1200px]:gap-10">
                    <div class="info__wrap table-of-content sticky top-[88px] z-[1] bg-[#f9f9f9] max-[1200px]:-mx-4 max-[1200px]:px-4 max-[1200px]:py-6 max-lg:top-16 min-[1200px]:h-[1098px] min-[1200px]:w-[408px] min-[1200px]:flex-shrink-0 min-[1200px]:px-5 min-[1200px]:py-[60px]">
                        <div class="mb-10 max-[1200px]:mb-4">
                            <div class="search-form search-box-wrapper w-100">
                                @include('faq.searchquestion')
                            </div>
                        </div>
                        <div class="info__left relative">
                            <div class="info__left--heading mb-5 text-headline-4 max-sm:text-body-1 text-[#333] max-lg:mb-2">
                                FAQs by category
                            </div>
                            <div class="selected-option after:absolute after:right-[13px] after:h-5 after:w-5 after:content-[url(./images/icon/arrow-down-icon.svg)] min-[1200px]:hidden"></div>
                            <div class="selected-option-dropdown">
                                <ul class="scroll-custome">
                                    @foreach($faq_type as $faq_type_item)
                                        <li class="{{$typeOfArticle->type_id == $faq_type_item->type_id ? 'active' : ''}}">
                                            <a class="text-[#3d405b]" href="/{{$keyword}}/{{$faq_type_item->type_keyword}}" target="_self" title="{{$faq_type_item->type_name}}">{{$faq_type_item->type_name}}</a>
                                        </li>
                                    @endforeach
                                </ul>
                            </div>
                        </div>
                    </div>
                    <div class="info__right flex-1 pb-20 pt-20 max-sm:pb-[50px] max-sm:pt-10">
                        <div class="mb-[50px] max-sm:mb-10">
                            <h1 class="mb-[30px] text-headline-2 text-[#333333] max-sm:mb-5 max-sm:text-headline-2-mb">
                                {{$article->faq_name}}
                            </h1>
                            <div class="content-format mb-10 max-sm:mb-[30px]">
                                {!! $article->faq_content !!}
                            </div>
                            <a href="/contact-us" class="flex items-center justify-center mx-auto block h-11 w-[200px] cursor-pointer rounded-xl bg-blue-linear-btn bg-[length:300%_100%] text-body-2 font-medium text-white duration-300 hover:scale-105 hover:bg-[100%_0] hover:duration-300 max-md:h-11 max-md:text-sm max-sm:mx-auto">
                                Contact Us
                            </a>
                        </div>
                        @if (count($related_faq) > 0)
                            <div>
                                <h3 class="mb-[30px] text-headline-3 text-[#333333] max-sm:mb-5 max-sm:text-headline-3-mb">
                                    {!! getCache('txt_related_questions') !!}
                                </h3>
                                <ul>
                                    @foreach($related_faq as $key => $related_faq_item)
                                        @php $typeOfArticle = $faqService->getTypeByID($related_faq_item['faq_type_id']); @endphp
                                        <li class="{{$key == count($related_faq) - 1 ? '' : 'mb-5 max-sm:mb-4'}}">
                                            <a href="/{{$keyword}}/{{$typeOfArticle->type_keyword}}/{{$related_faq_item->faq_keyword}}" target="_self" title="{{$related_faq_item->faq_name}}"
                                               class="flex items-center justify-between rounded-xl border border-solid border-[#E4E9F1] p-[15px] text-headline-4 font-normal text-color-text max-sm:gap-[10px] max-sm:text-body-1 hover:text-[#0A5AC8]">
                                                {{$key + 1}}. {!! $related_faq_item->faq_name !!} <img loading="lazy" src="{{assetS3('assets/frontend/images/faqs/arrow-next-icon.svg')}}" alt="{{$related_faq_item->faq_name}}" title="{{$related_faq_item->faq_name}}" />
                                            </a>
                                        </li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </section>
</main>
@include('shared.table-of-content-js')
@include('shared.footer')