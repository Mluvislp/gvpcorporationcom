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
            <div class="mb-2 lg:mb-0 text-[#333] text-sm lg:text-base shrink-0" style="flex-shrink: 0">
                {{$methodData->gateway_title}}
            </div>
            @php
                $icon = json_decode($methodData->gateway_icon);
                $icon_visa_card = !empty($icon) ? $icon->visa_card : '';
                $icon_master_card = !empty($icon) ? $icon->master_card : '';
                $icon_jcb = !empty($icon) ? $icon->jcb : '';
                $icon_union_pay = !empty($icon) ? $icon->union_pay : '';
                $icon_maestro_card = !empty($icon) ? $icon->maestro_card : '';
                $icon_diners_card = !empty($icon) ? $icon->diners_card : '';
            @endphp
            <div class="flex gap-[6px] flex-wrap">
                <img class="w-[50px] h-[30px]" width="50" height="30" src="{{$icon_visa_card}}" loading="lazy" alt="Visa card" title="Visa card" />
                <img class="w-[50px] h-[30px]" width="50" height="30" src="{{$icon_master_card}}" loading="lazy" alt="Master card" title="Master card" />
                <img class="w-[50px] h-[30px]" width="50" height="30" src="{{$icon_jcb}}" loading="lazy" alt="JCB" title="JCB" />
                <img class="w-[50px] h-[30px]" width="50" height="30" src="{{$icon_union_pay}}" loading="lazy" alt="Union Pay" title="Union Pay" />
                <img class="w-[50px] h-[30px]" width="50" height="30" src="{{$icon_maestro_card}}" loading="lazy" alt="Maestro" title="Maestro" />
                <img class="w-[50px] h-[30px]" width="50" height="30" src="{{$icon_diners_card}}" loading="lazy" alt="Diners Club" title="Diners Club" />
            </div>
        </label>
    </div>
    <div id="customCard-container">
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
                        <input  type="text" maxlength="255"
                               name="{{$methodData->gateway_key}}_card_name"
                               value="{{old("{$methodData->gateway_key}_card_name")}}"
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
                             <span class="flex absolute right-[5px]" style="top:4px">
                                 <img class="h-8 w-auto" src="https://checkoutshopper-live.cdn.adyen.com/checkoutshopper/images/logos/nocard.svg" loading="lazy" alt="Card brand"
                                      id="adyen-card-brand-icon"
                                      title="Card brand" height="30" width="60"/>
                             </span>
                            <div name="{{$methodData->gateway_key}}_card_number"
                                 id="{{$methodData->gateway_key}}_card_number"
                                 class="mt-[6px] border border-[#E0DFDD] text-[#767676] rounded-md focus:ring-blue-500 focus:border-blue-500 block w-full text-base p-[10px] h-10"
                                 data-error="cardNumber"
                                 data-cse="encryptedCardNumber"
                                 data-uid="adyen-card-number"
                                 style="padding-right:0"></div>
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
                                    <div class="mt-[6px] border border-[#E0DFDD] text-[#767676] rounded-md focus:ring-blue-500 focus:border-blue-500 block w-full p-[10px] text-[13px] leading-5 h-10"
                                         name="{{$methodData->gateway_key}}_card_expiry"
                                         id="{{$methodData->gateway_key}}_card_expiry"
                                         data-error="expiredDate" data-cse="encryptedExpiryDate"
                                         data-uid="adyen-card-expired-date">
                                    </div>
                                    <span class="text-red-600 text-xs error_input"></span>
                                </div>
                            </div>
                        </div>
                        <div class="w-[95px] lg:w-[170px]">
                            <label for="{{$methodData->gateway_key}}_card_cvv" class="text-[#333] text-xs font-bold">CVV <span class="text-[#C72615] pr-[2px] h-10">*</span
                                ><strong
                                    name="summary-tooltip-cvv"
                                    class="text-[#DF1F26]"
                                >[?]</strong
                                ></label>
                            <div id="{{$methodData->gateway_key}}_card_cvv"
                                 name="{{$methodData->gateway_key}}_card_cvv"
                                 class="mt-[6px] border border-[#E0DFDD] text-[#767676] rounded-md focus:ring-blue-500 focus:border-blue-500 block w-full p-[10px] text-base h-10"
                                 data-error="securityCode" data-cse="encryptedSecurityCode"
                                 data-uid="adyen-card-security-code"></div>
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
</div>
<script src="https://checkoutshopper-live.cdn.adyen.com/checkoutshopper/sdk/6.5.0/adyen.js"
        integrity="sha384-XS7xTa1zeFadKWQceyCI+If+qgqSpiE2z7fnFJyznti1yloAmaxHFUkf3K8/Av0+"
        crossorigin="anonymous"></script>
