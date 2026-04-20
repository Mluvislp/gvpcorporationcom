<div class="mb-5">
    <div
        class="radioButton flex items-center gap-[15px] p-[15px] rounded-md border border-[#DDD] border-solid shadow-[0px_3px_7px_0px_rgba(0,0,0,0.10)] group/pointer cursor-pointer lg:p-[16px]">
        <input class="w-5 h-5 group-hover/pointer:cursor-pointer"
               type="radio"
               name="radioGroup"
               id="radioButton_{{$methodData->gateway_key}}"
               value="{{$methodData->gateway_key}}" />
        <label
            class="flex-1 group-hover/pointer:cursor-pointer lg:flex lg:items-center lg:justify-between gap-5"
            for="radioButton_{{$methodData->gateway_key}}">
            <div class="mb-2 lg:mb-0 text-[#333] text-sm lg:text-base">
                @if($addMethodNameDetailPayPalSmartButtonsCard)
                    {{$methodData->gateway_title . ' (PayPal)'}}
                @else
                    {{$methodData->gateway_title}}
                @endif
            </div>
            @php
                $icon = json_decode($methodData->gateway_icon);
                $icon_paypal = !empty($icon) ? $icon->paypal : '';
                $icon_visa_card = !empty($icon) ? $icon->visa_card : '';
                $icon_master_card = !empty($icon) ? $icon->master_card : '';
                $icon_amex_card = !empty($icon) ? $icon->amex_card : '';
                $icon_jcb = !empty($icon) ? $icon->jcb : '';
                $icon_discover = !empty($icon) ? $icon->discover : '';
            @endphp
            <div class="flex gap-[6px]" style="flex-wrap: wrap;">
                <img class="lg:w-[50px] lg:h-[30px]" src="{{$icon_paypal}}" loading="lazy"
                     alt="PayPal" title="PayPal" />
                <img class="lg:w-[50px] lg:h-[30px]" src="{{$icon_visa_card}}" loading="lazy"
                     alt="Visa card" title="Visa card" />
                <img class="lg:w-[50px] lg:h-[30px]" src="{{$icon_master_card}}" loading="lazy"
                     alt="Master card" title="Master card" />
                @php
                // <img class="lg:w-[50px] lg:h-[30px]" src="{{$icon_amex_card}}" loading="lazy"
                //      alt="Amex card" title="Amex card" />
                @endphp
                <img class="lg:w-[50px] lg:h-[30px]" src="{{$icon_jcb}}" loading="lazy"
                     alt="JCB" title="JCB" />
                <img class="lg:w-[50px] lg:h-[30px]" src="{{$icon_discover}}" loading="lazy"
                     alt="Discover" title="Discover" />
            </div>
        </label>
    </div>
    <div class="collapse-content hidden mt-[10px]" id="content_{{$methodData->gateway_key}}">

        <div class="hidden bg-[#f2dede] border-[#ebccd1] rounded border p-[10px] text-center text-sm lg:text-base mb-[10px]">
            <span class="text-red-600">

            </span>
        </div>

        <form id ="form_{{$methodData->gateway_key}}" method="post" action="{{route('payment.handle.paypal-direct')}}">
            <div class="border rounded-md border-[#ddd] p-[15px] lg:p-5 mb-[15px] lg:p-[20px]">
               <div id="paypal-button-container"></div>
            </div>
            <input name="_gl" type="hidden" >
        </form>
    </div>
</div>
<script type="text/javascript">
    $(document).ready(function() {
        const borderDefaultColor = "#ddd";
        const borderSelectedColor = "#0174C3";

        var csrfToken = $('meta[name="csrf-token"]').attr('content');
        var isFirstChangePaypalSmartButton = true;

        function initPayPalButton() {
            paypal.Buttons({
                fundingSource: paypal.FUNDING.CARD,
                style: {
                    layout: 'vertical',
                    color: 'black', 
                    shape: 'rect',
                    label: 'pay',
                    tagline: false
                },

                createOrder: function(data, actions) {
                    return new Promise(function(resolve, reject) {
                        $.ajax({
                            url: '{{route("payment.create.paypal-smart-button")}}',
                            method: 'POST',
                            data: {
                                gvctoken: "{{$gvcToken}}",
                                _gl: $('#anchorCrossDomain').attr('href').split("_gl=")[1],
                            },
                            beforeSend: function() {
                                $('#loading-bar').show();
                            },
                            headers: {
                                'X-CSRF-TOKEN': csrfToken
                            },
                            success: function(paypalRes) {
                                $('#loading-bar').hide();                                                            
                                if (paypalRes.data) {
                                    resolve(paypalRes.data);
                                } else {
                                    reject('Unable to create PayPal order');
                                }
                            },
                            error: function() {
                                $('#loading-bar').hide();
                                reject('Unable to create PayPal order');
                            }
                        });
                    });
                },
                onApprove: function(data, actions) {
                    $('#loading-bar').show();
                    window.location.href = '{{route("payment.capture.paypal-smart-button")}}?gvctoken={{$gvcToken}}';
                },
                onCancel: function(data) {
                    $('#loading-bar').hide();
                    $('button[name="continue"]').attr('disabled', false);
                },
                onError: function(err) {
                    console.error('PAYPAL ERROR: ' + err);
                }

            }).render('#paypal-button-container');
        }

        $('input[name="radioGroup"]').change(function() {
            if ($('#radioButton_{{$methodData->gateway_key}}').is(':checked')) {
                $('#btn-continue').hide();
                $('#btn-continue').prop('disabled', true);
                if (isFirstChangePaypalSmartButton) {
                    initPayPalButton();
                    isFirstChangePaypalSmartButton = false;
                }
            }
        });
    });
</script>
