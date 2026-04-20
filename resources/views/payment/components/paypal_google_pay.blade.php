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
                $google_pay = !empty($icon) ? $icon->google_pay : '';
            @endphp
            <div class="flex gap-[6px]">
                <img class="lg:w-[50px] lg:h-[30px]" src="{{$google_pay}}" loading="lazy"
                     alt="Google Pay" title="Google Pay" />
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
               <div id="button-google-container" class="w-full" style="width:100%"></div>
            </div>
            <input name="_gl" type="hidden" >
        </form>
    </div>
</div>
@php
    $ppSmartEnv = config('gateway.paypal_smart_buttons.environment');
    $gpayEnv = (is_string($ppSmartEnv) && strtolower($ppSmartEnv) === 'live') ? 'PRODUCTION' : 'TEST';
@endphp

<script src="https://pay.google.com/gp/p/js/pay.js"></script>
<script type="text/javascript">
    $(document).ready(function() {
        const borderDefaultColor = "#ddd";
        const borderSelectedColor = "#0174C3";

        var csrfToken = $('meta[name="csrf-token"]').attr('content');
        var isFirstChangePaypalGooglePay = true;

        async function initGooglePay() {
            try {
                if (!(window.google && paypal.Googlepay)) return;

                const baseRequest = { apiVersion: 2, apiVersionMinor: 0 };
                let paymentsClient = null;
                let allowedPaymentMethods = null;
                let merchantInfo = null;

                const googlePayConfig = await paypal.Googlepay().config();
                allowedPaymentMethods = googlePayConfig.allowedPaymentMethods;
                merchantInfo = googlePayConfig.merchantInfo;

                paymentsClient = new google.payments.api.PaymentsClient({
                    environment: "{{$gpayEnv}}",
                    paymentDataCallbacks: {
                        onPaymentAuthorized: paymentData => {
                            return new Promise(async (resolve, reject) => {
                                try {
                                    console.log('onPaymentAuthorized');
                                    $('#loading-bar').show();
                                    const res = await fetch('{{route("payment.create.paypal-google-pay")}}', {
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
                                    if (!res.ok) {
                                        resolve({ 
                                            transactionState: "ERROR",
                                            error: {
                                                reason: "PAYMENT_DATA_INVALID",
                                                message: "Unable to create PayPal order",
                                                intent: "PAYMENT_AUTHORIZATION"
                                            }
                                        });
                                        return;
                                    }
                                    
                                    const json = await res.json();
                                    const orderPaypalId = json.data;
                                    
                                    if (!orderPaypalId) {
                                        resolve({ 
                                            transactionState: "ERROR",
                                            error: {
                                                reason: "PAYMENT_DATA_INVALID",
                                                message: "No PayPal order ID received",
                                                intent: "PAYMENT_AUTHORIZATION"
                                            }
                                        });
                                        return;
                                    }

                                    let confirmResult;
                                    try {
                                        confirmResult = await paypal.Googlepay().confirmOrder({
                                            orderId: orderPaypalId,
                                            paymentMethodData: paymentData.paymentMethodData
                                        });
                                    } catch (confirmError) {
                                        console.error('PayPal confirmOrder error:', confirmError);
                                        $('#loading-bar').hide();
                                        
                                        let errorReason = "PAYMENT_DATA_INVALID";
                                        let errorMessage = "Payment validation failed";
                                        
                                        if (confirmError.message && confirmError.message.includes('VALIDATION_ERROR')) {
                                            errorReason = "PAYMENT_DATA_INVALID";
                                            errorMessage = "Card validation failed. Please try another payment method.";
                                        } else if (confirmError.message && confirmError.message.includes('AUTHENTICATION_FAILURE')) {
                                            errorReason = "PAYMENT_DATA_INVALID";
                                            errorMessage = "Card authentication failed. Please try another card.";
                                        }
                                        
                                        resolve({ 
                                            transactionState: "ERROR",
                                            error: {
                                                reason: errorReason,
                                                message: errorMessage,
                                                intent: "PAYMENT_AUTHORIZATION"
                                            }
                                        });
                                        return;
                                    }
                                    
                                    const { status } = confirmResult;
                                    console.log('status:', status);
                                    if (status === "APPROVED") {
                                        resolve({ transactionState: "SUCCESS" });
                                        $('#loading-bar').show();
                                        window.location.href = '{{route("payment.capture.paypal-google-pay")}}?gvctoken={{$gvcToken}}';
                                    } else if (status === "PAYER_ACTION_REQUIRED") {
                                        try {
                                            await paypal.Googlepay().initiatePayerAction({ orderId: orderPaypalId });
                                            resolve({ transactionState: "SUCCESS" });
                                            $('#loading-bar').show();
                                            window.location.href = '{{route("payment.capture.paypal-google-pay")}}?gvctoken={{$gvcToken}}';
                                        } catch (actionError) {
                                            console.error('Payer action error:', actionError);
                                            $('#loading-bar').hide();
                                            resolve({ 
                                                transactionState: "ERROR",
                                                error: {
                                                    reason: "PAYMENT_DATA_INVALID",
                                                    message: "Payment action failed",
                                                    intent: "PAYMENT_AUTHORIZATION"
                                                }
                                            });
                                        }
                                    } else {
                                        console.error('Unexpected PayPal order status:', status);
                                        $('#loading-bar').hide();
                                        resolve({ 
                                            transactionState: "ERROR",
                                            error: {
                                                reason: "PAYMENT_DATA_INVALID",
                                                message: "Payment could not be processed. Status: " + status,
                                                intent: "PAYMENT_AUTHORIZATION"
                                            }
                                        });
                                    }
                                } catch (err) {
                                    $('#loading-bar').hide();
                                    console.error('Unexpected error:', err);
                                    resolve({ 
                                        transactionState: "ERROR",
                                        error: {
                                            reason: "OTHER_ERROR",
                                            message: "An unexpected error occurred",
                                            intent: "PAYMENT_AUTHORIZATION"
                                        }
                                    });
                                }
                            });
                        }
                    }
                });

                const isReady = await paymentsClient.isReadyToPay({
                    ...baseRequest,
                    allowedPaymentMethods
                });

                if (isReady.result) {
                    const button = paymentsClient.createButton({
                        buttonSizeMode: 'fill',
                        onClick: async () => {
                            try {
                                const paymentDataRequest = {
                                    ...baseRequest,
                                    allowedPaymentMethods,
                                    merchantInfo,
                                    transactionInfo: {
                                        currencyCode: "USD",
                                        totalPriceStatus: "FINAL",
                                        totalPrice: "{{$orderTotal}}",
                                        totalPriceLabel: "Total"
                                    },
                                    callbackIntents: ["PAYMENT_AUTHORIZATION"]
                                };
                                await paymentsClient.loadPaymentData(paymentDataRequest);
                            } catch (err) {
                                console.error('Google Pay loadPaymentData error:', err);
                                $('#loading-bar').hide();
                            }
                        }
                    });
                    document.getElementById("button-google-container").appendChild(button);
                }
            } catch (e) {
                console.error('Google Pay init error', e);
            }
        }

        $('input[name="radioGroup"]').change(function() {
            if ($('#radioButton_{{$methodData->gateway_key}}').is(':checked')) {
                if (isFirstChangePaypalGooglePay) {
                    initGooglePay();
                    isFirstChangePaypalGooglePay = false;
                }
            }
        });
    });
</script>