<script type="text/javascript">
    var cardAirwallexAccepted = false;
    var expirationDateAirwallexAccepted = false;
    var cvvAirwallexAccepted = false;
    var msgExpirationDate = 'Expiry date is required';
    var msgCard = 'Card number is required';
    var msgCvv = 'Security code is required';
    var currentCardState = {};
    const cardTypesAccepted = [
        "cup",
        "diners",
        "jcb",
        "maestro",
        "maestrouk",
        "mc",
        "visa"
    ];

    async function init() {
        const configuration = {
            locale: "en_US",
            countryCode: "US",
            environment: "{{config('gateway.adyen.environment')}}",
            clientKey: "{{config('gateway.adyen.client_key')}}",
        };

        const { AdyenCheckout, CustomCard } = window.AdyenWeb;

        try {
            const checkout = await AdyenCheckout(configuration);
            customCard = new CustomCard(checkout, {
                type: 'card',
                brands: cardTypesAccepted,
                showContextualElement: false,
                placeholders: {
                    cardNumber: '1234 5678 9012 3456',
                    expiryDate: 'MM / YY',
                    expiryMonth: 'MM',
                    expiryYear: 'YY',
                    securityCodeThreeDigits: '•••',
                    securityCodeFourDigits: '•••',
                    holderName: 'John Doe'
                },
                ariaLabels: {
                    lang: 'en-US',
                    encryptedCardNumber: {
                        label: 'Credit or debit card number field',
                        placeholder: '1234 5678 9012 3456'
                    },
                    encryptedExpiryDate: {
                        label: 'Expiry date field',
                        placeholder: 'MM / YY'
                    },
                    encryptedSecurityCode: {
                        label: 'CVC field',
                        placeholder: '123'
                    }
                },
                styles: {
                    base: {
                        fontSize: '12px',
                        color: '#333',
                        fontFamily: 'Tahoma ,Geneva, sans-serif',
                        lineHeight: '1.5'
                    },
                    error: {
                        color: '#ff0000'
                    },
                    validated: {
                        color: '#4CAF50'
                    },
                    placeholder: {
                        color: '#d8d8d8'
                    },
                },
                onSubmit: (state, component) => {
                    if (state.isValid) {
                        dataFormAdyen = state.data;

                        var csrfToken = $('meta[name="csrf-token"]').attr('content');
                        var firstName = $('input[name="{{$methodData->gateway_key}}_card_first_name"]').val();
                        var lastName = $('input[name="{{$methodData->gateway_key}}_card_last_name"]').val();
                        var country = $('select[name="{{$methodData->gateway_key}}_country"]').val();
                        var countryName = $('select[name="{{$methodData->gateway_key}}_country"] option:selected').text()
                        var address = $('input[name="{{$methodData->gateway_key}}_address"]').val();
                        var city = $('input[name="{{$methodData->gateway_key}}_city"]').val();
                        var zipCode = $('input[name="{{$methodData->gateway_key}}_zipcode"]').val();
                        var cardName = $('input[name="{{$methodData->gateway_key}}_card_name"]').val();
                        var state = '';
                        var arrCountry = ['US', 'CA', 'IT', 'NL', 'AE'];

                        if (arrCountry.indexOf(country) !== -1) {
                            state = $('#{{$methodData->gateway_key}}_state_slb').val();
                        } else {
                            state = $('#{{$methodData->gateway_key}}_state_input').val();
                        }

                        dataBilling = {
                            country_code: country,
                            country_name: countryName,
                            state: state,
                            address: address,
                            city: city,
                            zipcode: zipCode,
                        }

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
                            card_first_name: firstName,
                            card_last_name: lastName,
                            card_name: cardName,
                            card_type: dataFormAdyen.paymentMethod.brand,
                            checkoutAttemptId: dataFormAdyen.paymentMethod.checkoutAttemptId,
                            encryptedCardNumber: dataFormAdyen.paymentMethod.encryptedCardNumber,
                            encryptedExpiryMonth: dataFormAdyen.paymentMethod.encryptedExpiryMonth,
                            encryptedExpiryYear: dataFormAdyen.paymentMethod.encryptedExpiryYear,
                            encryptedSecurityCode: dataFormAdyen.paymentMethod.encryptedSecurityCode,
                            type: dataFormAdyen.paymentMethod.type,
                            ...dataBilling,
                        };

                        $.ajax({
                            type: 'POST',
                            url: '{{route('payment.handle.adyen')}}',
                            data: formData,
                            success: function(res) {
                                if(res.success) {
                                    if (res.data.action) {
                                        customCard.handleAction(res.data.action);
                                    } else if (res.data.url_hook) {
                                        window.location.href = res.data.url_hook;
                                    } else if (res.data.url_redirect_fail) {
                                        window.location.href = res.data.url_redirect_fail;
                                    } else {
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

                                        scrollToError();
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
                        var errorMessage = "An error occurred while processing your payment.";
                        $('#{{$methodData->gateway_key}}_payment_error_message').removeClass('hidden');
                        $("#{{$methodData->gateway_key}}_payment_error_message span").text(errorMessage);
                    }
                },
                onChange: (state, component) => {
                    currentCardState = state;
                    console.log('currentCardState', currentCardState)
                    const brand = state.data.paymentMethod?.brand || '';
                    updateCardTypeIcon(brand);
                    if(brand){
                        if (cardTypesAccepted.includes(brand)) {
                            $('#{{$methodData->gateway_key}}_card_number').parent().find('.error_input').html('');
                        } else {
                            $('#{{$methodData->gateway_key}}_card_number').parent().find('.error_input').html('Card type not support.');
                        }
                    }

                    const { errors } = state;
                    const { valid } = state;
                    const { isValid } = state;

                    toggleError(errors, brand, valid, isValid);
                },
                onError: (error) => {},
        }).mount('#customCard-container');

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

    function toggleError(errors, brand , valid = {}, isValid = false) {
        var errorEncryptedCardNumber = false;
        var errorEncryptedExpiryDate = false;
        var errorEncryptedSecurityCode = false;
        var errorMsgAdyenEncryptedCardNumber = "";
        var errorMsgAdyenEncryptedExpiryDate = "";
        var errorMsgAdyenEncryptedSecurityCode = "";

        if(typeof errors === 'undefined') {
            console.log('errors', errors);
            errorEncryptedCardNumber = true;
            errorMsgAdyenEncryptedCardNumber = "Enter the complete card number";
            errorEncryptedExpiryDate = true;
            errorMsgAdyenEncryptedExpiryDate = "Enter a valid expiry date";
            errorEncryptedSecurityCode = true;
            errorMsgAdyenEncryptedSecurityCode = "Enter a valid CVV";
        }

        if(valid){
            console.log('valid' , valid);
            if(!valid.encryptedCardNumber){
                errorEncryptedCardNumber = true;
                errorMsgAdyenEncryptedCardNumber = "Enter the complete card number";
            }
            if(!valid.encryptedExpiryYear){
                errorEncryptedExpiryDate = true;
                errorMsgAdyenEncryptedExpiryDate = "Enter a valid expiry year";
            }
            if(!valid.encryptedExpiryMonth){
                errorEncryptedExpiryDate = true;
                errorMsgAdyenEncryptedExpiryDate = "Enter a valid expiry month";
            }
            if(!valid.encryptedSecurityCode && !isValid){
                errorEncryptedSecurityCode = true;
                errorMsgAdyenEncryptedSecurityCode = "Enter a valid CVV";
            }
        }

        if(errors){
            if(errors.encryptedCardNumber){
                if(Object.keys(errors.encryptedCardNumber).length > 0){
                    errorEncryptedCardNumber = true;
                    errorMsgAdyenEncryptedCardNumber = errors.encryptedCardNumber.errorI18n || 'An error occurred'
                }
            }
            if(errors.encryptedExpiryDate){
                if(Object.keys(errors.encryptedExpiryDate).length > 0){
                    errorEncryptedExpiryDate = true;
                    errorMsgAdyenEncryptedExpiryDate = errors.encryptedExpiryDate.errorI18n || 'An error occurred'
                }
            }
            if(errors.encryptedSecurityCode){
                if(Object.keys(errors.encryptedSecurityCode).length > 0){
                    errorEncryptedSecurityCode = true;
                    errorMsgAdyenEncryptedSecurityCode = errors.encryptedSecurityCode.errorI18n || 'An error occurred'
                }
            }
        }

        if (errorEncryptedCardNumber || errorEncryptedExpiryDate || errorEncryptedSecurityCode) {
            if (errorEncryptedExpiryDate) {
                $('#{{$methodData->gateway_key}}_card_expiry').parent().find('.error_input').html(errorMsgAdyenEncryptedExpiryDate);
                expirationDateAirwallexAccepted = false;
                msgExpirationDate = errorMsgAdyenEncryptedExpiryDate;
            }
            if (errorEncryptedCardNumber) {
                $('#{{$methodData->gateway_key}}_card_number').parent().find('.error_input').html(errorMsgAdyenEncryptedCardNumber);
                cardAirwallexAccepted = false;
                msgCard = errorMsgAdyenEncryptedCardNumber;
            }
            if (errorEncryptedSecurityCode) {
                $('#{{$methodData->gateway_key}}_card_cvv').parent().find('.error_input').html(errorMsgAdyenEncryptedSecurityCode);
                cvvAirwallexAccepted = false;
                msgCvv = errorMsgAdyenEncryptedSecurityCode;
            }
        }

        if (!errorEncryptedExpiryDate) {
            $('#{{$methodData->gateway_key}}_card_expiry').parent().find('.error_input').html('');
            expirationDateAirwallexAccepted = true;
        }
        if (!errorEncryptedCardNumber) {
            if(brand){
                if(!cardTypesAccepted.includes(brand)) {
                    $('#{{$methodData->gateway_key}}_card_number').parent().find('.error_input').html('Card type not support.');
                    cardAirwallexAccepted = false;
                    msgCard = 'Card type not support.';
                } else {
                    $('#{{$methodData->gateway_key}}_card_number').parent().find('.error_input').html('');
                    cardAirwallexAccepted = true;
                }
            }else {
                $('#{{$methodData->gateway_key}}_card_number').parent().find('.error_input').html('');
                cardAirwallexAccepted = true;
            }
        }
        if (!errorEncryptedSecurityCode) {
            $('#{{$methodData->gateway_key}}_card_cvv').parent().find('.error_input').html('');
            cvvAirwallexAccepted = true;
        }
    }

    function updateCardTypeIcon(cardBrand) {
        const cardTypeIcon = document.getElementById('adyen-card-brand-icon');

        const cardImages = {
            visa: 'https://d223iynz9gx8rj.cloudfront.net/uploads/visa-1665806099.svg',
            mc: 'https://d223iynz9gx8rj.cloudfront.net/uploads/master-card-1665806099.svg',
            diners: 'https://d3e5x5g6n8is1m.cloudfront.net/uploads/5diners-1735612053.svg',
            jcb: 'https://d3e5x5g6n8is1m.cloudfront.net/uploads/credit-debit-card-jcb-1700107358.svg',
            unionpay: 'https://d3e5x5g6n8is1m.cloudfront.net/uploads/credit-debit-card-union-pay-1700107358.svg',
            maestro: 'https://d3e5x5g6n8is1m.cloudfront.net/uploads/9maestro-1735612054.svg',
        };

        if (cardBrand && cardImages[cardBrand]) {
            cardTypeIcon.src = cardImages[cardBrand];
            cardTypeIcon.style.display = 'inline';
        } else {
            cardTypeIcon.src = 'https://checkoutshopper-live.cdn.adyen.com/checkoutshopper/images/logos/nocard.svg';
        }
    }

    $(document).ready(function() {
        init();
        const borderDefaultColor = "#ddd";
        const borderSelectedColor = "#0174C3";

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

            const brand = currentCardState.paymentMethod?.brand || '';
            const { errors } = currentCardState;
            const { valid } = currentCardState;
            const { isValid } = currentCardState;

            toggleError(errors, brand, valid, isValid);

            var checkForm2 = cardAirwallexAccepted && expirationDateAirwallexAccepted && cvvAirwallexAccepted;

            if(!checkForm1 || !checkForm2) {
                $('#loading-bar').hide();
                $('button[name="continue"]').attr('disabled', false);

                scrollToError();

                event.preventDefault();
            } else {
                customCard.submit();
            }
        });
        var csrfToken = $('meta[name="csrf-token"]').attr('content');
        var cardFirstName = $('input[name="{{$methodData->gateway_key}}_card_first_name"]');
        var cardLastName = $('input[name="{{$methodData->gateway_key}}_card_last_name"]');
        var address = $('input[name="{{$methodData->gateway_key}}_address"]');
        var city = $('input[name="{{$methodData->gateway_key}}_city"]');
        var state = $('input[name="{{$methodData->gateway_key}}_state"]');
        var zipcode = $('input[name="{{$methodData->gateway_key}}_zipcode"]');
        var country = $('select[name="{{$methodData->gateway_key}}_country"]');
        var cardName = $('input[name="{{$methodData->gateway_key}}_card_name"]');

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

        function scrollToError() {
            var methodSelected = $('input[name="radioGroup"]:checked');
            var scrollPos = methodSelected.offset().top;

            $('html, body').animate({
                scrollTop: scrollPos
            }, 1000);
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
