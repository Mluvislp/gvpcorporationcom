@include('shared.header')
<style>
    .tab-btn .active {
        display: none;
    }
    .tab-btn.activeTab .active,
    .tab-btn:hover .active {
        display: block;
    }
    .tab-btn.activeTab .inactive,
    .tab-btn:hover .inactive {
        display: none;
    }
</style>
<main>
    @include('shared.banner')
    <section class="animate-[dropInBottom_1s_200ms_ease_backwards]">
        <div class="relative">
            <img loading="lazy" class="absolute left-0 top-[112px] max-md:top-[44%] max-md:w-[250px]" src="{{assetS3('assets/frontend/images/homepage/global-pre-bg.png')}}" alt="Service" title="Service" />
            <div class="bg-global-pre-bg">
                <div class="mx-auto -mt-10 max-w-[1304px] translate-y-[-80px] max-md:-mt-[14px] max-md:translate-y-[-90px]">
                    <div>
                        <div class="max-lg:px-4">
                            <div class="no-scrollbar relative z-[2] flex w-fit gap-3 rounded-[16px_16px_0_0] bg-white p-4 text-lg font-medium leading-[26px] 
                            shadow-[1px_-17px_20px_-1px_rgba(0,0,0,0.1)] max-lg:w-full max-lg:overflow-x-scroll max-md:gap-[10px] max-md:p-[10px] max-md:text-base">
                                @foreach($services_index as $key => $type)
                                    <div onclick="openTab('tab-{{$key}}')" class="tab-btn group flex h-12 w-[200px] flex-shrink-0 cursor-pointer items-center justify-center gap-[10px]
                                    rounded-xl hover:bg-[rgba(10,_90,_200,_0.08)] max-md:h-11 max-md:w-auto max-md:gap-2 max-md:px-[10px]
                                    {{$key == 0 ? 'activeTab bg-[rgba(10,_90,_200,_0.08)]' : ''}}">
                                        <img loading="lazy" {{$isMobile ? 'width=22 height=22' : ''}} src="{{$type->type_icon}}" alt="{{$type->type_name_index}}" title="{{$type->type_name_index}}" class="inactive">
                                        <img loading="lazy" {{$isMobile ? 'width=22 height=22' : ''}} src="{{$type->type_icon_active}}" alt="{{$type->type_name_index}}" title="{{$type->type_name_index}}" class="active">
                                        <span class="tab-text bg-blue-linear bg-clip-text text-[#7E90AA] group-hover:bg-blue-linear group-hover:bg-clip-text group-hover:text-transparent
                                        {{$key == 0 ? 'text-transparent' : ''}}">{{$type->type_name_index}}</span>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                        @foreach($services_index as $key => $type)
                            <div id="tab-{{$key}}" class="tab-content {{$key !== 0 ? 'hidden' : ''}}">
                                <div class="relative z-[1] -mt-4 flex items-center gap-20 rounded-[0_16px_16px_16px] bg-white px-[100px]
                                py-[50px] shadow-[0px_4px_16px_0px_rgba(0,0,0,0.10);] max-[1304px]:rounded-[0_0_16px_16px] max-lg:px-12 max-lg:py-5
                                max-md:mt-[-10px] max-md:flex-col max-md:gap-[30px] max-md:px-4 max-md:py-[30px]">
                                    <div class="flex flex-col gap-y-[30px] text-color-text max-md:gap-y-5 sm:w-[484px]">
                                        {!!$type->type_content!!}
                                        {{--<div class="flex gap-3 max-xl:flex-col max-md:gap-2">
                                            <span class="text-xl font-medium max-md:text-lg">I am going to travel to</span>
                                            <form class="flex-1">
                                                <fieldset>
                                                    <div class="relative bg-white">
                                                        <select name="txtCountry" id="txtCountry" class="w-full appearance-none border-b border-[#7E90AA] bg-white pb-2 text-xl font-normal text-[#B5C3D8]
                                                        outline-none max-md:text-lg">
                                                            <option hidden value="">Select country</option>
                                                            @foreach($list_country as $item)
                                                                <option value="{{$item->country_code}}">{{$item->country_name}}</option>
                                                            @endforeach
                                                        </select>
                                                    </div>
                                                </fieldset>
                                            </form>
                                        </div>--}}
                                        <a href="/contact-us" target="_self" title="Get Information" class="flex items-center justify-center h-14 w-[200px] cursor-pointer rounded-xl bg-blue-linear-btn bg-[length:300%_100%] text-lg
                                        font-medium text-white duration-300 hover:scale-105 hover:bg-[100%_0] hover:duration-300 max-md:h-11 max-md:w-[163px] max-md:text-sm">
                                            Get Information
                                        </a>
                                    </div>
                                    <div class="relative mb-[30px] after:absolute after:left-0 after:right-0 after:top-[30px] after:-z-[1]
                                    after:m-auto after:h-full after:w-[calc(100%-80px)] after:rounded-xl after:bg-gradient-to-tr after:from-[#F00032_0%]
                                    after:to-[#FAB400_100%] after:opacity-15 after:content-[''] max-md:mb-[19px] max-md:after:top-[19px]">
                                        <img loading="lazy" class="rounded-2xl" src="{{assetS3('assets/frontend/images/homepage/visit-visas.jpg')}}" alt="Our Services" title="Our Services" loading="lazy" width="540" height="360" />
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
                {!! getCache('txt_homepage_our_team') !!}
            </div>
        </div>
    </section>
    {!! getCache('txt_homepage_our_value') !!}
    <section class="scroll-animate opacity-0">
        <div class="mx-auto max-w-[1304px] pb-20 max-[1304px]:px-4 max-xl:pb-[50px]">
            {!! getCache('txt_homepage_get_in_touch') !!}
            @if(count($insight_articles) > 0)
            <span class="mb-2 inline-block text-lg font-medium leading-[26px] text-[#7E90AA] max-md:mb-1" style="text-transform:uppercase">{!! getCache('txt_latest_update') !!}</span>
            <h2 class="mb-[50px] text-headline-1 text-[#333] max-xl:mb-[30px] max-sm:text-headline-1-mb">
                <span class="bg-blue-linear bg-clip-text text-transparent">Insights</span><br class="hidden max-md:block" />
                About Global Movement
            </h2>
            <div class="flex gap-10 max-xl:gap-5 max-md:flex-wrap max-md:justify-center max-md:gap-[30px]">
                @foreach($insight_articles as $article)
                    @php
                        $author = App\Models\VisaCorp\User::query()->where('user_id', '=', $article->article_user_id)->first();
                    @endphp
                    <div class="w-[408px] overflow-hidden rounded-2xl transition-all hover:scale-105 hover:shadow-[0_30px_15px_-20px_rgba(10,90,200,0.15)]">
                        <img loading="lazy" src="{{$article->article_icon}}" alt="{{$article->article_name}}" title="{{$article->article_name}}" />
                        <div class="bg-[#F5F8FD] px-[30px] py-5 pb-[30px] max-xl:p-[16px_20px_20px]">
                            <h3 class="mb-[10px] text-headline-3 text-color-text max-xl:text-headline-3-mb js_row js_max_data" data-row="1">
                                {{$article->article_name}}
                            </h3>
                            <div class="mb-[10px] flex items-center gap-[10px] max-xl:mb-2">
                                <span class="text-body-1 font-medium text-[#7E90AA] max-xl:text-body-2">{{$author ? $author->user_name : 'Author' }}</span>
                                <div class="h-4 w-px bg-[#d4d4d4]"></div>
                                <span class="text-body-1 text-[#A0A0A0] max-xl:text-body-2">Updated: {{date("M d,Y", $article->article_insert_time)}}</span>
                            </div>
                            <p class="mb-[10px] line-clamp-3 text-color-text max-xl:mb-2 js_row js_max_data" data-row="2">
                                {{$article->article_summary}}
                            </p>
                            <a href="/insights/{{$article->article_keyword}}" target="_self" title="{!! getCache('btn_read_more') !!}" class="flex items-center gap-[10px] text-base font-medium text-sea underline max-xl:gap-[6px] max-xl:text-sm max-xl:leading-5">
                                {!! getCache('btn_read_more') !!}
                                <div class="rounded-md bg-linear-menu-mb-bg px-[6px] py-[2px] max-xl:px-1">
                                    <img loading="lazy" src="{{assetS3('assets/frontend/images/icon/arrow-right-xs-icon.svg')}}" alt="{!! getCache('btn_read_more') !!}" title="{!! getCache('btn_read_more') !!}">
                                </div>
                            </a>
                        </div>
                    </div>
                @endforeach
            </div>
            <a href="/insights" class="mx-auto mt-[50px] flex h-14 w-[200px] cursor-pointer items-center justify-center gap-[10px] rounded-xl border-[2px] border-sea bg-transparent text-lg font-medium text-sea duration-300 hover:scale-105 hover:duration-300 max-xl:mt-[30px] max-md:h-11 max-md:w-[163px] max-md:gap-2 max-md:text-sm">
                {!! getCache('btn_see_more') !!}
                <img loading="lazy" src="{{assetS3('assets/frontend/images/icon/arrow-right-icon.svg')}}" alt="{!! getCache('btn_see_more') !!}" title="{!! getCache('btn_see_more') !!}">
            </a>
            @endif
        </div>
    </section>
</main>
<script>
    commands.push(function () {
        var myIntervalSelect2 = setInterval(function () {
            if($('#scriptLoadSelect2').length > 0) {
                clearInterval(myIntervalSelect2);
                $("#txtCountry").select2({
                    width: "100%",
                    dropdownCssClass: "custome-communication-dropdown",
                    selectionCssClass: "custome-country-select",
                    placeholder:"Select your country"
                });
            }
        }, 2000);
    });
</script>
@include('shared.footer')