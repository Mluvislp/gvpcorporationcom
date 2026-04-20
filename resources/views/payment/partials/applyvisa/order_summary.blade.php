<div id="orderSummaryWrap" style="z-index:998;" class="z-20 fixed bottom-0 pt-[15px] pb-[55px] lg:p-[10px] px-[15px] bg-white w-full shadow-[0px_-1px_10px_0px_rgba(0,0,0,0.10);] flex flex-col justify-between lg:relative lg:flex-1 lg:h-full overflow-y-scroll lg:overflow-auto lg:mb-8">
    <div>
        <h2 id="orderSummary" style="color: {{$configData['color_code']['title_text_color']}}" class="flex items-center justify-center gap-2 text-lg leading-[26px] font-bold mb-[10px] lg:text-sm">
            <span class="text-center">ORDER SUMMARY</span>
            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" class="lg:hidden arrow-top">
                <g clip-path="url(#clip0_30_10228)">
                    <circle cx="12" cy="12" r="12" fill="#EAEAEA" />
                    <path d="M6.74547 14.8722C7.11855 15.2247 7.70175 15.225 8.07521 14.873L12 11.1734L15.9248 14.873C16.2982 15.225 16.8815 15.2247 17.2545 14.8722C17.6592 14.49 17.6592 13.8461 17.2545 13.4638L12.6867 9.14871C12.3013 8.78462 11.6987 8.78462 11.3133 9.14871L6.74547 13.4638C6.3408 13.8461 6.3408 14.49 6.74547 14.8722Z" fill="#666666" />
                </g>
                <defs>
                    <clipPath id="clip0_30_10228">
                        <rect width="24" height="24" fill="white" />
                    </clipPath>
                </defs>
            </svg>
            <svg class="hidden close-icon" xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 18 18" fill="none">
                <path d="M16.8687 2.89375C17.3554 2.40705 17.3555 1.61795 16.8687 1.13125C16.382 0.644549 15.593 0.644549 15.1063 1.13125L9 7.2375L2.89375 1.13125C2.40705 0.64455 1.61795 0.644549 1.13125 1.13125C0.644549 1.61795 0.644549 2.40705 1.13125 2.89375L7.2375 9L1.13125 15.1062C0.64455 15.5929 0.644549 16.382 1.13125 16.8687C1.61795 17.3555 2.40705 17.3555 2.89375 16.8687L9 10.7625L15.1062 16.8687C15.5929 17.3554 16.382 17.3555 16.8687 16.8687C17.3555 16.382 17.3555 15.593 16.8687 15.1063L10.7625 9L16.8687 2.89375Z" fill="black" />
            </svg>
        </h2>

        <div class="popup-content hidden bg-white w-full lg:block lg:h-full" id="popupContent">

            @if(existAndNotEmpty($orderData, 'group_applicant'))
                <div class="flex justify-between border-b pb-2 mb-2 border-dashed border-[#CCC]">
                <span class="text-sm text-[#000] font-bold lg:text-xs lg:leading-[18px]">{{$configData['label']['number_of_visa']}}
                    <strong id="summary-tooltip-1" class="text-[#DF1F26]">[?]</strong></span>
                    <span class="text-sm text-[#333] lg:text-xs lg:leading-[18px]">{{$orderData['group_applicant']['name']}}</span>
                </div>
            @endif

            @if(existAndNotEmpty($orderData, 'visa_type'))
                <div class="flex justify-between gap-[10px] border-b pb-2 mb-2 border-dashed border-[#CCC]">
                <span class="text-sm text-[#000] font-bold lg:text-xs lg:leading-[18px] whitespace-nowrap">{{$configData['label']['type_of_visa']}}
                    <strong id="summary-tooltip-2" class="text-[#DF1F26]">[?]</strong></span>
                    <span class="text-sm text-right text-[#333] lg:text-xs lg:leading-[18px]">{{$orderData['visa_type']['name']}}</span>
                </div>
            @endif

            @if(existAndNotEmpty($orderData, 'port'))
                @if(existAndNotEmpty($orderData['port'], 'port_type_name') && $configData['label']['transportation_method'])
                    <div class="flex justify-between gap-[10px] border-b pb-2 mb-2 border-dashed border-[#CCC]">
                        <span
                        class="text-sm text-[#000] font-bold lg:text-xs lg:leading-[18px] whitespace-nowrap">{{$configData['label']['transportation_method']}}
                    <strong id="summary-tooltip-3" class="text-[#DF1F26]">[?]</strong></span>
                        <span class="text-sm text-right text-[#333] lg:text-xs lg:leading-[18px]">{{$orderData['port']['port_type_name']}}</span>
                    </div>
                @endif

                @if(existAndNotEmpty($orderData['port'], 'port_detail') && $configData['label']['port_of_arrival'] && $orderData['port']['port_detail']['name'])
                    <div class="flex justify-between gap-[10px] border-b pb-2 mb-2 border-dashed border-[#CCC]">
                    <span class="text-sm text-[#000] font-bold lg:text-xs lg:leading-[18px] whitespace-nowrap">{{$configData['label']['port_of_arrival']}}
                    <strong id="summary-tooltip-4" class="text-[#DF1F26]">[?]</strong></span>
                            <span class="text-sm text-right text-[#333] lg:text-xs lg:leading-[18px]">{{$orderData['port']['port_detail']['name']}}</span>
                        </div>
                @endif
                @if(isset($orderData['rest_data']['arrivalBorderCountryName']) && $orderData['rest_data']['arrivalBorderCountryName'])
                    <div class="flex justify-between gap-[10px] border-b pb-2 mb-2 border-dashed border-[#CCC]">
                        <span class="text-sm text-[#000] font-bold lg:text-xs lg:leading-[18px] whitespace-nowrap">From country
                            <strong id="summary-tooltip-9" class="text-[#DF1F26]">[?]</strong></span>
                        <span class="text-sm text-right text-[#333] lg:text-xs lg:leading-[18px]">{{$orderData['rest_data']['arrivalBorderCountryName']}}</span>
                    </div>
                @endif
                @if($configData['label']['port_of_arrival'] && isset($orderData['rest_data']['arrivalBorderPortName']) && $orderData['rest_data']['arrivalBorderPortName'])
                    <div class="flex justify-between gap-[10px] border-b pb-2 mb-2 border-dashed border-[#CCC]">
                <span class="text-sm text-[#000] font-bold lg:text-xs lg:leading-[18px] whitespace-nowrap">{{$configData['label']['port_of_arrival']}}
                    <strong id="summary-tooltip-4" class="text-[#DF1F26]">[?]</strong></span>
                        <span class="text-sm text-right text-[#333] lg:text-xs lg:leading-[18px]">{{$orderData['rest_data']['arrivalBorderPortName']}}</span>
                    </div>
                @endif
            @endif

            @if(existAndNotEmpty($orderData, 'visa_service_fee'))
                <div class="flex justify-between flex-col gap-[6px] border-b pb-2 mb-2 border-dashed border-[#CCC]">
                <span class="text-sm text-[#000] font-bold lg:text-xs lg:leading-[18px] whitespace-nowrap">{{$configData['label']['visa_service_fees']}}
                <strong style="{{$configData['tooltip']['visa_service_fee'] != '' ? '' : 'display: none'}}" id="summary-tooltip-10" class="text-[#DF1F26]">[i]</strong> </span>
                    @foreach($orderData['visa_service_fee'] as $index => $service_fee)
                        <div class="flex gap-[10px] justify-between text-sm text-[#333] lg:text-xs lg:leading-[18px]">
                            <span>@if($configData['version_menu_mobile']['version'] !== 2){{$index+1}}. @endif{{$service_fee['name']}}</span>
                            @php
                                $priceNum = preg_replace("/[^0-9.]/", "", $service_fee['fee']);
                                $priceStr = "";
                                if(startsWith($service_fee['fee'], '-')){
                                	$priceStr.="-";
                                }
                                $priceStr .= "$";
                                $priceStr.= fPrice($priceNum);
                                if ($index == 0) $visaServicePriceOriginal = $priceNum;
                            @endphp
                            <span @if(startsWith($service_fee['fee'], '-')) style="color: red" @endif>{{$priceStr}}</span>
                        </div>
                    @endforeach
                </div>
            @endif

            @if(existAndNotEmpty($orderData, 'discount_visa_service'))
                @if(existAndNotEmpty($orderData['discount_visa_service'], 'discount'))
                <div class="flex justify-between gap-[10px] border-b pb-2 mb-2 border-dashed border-[#CCC] text-sm lg:text-xs">
                    <span class=" text-[#000] font-bold  lg:leading-[18px] whitespace-nowrap">{{$orderData['discount_visa_service']['name']}}</span>
                    <span class="lg:text-xs" style="color: red">-${{fPrice($orderData['discount_visa_service']['discount'])}}</span>
                </div>
                @endif
            @endif

            @if(existAndNotEmpty($orderData, 'discount_promotion'))
                @if(existAndNotEmpty($orderData['discount_promotion'], 'discount'))
                    <div class="flex justify-between gap-[10px] border-b pb-2 mb-2 border-dashed border-[#CCC] text-sm lg:text-xs">
                        <span class=" text-[#000] font-bold  lg:leading-[18px] whitespace-nowrap">{{$orderData['discount_promotion']['name']}}</span>
                        <span class="lg:text-xs" style="color: red">-${{fPrice($orderData['discount_promotion']['discount'])}}</span>
                    </div>
                @endif
            @endif
            @if(existAndNotEmpty($orderData, 'purpose_of_visit'))
                <div class="flex justify-between gap-[10px] border-b pb-2 mb-2 border-dashed border-[#CCC]">
                    <span class="text-sm text-[#000] font-bold lg:text-xs lg:leading-[18px] whitespace-nowrap">{{$configData['label']['purpose_of_visit']}}
                        <strong id="summary-tooltip-8" class="text-[#DF1F26]">[?]</strong>
                    </span>
                    <span class="text-sm text-right text-[#333] lg:text-xs lg:leading-[18px]">{{$orderData['purpose_of_visit']}}</span>
                </div>
            @endif
            @if(existAndNotEmpty($orderData, 'total_visa_services_fee_in_view') && isset($configData['label']['total_visa_services_fee']) && $configData['label']['total_visa_services_fee'] != '')
                @if(isset($visaServicePriceOriginal))
                    @if($visaServicePriceOriginal != $orderData['total_visa_services_fee_in_view'])
                        <div class="flex justify-between gap-[10px] border-b pb-2 mb-2 border-dashed border-[#CCC]">
                            <span class="text-sm text-[#000] font-bold lg:text-xs lg:leading-[18px] whitespace-nowrap">{{$configData['label']['total_visa_services_fee']}}</span>
                            <span>${{fPrice($orderData['total_visa_services_fee_in_view'])}}</span>
                        </div>
                    @endif
                @endif
            @endif
            @if(existAndNotEmpty($orderData, 'visa_service_fee'))
                <div class="flex justify-between flex-col gap-[6px] border-b pb-2 mb-2 border-dashed border-[#CCC]">
                <span class="text-sm text-[#000] font-bold lg:text-xs lg:leading-[18px] whitespace-nowrap">Processing Time
                    <strong id="summary-tooltip-5" class="text-[#DF1F26]">[i]</strong></span>
                    <div class="flex gap-[10px] justify-between text-sm text-[#333] lg:text-xs lg:leading-[18px]">
                        <span>{{$orderData['processing_time']['name']}}</span>
                        <span>${{fPrice($orderData['processing_time']['fee'] * $orderData['group_applicant']['number'])}}</span>
                    </div>
                </div>
            @endif

            @if(existAndNotEmpty($orderData, 'total_services_fee_in_view'))
                <div class="flex justify-between gap-[10px] border-b pb-2 mb-2 border-dashed border-[#CCC]">
                <span class="text-sm text-[#000] font-bold lg:text-xs lg:leading-[18px] whitespace-nowrap">{{$configData['label']['total_service_fees']}}</span>
                    <span style="color:{{$configData['color_code']['number_color']}};"
                          class="text-lg leading-[26px] font-bold text-right text-[#F93] lg:text-base lg:leading-4">{{$siteId == 99 && $ipCountryCode == 'AU' ? 'US$ ' : '$'}}{{fPrice($orderData['total_services_fee_in_view'])}}</span>
                </div>
            @endif

            @if(count($orderData['applicants']) > 0)
                <div class="flex justify-between flex-col gap-[6px] border-b pb-2 mb-2 border-dashed border-[#CCC]">
                    <span class="text-sm text-[#333] font-bold lg:text-xs lg:leading-[18px]">{{$configData['site_name']}}
                        {{$configData['label']['government_admin_fee']}}
                        <strong id="summary-tooltip-6" class="text-[#DF1F26]">{{$configData['site_code'] != "AU" ? '[?]' : '[i]'}}</strong></span>
                    @foreach($orderData['applicants'] as $index => $applicant)
                        <div class="flex gap-[10px] justify-between text-sm text-[#333] lg:text-xs lg:leading-[18px]">
                            <span>{{$index+1}}. {{$applicant['country_name']}}</span>
                            <span style="flex-shrink:0">${{fPrice($applicant['government_fee'])}}<a href="{{$urlLocalSite['urlVisaFees']}}" target="_blank" class="text-[#0082DC]"> Details</a></span>
                        </div>
                    @endforeach
                </div>
            @endif

            @if(count($orderData['visa_extra_service']) > 0)
                @foreach($orderData['visa_extra_service'] as $extra_service)
                    <div class="flex justify-between flex-col gap-[6px] border-b pb-2 mb-2 border-dashed border-[#CCC]">
                        <span class="text-sm text-[#333] font-bold lg:text-xs lg:leading-[18px] whitespace-nowrap">{{$extra_service['name']}}</span>
                        <div class="flex gap-[10px] justify-between text-sm text-[#333] lg:text-xs lg:leading-[18px]">
                            <span>
                                ${{fPrice($extra_service['listed_price'])}} x {{$orderData['group_applicant']['number']}}
                            </span>
                            <span>
                                @if(
                                    ($extra_service['name'] !== 'Airport Fast Track' || $orderData['group_applicant']['number'] >= 5) && 
                                    $extra_service['listed_price'] !== $extra_service['price']
                                )
                                <span class="line-through text-[#767676]">
                                    ${{fPrice($extra_service['listed_price'] * $orderData['group_applicant']['number'])}}
                                </span>
                                @endif
                                ${{fPrice($extra_service['price'] * $orderData['group_applicant']['number'])}}
                            </span>
                        </div>
                    </div>
                @endforeach
            @endif
            @if(existAndNotEmpty($orderData, 'insurrance'))
                <div class="flex justify-between flex-col gap-[6px] border-b pb-2 mb-2 border-dashed border-[#CCC]">
                    <span class="text-sm text-[#333] font-bold lg:text-xs lg:leading-[18px] whitespace-nowrap">
                        Travel Insurance
                        <strong id="summary-tooltip-7" class="text-[#DF1F26]">[?]</strong>
                    </span>
                    <div class="flex gap-[10px] justify-between text-sm text-[#333] lg:text-xs lg:leading-[18px]">
                    <span>
                        ${{fPrice($orderData['insurranceDefaultFee'])}} x {{$orderData['group_applicant']['number']}}
                    </span>
                        <span>
                        <span class="line-through text-[#767676]">
                            ${{fPrice($orderData['insurranceDefaultFee'] * $orderData['group_applicant']['number'])}}
                        </span>
                        ${{fPrice($orderData['insurranceTotalFee'])}}
                    </span>
                    </div>
                </div>
            @endif
            @if(existAndNotEmpty($orderData, 'discount_extra_service'))
                @if(existAndNotEmpty($orderData['discount_extra_service'], 'discount'))
                    <div class="flex justify-between gap-[10px] border-b pb-2 mb-2 border-dashed border-[#CCC] text-sm lg:text-xs">
                        <span class=" text-[#000] font-bold  lg:leading-[18px] whitespace-nowrap">
                            {{$orderData['discount_extra_service']['name']}}
                        </span>
                        <strong class="lg:text-xs" style="color:#DF1F26">
                            -${{fPrice($orderData['discount_extra_service']['discount'])}}
                        </strong>
                    </div>
                @endif
            @endif
            @if(isset($orderData['visa_addon_service']) && count($orderData['visa_addon_service']) > 0)
                @foreach($orderData['visa_addon_service'] as $addon_service)
                    <div class="flex justify-between flex-col gap-[6px] border-b pb-2 mb-2 border-dashed border-[#CCC]">
                        <span class="text-sm text-[#333] font-bold lg:text-xs lg:leading-[18px] whitespace-nowrap">{{$addon_service['name']}}</span>
                        <div class="flex gap-[10px] justify-between text-sm text-[#333] lg:text-xs lg:leading-[18px]">
                            <span>
                                ${{fPrice($addon_service['price'])}} x {{$orderData['group_applicant']['number']}}
                            </span>
                            <span>
                                ${{fPrice($addon_service['price'] * $orderData['group_applicant']['number'])}}
                            </span>
                        </div>
                    </div>
                @endforeach
            @endif
            @if(isset($orderData['other_fee']) && count($orderData['other_fee']) > 0)
                @foreach($orderData['other_fee'] as $otherFee)
                @if($otherFee['name'] !== 'Arrival Card')
                    <div class="flex justify-between gap-[10px] border-b pb-2 mb-2 border-dashed border-[#CCC] text-sm lg:text-xs">
                        <span class=" text-[#000] font-bold  lg:leading-[18px] whitespace-nowrap">
                            {{$otherFee['name']}} x {{$otherFee['quantity']}}
                        </span>
                        <span>
                            ${{fPrice($otherFee['fee'] * $otherFee['quantity'])}}
                        </span>
                    </div>
                @else
                    <div class="flex justify-between flex-col gap-[6px] border-b pb-2 mb-2 border-dashed border-[#CCC]">
                        <span class="text-sm text-[#333] font-bold lg:text-xs lg:leading-[18px] whitespace-nowrap">{{$configData['site_name'].' '.$otherFee['name']}}</span>
                        <div class="flex gap-[10px] justify-between text-sm text-[#333] lg:text-xs lg:leading-[18px]">
                            <span>
                                ${{fPrice($otherFee['fee'])}} x {{$otherFee['quantity']}}
                            </span>
                            <span>
                                ${{fPrice($otherFee['fee'] * $otherFee['quantity'])}}
                            </span>
                        </div>
                    </div>
                @endif
                @endforeach
            @endif
            @if(existAndNotEmpty($orderData, 'total_discount'))
                <div class="flex justify-between gap-[10px] border-b pb-2 mb-2 border-dashed border-[#CCC] text-sm lg:text-xs">
                    <span class=" text-[#000] font-bold  lg:leading-[18px] whitespace-nowrap">
                        Total Discount
                    </span>
                    <strong class="lg:text-xs" style="color:#DF1F26">
                        -${{fPrice($orderData['total_discount'])}}
                    </strong>
                </div>
            @endif
            @php
                $promotionCodeCondition = false;
                if(existAndNotEmpty($orderData, 'discount_promotion')){
                    if (existAndNotEmpty($orderData['discount_promotion'], 'code')) $promotionCodeCondition = true;
                }
            @endphp
            <div class="flex justify-between gap-[10px] {{$promotionCodeCondition ? "border-b pb-2 mb-2" : ''}}">
                <span class="text-sm text-[#000] font-bold lg:text-xs lg:leading-[18px] whitespace-nowrap">Total</span>
                <span class="text-sm text-[#000] font-bold lg:text-xs lg:leading-[18px] text-right">{{$siteId == 99 && $ipCountryCode == 'AU' ? 'US$ ' : '$'}}{{fPrice($orderTotal)}}</span>
            </div>
            @if($promotionCodeCondition)
                <div class="flex justify-between gap-[10px]">
                    <strong style="color:#df1f26;font-size:12px;">
                        Promo code {{$orderData['discount_promotion']['code']}} was successfully applied!
                    </strong>
                </div>
            @endif

        </div>
    </div>
