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
                {{$methodData->gateway_title}}
            </div>
            @php
                $icon = json_decode($methodData->gateway_icon);
                $apple_pay = !empty($icon) ? $icon->apple_pay : '';
            @endphp
            <div class="flex gap-[6px]">
                <img class="lg:w-[50px] lg:h-[30px]" src="{{$apple_pay}}" loading="lazy"
                     alt="Apple Pay" title="Apple Pay" />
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
               <div id="applepay-container" class="w-full" style="width:100%; --apple-pay-button-height: 40px;"></div>
            </div>
            <input name="_gl" type="hidden" >
        </form>
    </div>
</div>
@php
    $ppSmartEnv = config('gateway.paypal_smart_buttons.environment');
    $appleEnv = (is_string($ppSmartEnv) && strtolower($ppSmartEnv) === 'live') ? 'PRODUCTION' : 'TEST';
@endphp

<script src="https://applepay.cdn-apple.com/jsapi/1.latest/apple-pay-sdk.js"></script>
<script type="text/javascript">
    $(document).ready(function() {
        var csrfToken = $('meta[name="csrf-token"]').attr('content');
        var isFirstChangePaypalApplePay = true;

        function canUseApplePay() {
            return (
                window.ApplePaySession &&
                ApplePaySession.supportsVersion(4) &&
                ApplePaySession.canMakePayments()
            );
        }

        async function initApplePay() {
            try {
                if (!window.ApplePaySession) {
                    console.error('This device does not support Apple Pay');
                    $('#loading-bar').hide();
                    return;
                }
                if (!ApplePaySession.canMakePayments()) {
                    console.error('This device is not capable of making Apple Pay payments');
                    $('#loading-bar').hide();
                    return;
                }

                const applepay = paypal.Applepay();
                const applepayConfig = await applepay.config();

                if (applepayConfig.isEligible) {
                    document.getElementById("applepay-container").innerHTML = '<apple-pay-button id="btn-apple" buttonstyle="black" type="pay" style="width: 100%;" locale="en">';
                }

                $('#loading-bar').hide();

                const paymentRequest = {
                    countryCode: applepayConfig.countryCode,
                    merchantCapabilities: applepayConfig.merchantCapabilities,
                    supportedNetworks: applepayConfig.supportedNetworks,
                    currencyCode: 'USD',
                    requiredShippingContactFields: [],
                    requiredBillingContactFields: ['postalAddress'],
                    total: {
                        label: "UAE Immigration Services",
                        type: 'final',
                        amount: "{{$orderTotal}}",
                    },
                };

                const applePayBtn = document.getElementById('btn-apple');
                if (applePayBtn) {
                    applePayBtn.style.setProperty('--apple-pay-button-height', '40px');
                    
                    const container = document.getElementById('applepay-container');
                    if (container) {
                        container.style.setProperty('--apple-pay-button-height', '40px');
                    }
                } else {
                    console.error('Apple Pay button not found');
                    return;
                }

                let applePayRunning = false;
                if (!canUseApplePay()) {
                    console.error('Apple Pay is not supported on this device');
                    applePayBtn.style.display = 'none';
                }

                applePayBtn.addEventListener('click', async function() {
                    if (applePayRunning) return;
                    applePayRunning = true;

                    let session;
                    try {
                        session = new ApplePaySession(4, paymentRequest);

                        session.onvalidatemerchant = async function(event) {
                            try {
                                const validateResult = await applepay.validateMerchant({
                                    validationUrl: event.validationURL,
                                });
                                session.completeMerchantValidation(validateResult.merchantSession);
                            } catch (validateError) {
                                session.abort();
                                applePayRunning = false;
                            }
                        };

                        session.onpaymentauthorized = async function(event) {
                            try {
                                $('#loading-bar').show();
                                const res = await fetch('{{route("payment.create.paypal-apple-pay")}}', {
                                    method: 'POST',
                                    headers: {
                                        'Content-Type': 'application/json',
                                        'X-CSRF-TOKEN': csrfToken,
                                    },
                                    body: JSON.stringify({
                                        gvctoken: "{{$gvcToken}}",
                                        _gl: $('#anchorCrossDomain').attr('href').split("_gl=")[1],
                                    })
                                });
                                $('#loading-bar').hide();
                                if (!res.ok) throw new Error('Unable to create PayPal order');
                                const json = await res.json();
                                const orderPaypalId = json.data;
                                if (!orderPaypalId) throw new Error('No PayPal order ID received');

                                await applepay.confirmOrder({
                                    orderId: orderPaypalId,
                                    token : event.payment.token,
                                    billingContact : event.payment.billingContact
                                });
                                window.location.href = '{{route("payment.capture.paypal-apple-pay")}}?gvctoken={{$gvcToken}}';
                            } catch (err) {
                                $('#loading-bar').hide();
                                console.error(err);
                                session.completePayment(ApplePaySession.STATUS_FAILURE);
                                applePayRunning = false;
                            }
                        };

                        session.oncancel = function() {
                            console.log('Payment canceled');
                            applePayRunning = false;
                        };

                        session.begin();
                    } catch (err) {
                        console.error(err);
                        try { session && session.abort(); } catch (_) {}
                        applePayRunning = false;
                    }
                });
            } catch (e) {
                console.error('Apple Pay init error', e);
                $('#loading-bar').hide();
            }
        }

        $('input[name="radioGroup"]').change(function() {
            if ($('#radioButton_{{$methodData->gateway_key}}').is(':checked')) {
                if (isFirstChangePaypalApplePay) {
                    $('#loading-bar').show();
                    initApplePay();
                    isFirstChangePaypalApplePay = false;
                }
            }
        });
    });
</script>


