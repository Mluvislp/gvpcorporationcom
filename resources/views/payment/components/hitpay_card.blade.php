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
                $icon_visa_card = !empty($icon) ? $icon->visa_card : '';
                $icon_master_card = !empty($icon) ? $icon->master_card : '';
                $icon_amex = !empty($icon) ? $icon->amex_card : '';
                $icon_jcb = !empty($icon) ? $icon->jcb : '';
                $icon_union_pay = !empty($icon) ? $icon->union_pay : '';
                $icon_diners_card = !empty($icon) ? $icon->diners_card : '';
                $icon_discover = !empty($icon) ? $icon->discover : '';
            @endphp
            <div class="flex gap-[6px]" style="flex-wrap: wrap;">
                <img class="lg:w-[50px] lg:h-[30px]" src="{{$icon_visa_card}}" loading="lazy"
                     alt="Visa card" title="Visa card" />
                <img class="lg:w-[50px] lg:h-[30px]" src="{{$icon_master_card}}" loading="lazy"
                     alt="Master card" title="Master card" />
                <img class="lg:w-[50px] lg:h-[30px]" src="{{$icon_amex}}" loading="lazy"
                     alt="American Express" title="American Express" />
                <img class="lg:w-[50px] lg:h-[30px]" src="{{$icon_jcb}}" loading="lazy"
                     alt="JCB" title="JCB" />
                <img class="lg:w-[50px] lg:h-[30px]" src="{{$icon_union_pay}}" loading="lazy"
                     alt="Union Pay" title="Union Pay" />
                <img class="lg:w-[50px] lg:h-[30px]" src="{{$icon_diners_card}}" loading="lazy"
                     alt="Diners Club" title="Diners Club" style="height: 28px;"/>
                <img class="lg:w-[50px] lg:h-[30px]" src="{{$icon_discover}}" loading="lazy"
                     alt="Discover" title="Discover" />
            </div>
        </label>
    </div>
    <div class="collapse-content hidden mt-[10px]" id="content_{{$methodData->gateway_key}}">

        <div id="{{$methodData->gateway_key}}_payment_error_message" class="hidden bg-[#f2dede] border-[#ebccd1] rounded border p-[10px] text-center text-sm lg:text-base mb-[10px]">
            <span class="text-red-600"></span>
        </div>

        <form id ="form_{{$methodData->gateway_key}}" method="post" action="#">
            @component('payment.components.billing_information', [
                                                                'methodData' => $methodData,
                                                                'comboCountry' => $comboCountry
                                                                ])
            @endcomponent
            <input name="_gl" type="hidden" >
        </form>
    </div>
</div>
@php
    $env = config('gateway.hitpay.environment');
    $hitpayJsSrc = ($env === 'live') 
                ? 'https://hit-pay.com/hitpay.js' 
                : 'https://sandbox.hit-pay.com/hitpay.js';
    $checkoutBase = ($env === 'live') 
                ? 'https://securecheckout.hit-pay.com/payment-request/' 
                : 'http://securecheckout.sandbox.hit-pay.com/payment-request/@testdata/';
    $domainHitPay = ($env === 'live') 
                ? 'hit-pay.com' 
                : 'sandbox.hit-pay.com';