</div>

<script src="https://unpkg.com/@popperjs/core@2/dist/umd/popper.min.js"></script>
<script src="https://unpkg.com/tippy.js@6/dist/tippy-bundle.umd.js"></script>
<script type="text/javascript">
    tippy("#summary-tooltip-1", {
        content: "{{$configData['tooltip']['number_of_visa']}}",
        placement: "auto",
    });
    tippy("#summary-tooltip-2", {
        content: "{{$configData['tooltip']['type_of_visa']}}",
        placement: "auto",
    });
    tippy("#summary-tooltip-3", {
        content: "{{$configData['tooltip']['transportation_method']}}",
        placement: "auto",
    });
    tippy("#summary-tooltip-4", {
        content: "{{$configData['tooltip']['port_of_arrival']}}",
        placement: "auto",
    });
    tippy("#summary-tooltip-5", {
        content: "{{$configData['tooltip']['processing_time']}}",
        placement: "auto",
    });
    tippy("#summary-tooltip-6", {
        content: "{!! $configData['tooltip']['government_admin_fee'] !!}",
        placement: "auto",
    });
    tippy("#summary-tooltip-7", {
        content: "{{$configData['tooltip']['covid_insurance']}}",
        placement: "auto",
    });
    tippy("#summary-tooltip-8", {
        content: "{{$configData['tooltip']['purpose_of_visit']}}",
        placement: "auto",
    });
    tippy("#summary-tooltip-9", {
        content: "{{$configData['tooltip']['border_from_country']}}",
        placement: "auto",
    });
    tippy("#summary-tooltip-10", {
        content: "{{$configData['tooltip']['visa_service_fee']}}",
        placement: "auto",
    });

</script>
<script type="text/javascript">
    const contentDivs = document.querySelectorAll(".collapse-content");
    const popupContent = document.getElementById("popupContent");

    const orderSummary = document.getElementById("orderSummary");
    const arrowTopIcon = orderSummary.querySelector("arrow-top");
    const orderSummaryWrap = document.getElementById("orderSummaryWrap");

    orderSummary.querySelector("svg").addEventListener("click", function (e) {
        popupContent.classList.add("open");
        if (window.innerWidth < 1024) {
            if (popupContent.classList.contains("open")) {
                popupContent.style.display = "block";
                orderSummaryWrap.style.height = "100%";
                this.parentElement.classList.add("pb-[15px]", "pl-[40px]");
                orderSummary.querySelector('span').classList.add("flex-1");
                this.style.display = "none";
                orderSummary.querySelector(".close-icon").style.display = "block";
            }
        }
    });
</script>
