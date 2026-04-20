<div class="flex flex-wrap gap-2 border-b border-solid border-[#E0DFDD] pb-[30px] mb-[30px] mt-10">
    <img class="lg:w-[150px]" src="https://d3e5x5g6n8is1m.cloudfront.net/gvcglcom/visa-psv.svg" alt="Visa" title="Visa" loading="lazy" />
    <img class="lg:w-[125px]" src="https://d3e5x5g6n8is1m.cloudfront.net/gvcglcom/master-card-psv.svg" alt="Master card" title="Master card" loading="lazy" />
    <img class="lg:w-[150px]" src="https://d3e5x5g6n8is1m.cloudfront.net/gvcglcom/safe-key-psv.svg" alt="Safe key" title="Safe key" loading="lazy" />
    <img class="lg:w-[128px]" src="https://d3e5x5g6n8is1m.cloudfront.net/gvcglcom/pci-psv.svg" alt="PCI" title="PCI" loading="lazy" />
    <img class="lg:w-[92px]" src="https://d3e5x5g6n8is1m.cloudfront.net/gvcglcom/trusted-commerce-psv.svg" alt="Trusted commerce" title="Trusted commerce" loading="lazy" />
</div>
@if(false)
    <div class="flex items-center justify-center gap-5 mb-[30px]">
              <span
                  class="text-base font-medium text-[#0082DC] border-r border-solid border-[#E0DFDD] pr-5"
              >Tiếng Việt</span
              >
        <svg
            class="lg:h-6"
            xmlns="http://www.w3.org/2000/svg"
            width="24"
            height="16"
            viewBox="0 0 24 16"
            fill="none"
        >
            <path d="M24 0H0V16H24V0Z" fill="#DA251D" />
            <path
                d="M12 3.19995L9.17601 11.88L16.568 6.51995H7.43201L14.824 11.88L12 3.19995Z"
                fill="#FFFF00"
            />
        </svg>
    </div>
@endif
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
<div class="mb-[139px] lg:mb-10">
    <p class="text-sm text-[#333]">
       {!! $configData['footer_content'] !!}
    </p>
</div>
