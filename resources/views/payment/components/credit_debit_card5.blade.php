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
                @if($addMethodNameDetailAirwallex)
                    {{$methodData->gateway_title . ' (Airwallex)'}}
                @else
                    {{$methodData->gateway_title}}
                @endif  
            </div>
            @php
                $icon = json_decode($methodData->gateway_icon);
                $icon_visa_card = !empty($icon) ? $icon->visa_card : '';
                $icon_master_card = !empty($icon) ? $icon->master_card : '';
                $icon_jcb = !empty($icon) ? $icon->jcb : '';
                $icon_union_pay = !empty($icon) ? $icon->union_pay : '';
            @endphp
            <div class="flex gap-[6px]">
                <img class="lg:w-[50px] lg:h-[30px]" src="{{$icon_visa_card}}" loading="lazy" alt="Visa card" title="Visa card" />
                <img class="lg:w-[50px] lg:h-[30px]" src="{{$icon_master_card}}" loading="lazy" alt="Master card" title="Master card" />
                <img class="lg:w-[50px] lg:h-[30px]" src="{{$icon_jcb}}" loading="lazy" alt="JCB" title="JCB" />
                <img class="lg:w-[50px] lg:h-[30px]" src="{{$icon_union_pay}}" loading="lazy" alt="Union Pay" title="Union Pay" />
            </div>
        </label>
    </div>
    <div class="collapse-content hidden mt-[10px]" id="content_{{$methodData->gateway_key}}">
        <div id="{{$methodData->gateway_key}}_payment_error_message" class="hidden bg-[#f2dede] border-[#ebccd1] rounded border p-[10px] text-center text-sm lg:text-base mb-[10px]">
            <span class="text-red-600"></span>
        </div>
        <form id ="form_{{$methodData->gateway_key}}" method="post" action="{{route('payment.handle.paypal-direct')}}">
            <div class="border rounded-md border-[#ddd] p-[15px] lg:p-5 mb-[15px] lg:p-[20px]">
                <h3 class="text-[#000] font-bold text-base leading-5 mb-[15px]">
                    Enter card information
                </h3>
                @csrf
                <div class="mb-[15px]">
                    <label class="text-[#333] text-xs font-bold">Cardholder Name
                        <span class="text-[#C72615]">*</span>
                    </label>
                    <input id="card-name" type="text" maxlength="255" name="card-name"
                           class="h-10 mt-[6px] border border-[#E0DFDD] text-[#767676] rounded-md focus:ring-blue-500 focus:border-blue-500 block w-full py-[7px] px-[10px] text-[13px] leading-5"
                           required="" placeholder="Cardholder Name">
                    <span class="text-red-600 text-xs error_input"></span>
                </div>
                <div class="mb-[15px]">
                    <label for="card-number" class="text-[#333] text-xs font-bold">
                        Card number
                        <span class="text-[#C72615]">*</span>
                    </label>
                    <div class="relative">
                        <div name="{{$methodData->gateway_key}}_card_number"
                             id="{{$methodData->gateway_key}}_card_number"
                             class="mt-[6px] border border-[#E0DFDD] text-[#767676] rounded-md focus:ring-blue-500 focus:border-blue-500 block w-full text-base p-[10px]" style="padding-right:0"/>
                    </div>
                    <span class="text-red-600 text-xs error_input"></span>
                    </div>
                </div>
                <div class="flex gap-[15px] lg:gap-5">
                    <div class="lg:w-6/12 lg:flex-1">
                        <label for="{{$methodData->gateway_key}}_card_expiry" class="text-[#333] text-xs font-bold">
                            Expiry date
                            <span class="text-[#C72615]">*</span>
                        </label>
                        <div class="flex gap-[5px] lg:gap-[10px]">
                            <div class="w-full">
                                <div class="mt-[6px] border border-[#E0DFDD] text-[#767676] rounded-md focus:ring-blue-500 focus:border-blue-500 block w-full p-[10px] text-[13px] leading-5"
                                     name="{{$methodData->gateway_key}}_card_expiry"
                                     id="{{$methodData->gateway_key}}_card_expiry">
                                </div>
                                <span class="text-red-600 text-xs error_input"></span>
                            </div>
                        </div>
                    </div>
                    <div class="w-[95px] lg:w-[170px]">
                        <label for="{{$methodData->gateway_key}}_card_cvv" class="text-[#333] text-xs font-bold">CVV <span class="text-[#C72615] pr-[2px]">*</span
                            ><strong
                                name="summary-tooltip-cvv"
                                class="text-[#DF1F26]"
                            >[?]</strong
                            ></label>
                        <div id="{{$methodData->gateway_key}}_card_cvv"
                             name="{{$methodData->gateway_key}}_card_cvv"
                             class="mt-[6px] border border-[#E0DFDD] text-[#767676] rounded-md focus:ring-blue-500 focus:border-blue-500 block w-full p-[10px] text-base">
                        </div>
                        <span class="text-red-600 text-xs error_input"></span>
                    </div>
                </div>
            </div>
            @component('payment.components.billing_information', [
                                                                'methodData' => $methodData,
                                                                'comboCountry' => $comboCountry
                                                                ])
            @endcomponent
        </form>
    </div>
