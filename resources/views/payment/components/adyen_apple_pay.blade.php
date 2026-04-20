<link rel="stylesheet"
      href="https://checkoutshopper-live.cdn.adyen.com/checkoutshopper/sdk/6.5.0/adyen.css"
      integrity="sha384-uufhzWG2RuRQO7+XOvcalWqc1tuu9jdTMeO5nMwXTHB1p/EJuxTwRfhA3Q8aLEGe"
      crossorigin="anonymous">
<div class="mb-5">
    <div class="radioButton flex items-center gap-[15px] p-[15px] rounded-md border border-[#DDD] border-solid shadow-[0px_3px_7px_0px_rgba(0,0,0,0.10)] group/pointer cursor-pointer lg:p-[16px]">
        <input class="w-5 h-5 group-hover/pointer:cursor-pointer"
               type="radio"
               name="radioGroup"
               id="radioButton_{{$methodData->gateway_key}}"
               value="{{$methodData->gateway_key}}" />
        <label class="flex-1 group-hover/pointer:cursor-pointer lg:flex lg:items-center lg:justify-between gap-5"
               for="radioButton_{{$methodData->gateway_key}}">
            <div class="mb-2 lg:mb-0 text-[#333] text-sm lg:text-base">
                {{$methodData->gateway_title}}
            </div>
            @php
                $icon = json_decode($methodData->gateway_icon);
                $icon_gg_pay = !empty($icon) ? $icon->apple_pay : '';
            @endphp
            <div class="flex gap-[6px]">
                <img class="lg:w-[50px] lg:h-[30px]" src="{{$icon_gg_pay}}" loading="lazy" alt="Gooogle Pay" title="Gooogle Pay" />
            </div>
        </label>
    </div>
    <div class="collapse-content hidden mt-[10px]" id="content_{{$methodData->gateway_key}}">
        <div id="{{$methodData->gateway_key}}_payment_error_message" class="hidden bg-[#f2dede] border-[#ebccd1] rounded border p-[10px] text-center text-sm lg:text-base mb-[10px]">
            <span class="text-red-600"></span>
        </div>
        <form id ="form_{{$methodData->gateway_key}}" method="post" action="{{route('payment.handle.paypal-direct')}}">
            <div class="border rounded-md border-[#ddd] p-[15px] lg:p-5 mb-[15px] lg:p-[20px]" id="applePayButtonAdyen">
            </div>
        </form>
    </div>
</div>
<script type="text/javascript" src="https://d39s9vv5x4g84r.cloudfront.net/desktop/js/jquery.cluetip.js"></script>
<script type="text/javascript" src="https://d39s9vv5x4g84r.cloudfront.net/desktop/js/creditcard.js"></script>
<script src="https://checkoutshopper-live.cdn.adyen.com/checkoutshopper/sdk/6.5.0/adyen.js"
        integrity="sha384-XS7xTa1zeFadKWQceyCI+If+qgqSpiE2z7fnFJyznti1yloAmaxHFUkf3K8/Av0+"
        crossorigin="anonymous"></script>
<style>
    #applePayButtonAdyen .adyen-checkout__applepay__button {
        width: 100%;
    }
