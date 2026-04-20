<style>
    @media (max-width: 1023px) {
        .h-\[48px\] {
            height:48px;
        }
    }
    @media (min-width: 1024px) {
        .head-bg-local-site {
            background-image: url('{{$configData['background_image']}}');
        }
        .lg\:h-\[57px\] {
            height:57px;
        }
    }
</style>
<header class="w-full top-0 z-10 lg:z-30 bg-white lg:shadow-[py-3 shadow-[0px_3px_7px_0px_rgba(0,0,0,0.10)]">
    <div
        class="flex justify-center gap-[15px] py-3 shadow-[0px_3px_7px_0px_rgba(0,0,0,0.10)] lg:justify-start lg:max-w-[980px] lg:mx-auto lg:shadow-none lg:bg-no-repeat lg:bg-right lg:h-20 head-bg-local-site" >
        <div class="border-[#E0DFDD] pr-[15px]">
            <a href="{{$urlLocalSite['urlHome']}}" target="_blank">
                <img src="{{$configData['logo']}}" loading="lazy" class="lg:h-[57px] h-[48px]" />
            </a>
        </div>
    </div>
</header>
<div class="hidden lg:block mb-3 " style="background-color: {{$configData['color_code']['main_color']}}">
    <div class="text-sm font-bold max-w-[980px] mx-auto text-[#FFF] py-[12.5px]">
        {{$configData['note']}}
    </div>
</div>