</div>
<script type="text/javascript" src="https://checkout.airwallex.com/assets/elements.bundle.min.js"></script>
<script type="text/javascript">
    var cardAirwallexAccepted = false;
    var expirationDateAirwallexAccepted = false;
    var cvvAirwallexAccepted = false;
    var msgExpirationDate = 'Expiry date is required';
    var msgCard = 'Card number is required';
    var msgCvv = 'Security code is required';
    Airwallex.init({
        env: '{{in_array(config('generate.site_environment'), ['sandbox','local']) ? 'demo' : 'prod'}}'
    });
    var airwallexBaseInputStyle = {
        base: {
            fontFamily: 'Tahoma ,Geneva, sans-serif',
            fontSize: '12px',
            color: "#606060",
            padding: '0'
        },
        invalid: {
            color: '#606060',
            '::placeholder': {
                color: '#606060'
            }
        }
    };

    var cardElement = Airwallex.createElement('cardNumber', {
        style: airwallexBaseInputStyle,
        placeholder: '•••• •••• •••• ••••'
    });
    var cardExpiry = Airwallex.createElement('expiry', {
        style: airwallexBaseInputStyle,
        placeholder: 'MM / YY'
    });
    var cardCvc = Airwallex.createElement('cvc', {
        style: airwallexBaseInputStyle,
        placeholder: '•••'
    });
    cardElement.mount('{{$methodData->gateway_key}}_card_number');
    cardExpiry.mount('{{$methodData->gateway_key}}_card_expiry');
    cardCvc.mount('{{$methodData->gateway_key}}_card_cvv');

    window.addEventListener('onChange', function (event) {
        event = event.detail;
        var brand = event.brand;
        if(brand) {
            if (brand === 'visa') {
                $('#{{$methodData->gateway_key}}_card_number').parent().find('.error_input').html('');
                cardAirwallexAccepted = true;
            } else if (brand === "mastercard") {
                $('#{{$methodData->gateway_key}}_card_number').parent().find('.error_input').html('');
                cardAirwallexAccepted = true;
            } else if (brand === "jcb") {
                $('#{{$methodData->gateway_key}}_card_number').parent().find('.error_input').html('');
                cardAirwallexAccepted = true;
            } else if (brand === "unionpay") {
                $('#{{$methodData->gateway_key}}_card_number').parent().find('.error_input').html('');
                cardAirwallexAccepted = true;
            } else {
                $('#{{$methodData->gateway_key}}_card_number').parent().find('.error_input').html('Card type not support.');
                cardAirwallexAccepted = false;
            }
        }
        if (event.empty) {
            $('#{{$methodData->gateway_key}}_card_number').parent().find('.error_input').html('');
        }
        if (event.error != null) {
            if (event.type === "expiry") {
                $('#{{$methodData->gateway_key}}_card_expiry').parent().find('.error_input').html(event.error.message);
                expirationDateAirwallexAccepted = false;
                msgExpirationDate = event.error.message;
            } else if (event.type === "cardNumber") {
                $('#{{$methodData->gateway_key}}_card_number').parent().find('.error_input').html(event.error.message);
                cardAirwallexAccepted = false;
                msgCard = event.error.message;
            } else if (event.type === "cvc") {
                $('#{{$methodData->gateway_key}}_card_cvv').parent().find('.error_input').html(event.error.message);
                cvvAirwallexAccepted = false;
                msgCvv = event.error.message;
            }
        } else {
            if (event.type === "expiry") {
                $('#{{$methodData->gateway_key}}_card_expiry').parent().find('.error_input').html('');
                expirationDateAirwallexAccepted = true;
            } else if (event.type === "cardNumber") {
                if(brand !== 'visa' && brand !== 'mastercard' && brand !== 'jcb' && brand !== 'unionpay') {
                    $('#{{$methodData->gateway_key}}_card_number').parent().find('.error_input').html('Card type not support.');
                    expirationDateAirwallexAccepted = false;
                    msgCard = 'Card type not support.';
                } else {
                    $('#{{$methodData->gateway_key}}_card_number').parent().find('.error_input').html('');
                    cardAirwallexAccepted = true;
                }
            } else if (event.type === "cvc") {
                $('#{{$methodData->gateway_key}}_card_cvv').parent().find('.error_input').html('');
                cvvAirwallexAccepted = true;
            }
        }
    });

    $(document).ready(function() {
        const borderDefaultColor = "#ddd";
        const borderSelectedColor = "#0174C3";

        var csrfToken = $('meta[name="csrf-token"]').attr('content');

        if ($('select[name="{{$methodData->gateway_key}}_country"]').val()){
            getState($('select[name="{{$methodData->gateway_key}}_country"]').val());
        }

        $('button[name="continue"]').on('click', function(event) {
            var methodSelected = $('input[name="radioGroup"]:checked').val();

            if(methodSelected !== '{{$methodData->gateway_key}}'){
                return;
            }
            $('#loading-bar').show();
            $('button[name="continue"]').attr('disabled', true);

            var checkForm1 = checkBillingInformation();
            if(!cardAirwallexAccepted) {
                $('#{{$methodData->gateway_key}}_card_number').parent().find('.error_input').html(msgCard);
            }
            if(!expirationDateAirwallexAccepted) {
                $('#{{$methodData->gateway_key}}_card_expiry').parent().find('.error_input').html(msgExpirationDate);
            }
            if(!cvvAirwallexAccepted) {
                $('#{{$methodData->gateway_key}}_card_cvv').parent().find('.error_input').html(msgCvv);
            }
            var checkForm2 = cardAirwallexAccepted && expirationDateAirwallexAccepted && cvvAirwallexAccepted;

            if(!checkForm1 || !checkForm2) {
                $('#loading-bar').hide();
                $('button[name="continue"]').attr('disabled', false);

                var methodSelected = $('input[name="radioGroup"]:checked');
                var scrollPos = methodSelected.offset().top;

                $('html, body').animate({
                    scrollTop: scrollPos
                }, 1000);

                event.preventDefault();
            } else {
                /*var cardNumberElement = elements.getElement('cardNumber');*/




                var csrfToken = $('meta[name="csrf-token"]').attr('content');
                var firstName = $('input[name="{{$methodData->gateway_key}}_card_first_name"]').val();
                var lastName = $('input[name="{{$methodData->gateway_key}}_card_last_name"]').val();
                var country = $('select[name="{{$methodData->gateway_key}}_country"]').val();
                var address = $('input[name="{{$methodData->gateway_key}}_address"]').val();
                var city = $('input[name="{{$methodData->gateway_key}}_city"]').val();
                var zipCode = $('input[name="{{$methodData->gateway_key}}_zipcode"]').val();
                var cardName = $('#card-name').val();
                var state = '';

                var arrCountry = ['US', 'CA', 'IT', 'NL', 'AE'];

                if (jQuery.inArray(country, arrCountry) != -1) {
                    state = $('#{{$methodData->gateway_key}}_state_slb').val();
                } else {
                    state = $('#{{$methodData->gateway_key}}_state_input').val();
                }
                var formData = {
                    _token: csrfToken,
                    gvctoken: '{{$gvcToken}}',
                    card_first_name: firstName,
                    card_last_name: lastName,
                    country: country,
                    country_name: $('select[name="{{$methodData->gateway_key}}_country"] option:selected').text(),
                    address: address,
                    city: city,
                    zipcode: zipCode,
                    state: state,
                    card_name: cardName,
                    _gl: $('#anchorCrossDomain').attr('href').split("_gl=")[1]
                };

                $.ajax({
                    type: 'POST',
                    url: '{{route('payment.handle.airwallex')}}',
                    data: formData,
                    success: function(data) {
                        if(data.success) {
                            let listCountryBillingInfo = ['AC', 'AD', 'AE', 'AG', 'AI', 'AL', 'AM', 'AN', 'AO', 'AQ', 'AR', 'AS', 'AT', 'AU', 'AW', 'AX', 'AZ', 'BA', 'BB', 'BD', 'BE', 'BF', 'BG', 'BH', 'BJ', 'BL', 'BM', 'BN', 'BO', 'BQ', 'BR', 'BS', 'BT', 'BU', 'BV', 'BW', 'BZ', 'CA', 'CC', 'CG', 'CH', 'CI', 'CK', 'CL', 'CM', 'CN', 'CO', 'CP', 'CR', 'CS', 'CV', 'CW', 'CX', 'CY', 'CZ', 'DE', 'DG', 'DJ', 'DK', 'DM', 'DO', 'DZ', 'EA', 'EC', 'EE', 'EG', 'EH', 'ES', 'ET', 'EZ', 'FI', 'FJ', 'FK', 'FM', 'FO', 'FR', 'FX', 'GA', 'GB', 'GD', 'GE', 'GF', 'GG', 'GH', 'GI', 'GL', 'GM', 'GN', 'GP', 'GQ', 'GR', 'GS', 'GT', 'GU', 'GY', 'HK', 'HM', 'HN', 'HR', 'HT', 'HU', 'IC', 'ID', 'IE', 'IL', 'IM', 'IN', 'IO', 'IS', 'IT', 'JE', 'JM', 'JO', 'JP', 'KE', 'KG', 'KH', 'KI', 'KM', 'KN', 'KR', 'KW', 'KY', 'KZ', 'LA', 'LB', 'LC', 'LI', 'LK', 'LS', 'LT', 'LU', 'LV', 'MA', 'MC', 'MD', 'ME', 'MF', 'MG', 'MH', 'MK', 'ML', 'MN', 'MO', 'MP', 'MQ', 'MR', 'MS', 'MT', 'MU', 'MV', 'MW', 'MX', 'MY', 'MZ', 'NA', 'NC', 'NE', 'NF', 'NG', 'NI', 'NL', 'NO', 'NP', 'NR', 'NT', 'NU', 'NZ', 'OM', 'PA', 'PE', 'PF', 'PG', 'PH', 'PK', 'PL', 'PM', 'PN', 'PR', 'PS', 'PT', 'PW', 'PY', 'QA', 'RE', 'RO', 'RS', 'RU', 'SA', 'SB', 'SC', 'SE', 'SF', 'SG', 'SH', 'SI', 'SJ', 'SK', 'SM', 'SN', 'SR', 'ST', 'SU', 'SV', 'SX', 'SZ', 'TA', 'TC', 'TD', 'TF', 'TG', 'TH', 'TJ', 'TK', 'TL', 'TM', 'TN', 'TO', 'TP', 'TR', 'TT', 'TV', 'TW', 'TZ', 'UA', 'UG', 'UK', 'UM', 'US', 'UY', 'UZ', 'VA', 'VC', 'VE', 'VG', 'VI', 'VN', 'VU', 'WF', 'WS', 'XI', 'XU', 'XK', 'YT', 'YU', 'ZA', 'ZM', 'ZR'];
                            let payment_method_request = {
                                card: {
                                    name : cardName,
                                },
                                billing: {
                                    first_name: firstName,
                                    last_name: lastName,
                                    email : '{{$user_email}}'
                                }
                            };
                            if(listCountryBillingInfo.includes(country)) {
                                payment_method_request.billing.address = {
                                    city: city,
                                    country_code: country,
                                    postcode: zipCode,
                                    state: state,
                                    street: address + ' ' + city
                                };
                            }
                            Airwallex.confirmPaymentIntent({
                                element: cardElement,
                                intent_id: data.data.intent_id,
                                client_secret: data.data.client_secret,
                                payment_method: payment_method_request,
                            }).then((response) => {
                                $('#loading-bar').show();
                                window.location.href = '{{route('payment.hook.airwallex')}}?gvctoken={{$gvcToken}}';
                            }).catch((response) => {
                                $('#loading-bar').show();
                                window.location.href = '{{route('payment.hook.airwallex')}}?gvctoken={{$gvcToken}}';
                            });
                        }else{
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
        });

        var cardFirstName = $('input[name="{{$methodData->gateway_key}}_card_first_name"]');
        var cardLastName = $('input[name="{{$methodData->gateway_key}}_card_last_name"]');
        var address = $('input[name="{{$methodData->gateway_key}}_address"]');
        var city = $('input[name="{{$methodData->gateway_key}}_city"]');
        var state = $('input[name="{{$methodData->gateway_key}}_state"]');
        var zipcode = $('input[name="{{$methodData->gateway_key}}_zipcode"]');
        var country = $('select[name="{{$methodData->gateway_key}}_country"]');
        var cardName = $('#card-name');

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
        cardName.blur(function () {
            checkAndMarkInput($(this), 255);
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
            correct = correct & checkAndMarkInput(cardName , 255);

            var country = country.val();

            var arrCountry = ['US', 'CA', 'IT', 'NL', 'AE'];

            if (jQuery.inArray(country, arrCountry) != -1) {
                correct = correct & checkAndMarkInput($('#{{$methodData->gateway_key}}_state_slb'));
            } else {
                correct = correct & checkAndMarkInput($('#{{$methodData->gateway_key}}_state_input'));
            }

            return correct;
        }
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
