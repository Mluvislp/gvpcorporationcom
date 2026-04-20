<div id="paymentSummaryWrapper" class="hidden" style="position: fixed; bottom: 0; left: 0;width: 100%; height: 100%; background: rgba(0,0,0,0.6)"></div>
<div class="lg:mb-[20px] lg:relative fixed bg-white rounded-md border border-[#ddd] shadow-[0_3px_7px_0_rgba(0,0,0,0.10)] py-5 px-[18px] overflow-hidden" id="paymentSummary"
style="bottom:0;width:100%;left:0; {{$isMobile ? 'border-bottom-right-radius:0;border-bottom-left-radius:0' : ''}}">
    <h3 class="text-base font-bold text-[#4D4D4D] text-center flex justify-center" style="gap:15px">
        <span id="paymentSummaryTitle">Payment Details</span>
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
        <svg class="hidden close-icon-payment" xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 18 18" fill="none">
            <path d="M16.8687 2.89375C17.3554 2.40705 17.3555 1.61795 16.8687 1.13125C16.382 0.644549 15.593 0.644549 15.1063 1.13125L9 7.2375L2.89375 1.13125C2.40705 0.64455 1.61795 0.644549 1.13125 1.13125C0.644549 1.61795 0.644549 2.40705 1.13125 2.89375L7.2375 9L1.13125 15.1062C0.64455 15.5929 0.644549 16.382 1.13125 16.8687C1.61795 17.3555 2.40705 17.3555 2.89375 16.8687L9 10.7625L15.1062 16.8687C15.5929 17.3554 16.382 17.3555 16.8687 16.8687C17.3555 16.382 17.3555 15.593 16.8687 15.1063L10.7625 9L16.8687 2.89375Z" fill="black" />
        </svg>
    </h3>
    <div class="mt-5 lg:block hidden" id="paymentSummaryContent">
        <div class="h-[1px] w-full bg-[#DDD] mt-4"></div>
        <div class="flex justify-between items-start gap-2  mt-4">
            <span class="text-[#4D4D4D] text-sm flex-shrink-0 whitespace-nowrap">Note For Payment</span>
            <span class="text-[#4D4D4D] text-sm text-right break-all flex-1 min-w-0 overflow-wrap-anywhere" style="word-break: break-word; overflow-wrap: break-word;">{{ isset($makepaymentData['note']) ? $makepaymentData['note'] : '' }}</span>
        </div>
        <div class="h-[1px] w-full bg-[#DDD] mt-4"></div>
        <div class="flex justify-between items-center mt-4">
            <span class="text-[#4D4D4D] text-sm">Amount</span>
            <span class="font-bold text-sm" style="color: {{$configData['color_code']['main_color']}}">$ {{ number_format($orderTotal, 2) }}</span>
        </div>
    </div>
</div>
<script type="text/javascript">
    const paymentSummaryContent = document.getElementById("paymentSummaryContent");
    const paymentSummaryWrapper = document.getElementById("paymentSummaryWrapper");
    const paymentSummaryTitle = document.getElementById("paymentSummaryTitle");
    const paymentSummary = document.getElementById("paymentSummary");

    const arrowTopIcon = paymentSummary.querySelector(".arrow-top");
    const closeIcon = paymentSummary.querySelector(".close-icon-payment");

    arrowTopIcon.addEventListener("click", function (e) {
        if (window.innerWidth < 1024) {
            paymentSummaryContent.classList.remove("hidden");
            arrowTopIcon.style.display = "none";
            paymentSummaryTitle.style.flex = "1";
            closeIcon.classList.remove("hidden");
            paymentSummaryWrapper.classList.remove("hidden");
        }
    });
    closeIcon.addEventListener("click", function (e) {
        if (window.innerWidth < 1024) {
            paymentSummaryContent.classList.add("hidden");
            arrowTopIcon.style.display = "block";
            paymentSummaryTitle.style.flex = "none";
            closeIcon.classList.add("hidden");
            paymentSummaryWrapper.classList.add("hidden");
        }
    });
</script>
