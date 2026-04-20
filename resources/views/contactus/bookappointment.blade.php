@include('shared.header')
<main>
    <section class="animate-[dropInBottom_1s_200ms_ease_backwards]">
        <div class="relative h-[680px] overflow-hidden px-4 max-sm:h-[500px]">
            @if(!$isMobile)
            <img loading="lazy" src="{{assetS3('assets/frontend/images/contact-us/contact-us-appointment-banner.png')}}" alt="Let's Get In Touch" title="Let's Get In Touch" class="absolute left-0 top-0 z-[-1] h-full w-full object-cover max-sm:hidden" width="1920" height="740" />
            @else
            <img loading="lazy" src="{{assetS3('assets/frontend/images/contact-us/contact-us-appointment-banner-mb.png')}}" alt="Let's Get In Touch" title="Let's Get In Touch" class="absolute left-0 top-0 z-[-1] hidden h-full w-full object-cover max-sm:block" width="375" height="640" />
            @endif
            <div class="relative mx-auto flex h-full max-w-[1304px]">
                @include('shared.breadcrumb')
                <div class="mt-[120px] w-full text-center max-sm:mt-10">
                    <h1 class="mb-[30px] text-headline-1 text-[#333] max-sm:mb-[10px] max-sm:text-headline-1-mb">
                        Let’s Get In Touch
                    </h1>
                    <p class="text-headline-4 font-normal max-sm:text-body-1 text-color-text">
                        <a href="/contact-us" target="_self" title="Contact our team" class="font-medium text-sea underline">Contact our team</a> via email or book an appointment with our experts
                    </p>
                </div>
            </div>
        </div>
    </section>
    <section class="relative pb-20 max-sm:pb-[50px]">
        <div class="absolute left-0 right-0 top-120 -z-[1] mx-auto max-sm:top-[65rem]" style={{$isMobile ? 'top:45rem' : 'top:32.5rem'}}>
            <img loading="lazy" src="{{assetS3('assets/frontend/images/contact-us/meet-our-bg.jpg')}}" alt="Contact Information" title="Contact Information" class="mx-auto" />
        </div>
        <div class="px-4">
            <div class="mx-auto -mt-[400px] -mt-lg[320px] max-w-[1304px]">
                <div class="mx-auto max-w-[1104px] overflow-hidden rounded-2xl max-[991px]:flex-col {{$isMobile ? 'shadow-[0px_10px_20px_-7px_#0A5AC833]' : ''}}">
                    @if(env('CALENDLY_WIDGET', ''))
                        <div class="calendly-inline-widget" data-url="{{env('CALENDLY_WIDGET', '')}}" style="min-width:320px;height:700px;"></div>
                        <script type="text/javascript" src="https://assets.calendly.com/assets/external/widget.js" async></script>
                    @endif
                </div>
                <div class="{{!$isMobile ? 'mt-[70px]' : ''}} {{--max-lg:mt-80--}}">
                    @include('contactus.list-office')
                </div>
            </div>
        </div>
    </section>
</main>
@include('shared.footer')