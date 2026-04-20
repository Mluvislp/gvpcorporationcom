@if(isset($banner))
    <section class="animate-[dropInBottom_1s_200ms_ease_backwards]">
        <div class="relative overflow-hidden px-4 {{$banner->banner_controller == 'index' ? 'h-[740px] max-sm:h-[640px]' : 'h-[680px] max-sm:h-[500px]'}}">
            <div class="mx-auto flex h-full max-w-[1304px]">
                @include('shared.breadcrumb')
                @if(!$isMobile)
                    <img src="{{assetS3('assets/frontend/images/homepage/homepage-banner.jpg')}}" alt="Banner" title="Banner"
                         class="absolute left-0 top-0 z-[-1] h-full w-full object-cover max-sm:hidden" width="1920" height="740" />
                @else
                    <img src="{{assetS3('assets/frontend/images/homepage/homepage-banner-mb.jpg')}}" alt="Banner" title="Banner"
                         class="absolute left-0 top-0 z-[-1] hidden h-full w-full object-cover max-sm:block" width="375" height="640" />
                @endif
                <div class="flex w-full items-center max-lg:items-center gap-3
                        {{$isMobile ? '' : 'justify-between'}}
                        {{$banner->banner_controller == 'index' ? 'max-lg:justify-end max-lg:flex-col-reverse max-lg:gap-[25px]' : 'max-lg:justify-start max-md:pt-10 max-lg:flex-col max-lg:gap-0'}}">
                    <div class="self-center">
                        {!! $banner->banner_title !!}
                    </div>
                    <div style="{{$banner->banner_controller == 'index' ? ($isMobile ? '' : 'margin-top:-80px') : ''}}"
                         class="relative flex-shrink-0 animate-[dropInRight_1s_200ms_ease_backwards] max-lg:mt-[50px] max-lg:before:h-[290px] max-lg:before:w-[290px] max-lg:after:h-[290px] max-lg:after:w-[290px]
                        {!! $banner->banner_image_prefix_class !!}
                        {{$banner->banner_controller == 'index' ? '' : 'lg:mt-5 max-lg:mt-[60px] max-md:w-[320px] max-lg:before:w-full max-lg:w-[640px]'}}">
                        <img src="{!! $banner->banner_image !!}" class="{{$banner->banner_controller == 'index' ? 'max-lg:w-[290px]' : ''}}" alt="Banner" title="Banner" />
                        {!! $banner->banner_content !!}
                    </div>
                </div>
            </div>
        </div>
    </section>
@endif