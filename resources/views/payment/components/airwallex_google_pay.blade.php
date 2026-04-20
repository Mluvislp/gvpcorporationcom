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
                $icon_gg_pay = !empty($icon) ? $icon->google_pay : '';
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
            <div class="border rounded-md border-[#ddd] p-[15px] lg:p-5 mb-[15px] lg:p-[20px]" id="googlePayButton">
            </div>
        </form>
    </div>
</div>
<script type="text/javascript" src="https://checkout.airwallex.com/assets/elements.bundle.min.js"></script>
<script type="text/javascript">
    Airwallex.init({
        env: '{{in_array(config('generate.site_environment'), ['sandbox','local']) ? 'demo' : 'prod'}}'
    });

    $(document).ready(function() {
        const borderDefaultColor = "#ddd";
        const borderSelectedColor = "#0174C3";

        var csrfToken = $('meta[name="csrf-token"]').attr('content');

        var isFirstChangeGGPay = true;
        $('input[name="radioGroup"]').change(function() {
            if ($('#radioButton_{{$methodData->gateway_key}}').is(':checked')) {
                $('#btn-continue').hide();
                $('#btn-continue').prop('disabled', true);
                if (isFirstChangeGGPay) {
                    $('#loading-bar').show();
                    isFirstChangeGGPay = false;

                    var formData = {
                        _token: csrfToken,
                        gvctoken: '{{$gvcToken}}',
                        _gl: $('#anchorCrossDomain').attr('href').split("_gl=")[1]
                    };

                    $.ajax({
                        type: 'POST',
                        url: '{{route('payment.handle.google-pay')}}',
                        data: formData,
                        success: function(data) {
                            if(data.success) {
                                const googlePayElement = Airwallex.createElement("googlePayButton", {
                                    intent_id: data.data.intent_id,
                                    client_secret: data.data.client_secret,
                                    countryCode: "US",
                                    origin: window.location.origin,
                                    billingAddressParameters: {
                                        format: 'MIN',
                                        phoneNumberRequired: false
                                    },
                                    billingAddressRequired: true,
                                    amount: {
                                        value: data.data.amount,
                                        currency: data.data.currency,
                                    },
                                    merchantInfo: {
                                        merchantName: 'gvp',
                                    },
                                    buttonColor: 'black',
                                    buttonType: 'pay',
                                    buttonRadius: 12,
                                    buttonSizeMode: 'fill',
                                });

                                const mountGooglePayElement = googlePayElement.mount("googlePayButton");

                                mountGooglePayElement.addEventListener('onReady', (event) => {
                                    $('#loading-bar').hide();
                                });

                                mountGooglePayElement.addEventListener('onSuccess', (event) => {
                                    $('#loading-bar').show();
                                    window.location.href = '{{route('payment.hook.google-pay')}}?gvctoken={{$gvcToken}}';
                                });

                                mountGooglePayElement.addEventListener('onError', (event) => {
                                    $('#loading-bar').show();
                                    window.location.href = '{{route('payment.hook.google-pay')}}?gvctoken={{$gvcToken}}';
                                });
                            }else{
                                $('#loading-bar').hide();
                                var errorMessage = "An error occurred while processing your payment.";
                                $('#{{$methodData->gateway_key}}_payment_error_message').removeClass('hidden');
                                $("#{{$methodData->gateway_key}}_payment_error_message span").text(errorMessage);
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
                        }
                    });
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