@endphp
<script src="{{$hitpayJsSrc}}"></script>
<script type="text/javascript">
    $(document).ready(function() {
        const borderDefaultColor = "#ddd";
        const borderSelectedColor = "#0174C3";

        var csrfToken = $('meta[name="csrf-token"]').attr('content');

        $('button[name="continue"]').on('click', function(event) {
            var methodSelected = $('input[name="radioGroup"]:checked').val();

            if(methodSelected !== '{{$methodData->gateway_key}}'){
                return;
            }

            $('#loading-bar').show();
            $('button[name="continue"]').attr('disabled', true);

            var checkForm1 = checkBillingInformation();
            if(!checkForm1) {
                $('#loading-bar').hide();
                $('button[name="continue"]').attr('disabled', false);
                var methodSelected = $('input[name="radioGroup"]:checked');
                var scrollPos = methodSelected.offset().top;

                $('html, body').animate({
                    scrollTop: scrollPos
                }, 1000);

                event.preventDefault();
            } else {
                startHitPayDropIn();    
            }
        });

        function startHitPayDropIn() {
            var csrfToken = $('meta[name="csrf-token"]').attr('content');
            var firstName = $('input[name="{{$methodData->gateway_key}}_card_first_name"]').val();
            var lastName = $('input[name="{{$methodData->gateway_key}}_card_last_name"]').val();
            var country = $('select[name="{{$methodData->gateway_key}}_country"]').val();
            var address = $('input[name="{{$methodData->gateway_key}}_address"]').val();
            var city = $('input[name="{{$methodData->gateway_key}}_city"]').val();
            var zipCode = $('input[name="{{$methodData->gateway_key}}_zipcode"]').val();
            var arrCountry = ['US', 'CA', 'IT', 'NL', 'AE'];

            if (jQuery.inArray(country, arrCountry) != -1) {
                state = $('#{{$methodData->gateway_key}}_state_slb').val();
            } else {
                state = $('#{{$methodData->gateway_key}}_state_input').val();
            
            }
            $.ajax({
                url: '{{route("payment.create.hitpay-card")}}',
                method: 'POST',
                data: {
                    gvctoken: "{{$gvcToken}}",
                    _gl: $('#anchorCrossDomain').attr('href').split("_gl=")[1],
                    card_first_name: firstName,
                    card_last_name: lastName,
                    country_code: country,
                    country_name: $('select[name="{{$methodData->gateway_key}}_country"] option:selected').text(),
                    address: address,
                    city: city,
                    zipcode: zipCode,
                    state: state,
                    _token: csrfToken,
                },
                beforeSend: function() {
                    $('#loading-bar').show();
                },
                headers: {
                    'X-CSRF-TOKEN': csrfToken
                },
                success: function(res) {
                    $('#loading-bar').hide();
                    if (res && res.data && res.data.payment_request_id) {
                        try {
                            if (window.HitPay && typeof window.HitPay.init === 'function') {
                                window.HitPay.init('{{$checkoutBase}}', 
                                {  
                                    domain: '{{$domainHitPay}}',
                                    apiDomain: '{{$domainHitPay}}',
                                    //closeOnError: true 
                                }, 
                                {
                                    onClose: onClose,
                                    onSuccess: onSuccess,
                                    onError: onError
                                });
                                try {
                                window.HitPay.toggle({ paymentRequest: res.data.payment_request_id });
                                } catch (e) {
                                    $('#{{$methodData->gateway_key}}_payment_error_message').removeClass('hidden');
                                    $("#{{$methodData->gateway_key}}_payment_error_message span").text('Toggle error. Please try again.');
                                    console.error('HitPay toggle error:', e);
                                }
                            } else {
                                $('#{{$methodData->gateway_key}}_payment_error_message').removeClass('hidden');
                                $("#{{$methodData->gateway_key}}_payment_error_message span").text('SDK not loaded. Please try again.');
                                console.error('HitPay SDK not loaded.');
                            }
                        } catch (e) {
                            $('#{{$methodData->gateway_key}}_payment_error_message').removeClass('hidden');
                            $("#{{$methodData->gateway_key}}_payment_error_message span").text('Init error. Please try again.');
                            console.error('HitPay init error:', e);
                        }
                    } else {
                        $('#{{$methodData->gateway_key}}_payment_error_message').removeClass('hidden');
                        $("#{{$methodData->gateway_key}}_payment_error_message span").text('Cannot create payment. Please try again.');
                        console.error('Cannot create HitPay payment request');
                    }
                },
                error: function(xhr) {
                    $('#loading-bar').hide();
                    $('button[name="continue"]').attr('disabled', false);
                    $('#{{$methodData->gateway_key}}_payment_error_message').removeClass('hidden');

                    var message = 'Unable to create payment. Please try again.';
                    if (xhr && xhr.responseJSON && xhr.responseJSON.message) {
                        message = xhr.responseJSON.message;
                    }
                    $("#{{$methodData->gateway_key}}_payment_error_message span").text(message);
                }
            });
        }

        function onSuccess (data) {
            $('#loading-bar').show();
            window.location.href = '{{route('payment.capture.hitpay-card')}}?gvctoken={{$gvcToken}}';
        }

        function onClose (data) {
            console.log('onClose', data);
            
            $('button[name="continue"]').removeAttr('disabled');
        }
        
        function onError (error) {
            $('button[name="continue"]').removeAttr('disabled');
            console.log('onError', error);
            $('#{{$methodData->gateway_key}}_payment_error_message').removeClass('hidden');
            $("#{{$methodData->gateway_key}}_payment_error_message span").text('Error. Please try again.');
        }

        var cardFirstName = $('input[name="{{$methodData->gateway_key}}_card_first_name"]');
        var cardLastName = $('input[name="{{$methodData->gateway_key}}_card_last_name"]');
        var address = $('input[name="{{$methodData->gateway_key}}_address"]');
        var city = $('input[name="{{$methodData->gateway_key}}_city"]');
        var state = $('input[name="{{$methodData->gateway_key}}_state"]');
        var zipcode = $('input[name="{{$methodData->gateway_key}}_zipcode"]');
        var country = $('select[name="{{$methodData->gateway_key}}_country"]');
        cardFirstName.blur(function () {
            checkAndMarkInput($(this), 75);
        });
        cardLastName.blur(function () {
            checkAndMarkInput($(this), 75);
        });
        address.blur(function () {
            checkAndMarkInput($(this));
        });
        city.blur(function () {
            checkAndMarkInput($(this));
        });
        state.blur(function () {
            checkAndMarkInput($(this));
        });
        zipcode.blur(function () {
            checkAndMarkInput($(this), 9);
        });
        country.on('change', function() {
            checkAndMarkInput($('select[name="{{$methodData->gateway_key}}_country"]'));
            var country = $('select[name="{{$methodData->gateway_key}}_country"]').val();
            if (country){
                getState(country);
            }
        });
        function getState(country) {
            $.ajax({
                type: 'POST',
                url: '{{route('get_state_by_country_code')}}',
                data: {
                    _token: csrfToken,
                    country_code: country
                },
                success: function (response) {
                    html = response.data;
                    if (html.length > 1) {
                        $('#{{$methodData->gateway_key}}_state_input').parent().find('.title_state').html('State' +'<span class="text-[#C72615]">*</span>');
                        $('#{{$methodData->gateway_key}}_state_input').hide();
                        $('#{{$methodData->gateway_key}}_state_input').attr('disabled', true);
                        $('#{{$methodData->gateway_key}}_state_slb').html('<option value="">Please select</option>' + html);
                        $('#{{$methodData->gateway_key}}_state_slb').attr('disabled', false);
                        $('#{{$methodData->gateway_key}}_state_slb').show();
                    } else {
                        $('#{{$methodData->gateway_key}}_state_input').parent().find('.title_state').html('State/Province/Region\n' +'<span class="text-[#C72615]">*</span>');
                        $('#{{$methodData->gateway_key}}_state_slb').attr('disabled', true);
                        $('#{{$methodData->gateway_key}}_state_slb').hide();
                        $('#{{$methodData->gateway_key}}_state_input').show();
                        $('#{{$methodData->gateway_key}}_state_input').attr('disabled', false);
                    }
                }
            });
        }

        function checkBillingInformation() {
            var correct = true;
            var country = $('select[name="{{$methodData->gateway_key}}_country"]');

            correct = correct & checkAndMarkInput(cardFirstName, 75);
            correct = correct & checkAndMarkInput(cardLastName, 75);
            correct = correct & checkAndMarkInput(country);
            correct = correct & checkAndMarkInput(address);
            correct = correct & checkAndMarkInput(city);
            correct = correct & checkAndMarkInput(zipcode , 9);

            var country = country.val();

            var arrCountry = ['US', 'CA', 'IT', 'NL', 'AE'];

            if (jQuery.inArray(country, arrCountry) != -1) {
                correct = correct & checkAndMarkInput($('#{{$methodData->gateway_key}}_state_slb'));
            } else {
                correct = correct & checkAndMarkInput($('#{{$methodData->gateway_key}}_state_input'));
            }

            return correct;
        }
        @php
        /**
        $('input[name="radioGroup"]').change(function() {
            if ($('#radioButton_{{$methodData->gateway_key}}').is(':checked')) {
                startHitPayDropIn();
            }
        });
        */
        @endphp
    });
</script>