</style>
<script type="text/javascript">

    $(document).ready(function() {
        const borderDefaultColor = "#ddd";
        const borderSelectedColor = "#0174C3";

        var csrfToken = $('meta[name="csrf-token"]').attr('content');

        var isFirstChangeGGPay = true;
        $('input[name="radioGroup"]').change(function() {
            var csrfToken = $('meta[name="csrf-token"]').attr('content');

            if ($('#radioButton_{{$methodData->gateway_key}}').is(':checked')) {
                $('#btn-continue').hide();
                $('#btn-continue').prop('disabled', true);
                if (isFirstChangeGGPay) {
                    $('#loading-bar').show();
                    isFirstChangeGGPay = false;

                    init();

                    async function init() {
                        const configuration = {
                            locale: "en_US",
                            countryCode: "US",
                            environment: "{{config('gateway.adyen.environment')}}",
                            clientKey: "{{config('gateway.adyen.client_key')}}",
                        };

                        const {AdyenCheckout, ApplePay} = window.AdyenWeb;

                        try {
                            let dataFormAdyen;
                            const checkout = await AdyenCheckout(configuration);

                            let adyen_merchant_id = false;
                            $.ajax({
                                type: 'POST',
                                url: '{{route('payment.merchant-id.ad.apple-pay')}}',
                                data: {
                                    _token: csrfToken,
                                    gvctoken: '{{$gvcToken}}',
                                },
                                success: function (res) {
                                    if(res.success){
                                        adyen_merchant_id = res.data;
                                        const applePayComponent = {
                                            buttonColor: 'black',
                                            buttonType: 'pay',
                                            buttonSizeMode: 'fill',
                                            amount: {
                                                value: {{$orderTotal * 100}},
                                                currency: "USD",
                                            },
                                            configuration: {
                                                merchantId: adyen_merchant_id,
                                                merchantName: "{{config('gateway.adyen.merchant_account')}}",
                                            },
                                            countryCode: "US",
                                            onClick: (resolve, reject) => {
                                                resolve();
                                            },
                                            onAuthorized: async ({ authorizedEvent, billingAddress, deliveryAddress }, actions) => {
                                                actions.resolve();
                                            },
                                            onSubmit: (state, component, actions) => {
                                                $('#loading-bar').show();
                                                dataFormAdyen = dataFormAdyen = state.data;
                                                if (state.isValid) {
                                                    var formData = {
                                                        _token: csrfToken,
                                                        _gl: $('#anchorCrossDomain').attr('href').split("_gl=")[1],
                                                        gvctoken: '{{$gvcToken}}',
                                                        acceptHeader: navigator.userAgent,
                                                        screenWidth: window.screen.width,
                                                        screenHeight: window.screen.height,
                                                        javaEnabled: navigator.javaEnabled(),
                                                        timeZoneOffset: new Date().getTimezoneOffset(),
                                                        userAgent: navigator.userAgent,
                                                        language: navigator.language || navigator.userLanguage,
                                                        colorDepth: window.screen.colorDepth,
                                                        checkoutAttemptId: dataFormAdyen.paymentMethod.checkoutAttemptId,
                                                        type: dataFormAdyen.paymentMethod.type,
                                                        method_pay_token : dataFormAdyen.paymentMethod.applePayToken,
                                                    };

                                                    $.ajax({
                                                        type: 'POST',
                                                        url: '{{route('payment.handle.ad.apple-pay')}}',
                                                        data: formData,
                                                        success: function(res) {
                                                            $('#loading-bar').hide();
                                                            if(res.success) {
                                                                if (res.data.action) {
                                                                    applePay.handleAction(res.data.action);
                                                                } else if (res.data.url_hook) {
                                                                    actions.resolve({
                                                                        resultCode: res.data.resultCode
                                                                    });
                                                                    $('#loading-bar').show();
                                                                    window.location.href = res.data.url_hook;
                                                                }  else if (res.data.url_redirect_fail) {
                                                                    window.location.href = res.data.url_redirect_fail;
                                                                } else {
                                                                    console.log('3', res.data)
                                                                    let errorMessage = res.data.message;
                                                                    $('#{{$methodData->gateway_key}}_payment_error_message').removeClass('hidden');
                                                                    $("#{{$methodData->gateway_key}}_payment_error_message span").text(errorMessage);

                                                                    scrollToError();
                                                                }
                                                            }else{
                                                                if (res.data.url_redirect_fail) {
                                                                    window.location.href = res.data.url_redirect_fail;
                                                                }else{
                                                                    let errorMessage = "An error occurred while processing your payment.";
                                                                    $('#{{$methodData->gateway_key}}_payment_error_message').removeClass('hidden');
                                                                    $("#{{$methodData->gateway_key}}_payment_error_message span").text(errorMessage);

                                                                    scrollToError();S
                                                                }
                                                            }
                                                        },
                                                        error: function(xhr) {
                                                            $('#loading-bar').hide();
                                                            $('button[name="continue"]').attr('disabled', false);
                                                            if ( xhr.status === 500 || xhr.status === 400) {
                                                                try {
                                                                    var response = JSON.parse(xhr.responseText);
                                                                    var errorMessage = response.message;
                                                                    $('#{{$methodData->gateway_key}}_payment_error_message').removeClass('hidden');
                                                                    $("#{{$methodData->gateway_key}}_payment_error_message span").text(errorMessage);
                                                                    if(response.data) {
                                                                        if(response.data.redirect_link){
                                                                            $('#loading-bar').show();
                                                                            window.location.href = response.data.redirect_link;
                                                                        }
                                                                    }
                                                                } catch (error) {
                                                                    console.error("Error parsing: " + error);
                                                                }
                                                            } else if(xhr.status === 422) {
                                                                if(xhr.responseJSON) {
                                                                    var errorResponse = xhr.responseJSON;
                                                                    $.each(errorResponse.errors, function(key, value) {
                                                                        var inputName = "{{$methodData->gateway_key}}" + "_" + key;
                                                                        if(key === 'country'){
                                                                            var inputElement = $('select[name=' + inputName + ']');
                                                                        }else{
                                                                            var inputElement = $('input[name=' + inputName + ']');
                                                                        }
                                                                        inputElement.parent().find('.error_input').html(value);
                                                                    });
                                                                }
                                                            } else {
                                                                errorMessage = "An error occurred while processing your payment.";
                                                                $('#{{$methodData->gateway_key}}_payment_error_message').removeClass('hidden');
                                                                $("#{{$methodData->gateway_key}}_payment_error_message span").text(errorMessage);
                                                            }

                                                            scrollToError();
                                                        }
                                                    });
                                                }else{
                                                    $('#loading-bar').hide();
                                                    var errorMessage = "An error occurred while processing your payment.";
                                                    $('#{{$methodData->gateway_key}}_payment_error_message').removeClass('hidden');
                                                    $("#{{$methodData->gateway_key}}_payment_error_message span").text(errorMessage);
                                                }

                                            },
                                            onPaymentCompleted: (result, component) => {
                                                console.log("Payment Complete");
                                                console.log("Result:", result);
                                            },
                                            onPaymentFailed: (error, component) => {
                                                console.log("Payment Failed");
                                                console.log("Result:", error);
                                            },
                                            onError: (error) => {
                                                console.error('Error during payment submission. Error 3: ', error);
                                            }
                                        };

                                        const applePay = new ApplePay(checkout, applePayComponent);

                                        applePay
                                            .isAvailable()
                                            .then(() => {
                                                applePay.mount("#applePayButtonAdyen");
                                                $('#loading-bar').hide();
                                            })
                                            .catch((e) => {
                                                console.log("Apple Pay is not available:", e);
                                                $('#loading-bar').hide();
                                            });
                                    }else{
                                        errorMessage = "An error occurred while processing your payment.";
                                        $('#{{$methodData->gateway_key}}_payment_error_message').removeClass('hidden');
                                        $("#{{$methodData->gateway_key}}_payment_error_message span").text(errorMessage);
                                    }
                                },
                                error: function(xhr) {
                                    errorMessage = "An error occurred while processing your payment.";
                                    $('#{{$methodData->gateway_key}}_payment_error_message').removeClass('hidden');
                                    $("#{{$methodData->gateway_key}}_payment_error_message span").text(errorMessage);
                                }
                            });

                            function scrollToError() {
                                var methodSelected = $('input[name="radioGroup"]:checked');
                                var scrollPos = methodSelected.offset().top;

                                $('html, body').animate({
                                    scrollTop: scrollPos
                                }, 1000);
                            }
                        } catch (error) {
                            console.error('Error initializing Adyen Checkout:', error);
                        }
                    }
                }
            }
        });

        @if(session()->has("{$methodData->gateway_key}_gateway_key"))
            @if(session()->get("{$methodData->gateway_key}_gateway_key") == $methodData->gateway_key)
                var radioSelected = $('#radioButton_{{$methodData->gateway_key}}');
                radioSelected.attr('checked', true);
                var parentDiv = radioSelected.parent();
                $('.radioButton').css('border-color', borderDefaultColor);
                parentDiv.css('border-color', borderSelectedColor);

                var divContentId = '#content_'+'{{$methodData->gateway_key}}';
                $('.collapse-content').hide();
                $(divContentId).show();
            @endif
        @endif
    });
</script>
