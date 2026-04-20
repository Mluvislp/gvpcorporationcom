<div class="px-[15px]">
    <div class="flex items-center justify-center gap-5 mb-[30px] border-t border-solid border-[#E0DFDD] pt-[30px] mt-[30px]">
        @if(false)
            <span class="text-base font-medium text-[#0082DC] border-r border-solid border-[#E0DFDD] pr-5">Tiếng Việt</span>
            <svg class="lg:h-6" xmlns="http://www.w3.org/2000/svg" width="24" height="16" viewBox="0 0 24 16" fill="none">
                <path d="M24 0H0V16H24V0Z" fill="#DA251D"></path>
                <path d="M12 3.19995L9.17601 11.88L16.568 6.51995H7.43201L14.824 11.88L12 3.19995Z" fill="#FFFF00"></path>
            </svg>
        @endif
    </div>
    <div class="flex justify-between items-center mb-5">
        <div>
            <a class="mr-5 lg:mr-[30px] text-[#333] text-sm" href="{{$urlLocalSite['urlHome']}}/universal-terms-of-service" target="_blank">Terms</a>
            <a class="mr-5 lg:mr-[30px] text-[#333] text-sm" href="{{$urlLocalSite['urlHome']}}/legal-agreements" target="_blank">Agreements</a>
            <a class="text-[#333] text-sm" href="{{$urlLocalSite['urlHome']}}/privacy-policy" target="_blank">Privacy</a>
        </div>
        <div>
            <span class="text-[#333] text-sm">© 1997 - {{date("Y")}}</span>
        </div>
    </div>
    <div class="mb-[90px] lg:mb-10">
        <p class="text-sm text-[#333]">
            {!! $configData['footer_content'] !!}
        </p>
    </div>
</div>
