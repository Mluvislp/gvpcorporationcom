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
                @if($addMethodNameDetailWorldPayCard)
                    {{$methodData->gateway_title . ' (WorldPay)'}}
                @else
                    {{$methodData->gateway_title}}
                @endif
            </div>
            @php
                $icon = json_decode($methodData->gateway_icon);
                $icon_visa_card = !empty($icon) ? ($icon->visa_card ?? ($icon->visa_card ?? '')) : '';
                $icon_master_card = !empty($icon) ? ($icon->master_card ?? ($icon->master_card ?? '')) : '';
                $icon_jcb = !empty($icon) ? ($icon->jcb ?? ($icon->jcb ?? '')) : '';
                $icon_discover = !empty($icon) ? ($icon->discover ?? ($icon->discover ?? '')) : '';
            @endphp
            <div class="flex gap-[6px]">
                @if($icon_visa_card)
                    <img class="lg:w-[50px] lg:h-[30px]" src="{{$icon_visa_card}}" loading="lazy" alt="Visa card" title="Visa card" />
                @endif
                @if($icon_master_card)
                    <img class="lg:w-[50px] lg:h-[30px]" src="{{$icon_master_card}}" loading="lazy" alt="Master card" title="Master card" />
                @endif
                @if($icon_jcb)
                    <img class="lg:w-[50px] lg:h-[30px]" src="{{$icon_jcb}}" loading="lazy" alt="JCB" title="JCB" />
                @endif
                @if($icon_discover)
                    <img class="lg:w-[50px] lg:h-[30px]" src="{{$icon_discover}}" loading="lazy" alt="Discover" title="Discover" />
                @endif
            </div>
        </label>
    </div>
    <div class="collapse-content hidden mt-[10px]" id="content_{{$methodData->gateway_key}}">
        <div id="{{$methodData->gateway_key}}_payment_error_message" class="hidden bg-[#f2dede] border-[#ebccd1] rounded border p-[10px] text-center text-sm lg:text-base mb-[10px] break-words overflow-wrap-anywhere">
            <span class="text-red-600 whitespace-normal break-words"></span>
        </div>
        <form id ="form_{{$methodData->gateway_key}}" method="post" action="#">
            <div class="border rounded-md border-[#ddd] p-[15px] lg:p-5 mb-[15px]">
                <h3 class="text-[#000] font-bold text-base leading-5 mb-[15px]">
                    Enter card information
                </h3>
                <div class="mb-[15px]">
                    <label class="text-[#333] text-xs font-bold">Cardholder Name
                        <span class="text-[#C72615]">*</span>
                    </label>
                    <input id="{{$methodData->gateway_key}}_card_name" type="text" maxlength="255" name="{{$methodData->gateway_key}}_card_name"
                           class="h-10 mt-[6px] border border-[#E0DFDD] text-[#767676] rounded-md focus:ring-blue-500 focus:border-blue-500 block w-full py-[7px] px-[10px] text-[13px] leading-5"
                           required="" placeholder="Cardholder Name">
                    <span class="text-red-600 text-xs error_input"></span>
                </div>
                <div class="mb-[15px]">
                    <label class="text-[#333] text-xs font-bold">
                        Card number
                        <span class="text-[#C72615]">*</span>
                    </label>
                    <div id="{{$methodData->gateway_key}}_card_number"
                        class="mt-[6px] border border-[#E0DFDD] rounded-md bg-white p-[10px] worldpay-card-input"></div>
                    <span class="text-red-600 text-xs error_input"></span>
                </div>
                <div class="lg:flex gap-[15px] lg:gap-5">
                    <div class="lg:flex-1 mb-[15px]">
                        <label class="text-[#333] text-xs font-bold">
                            Expiry date
                            <span class="text-[#C72615]">*</span>
                        </label>
                        <div id="{{$methodData->gateway_key}}_card_expiry"
                            class="mt-[6px] border border-[#E0DFDD] rounded-md bg-white p-[10px] worldpay-card-input"></div>
                        <span class="text-red-600 text-xs error_input"></span>
                    </div>
                    <div class="w-[95px] lg:w-[170px] mb-[15px]">
                        <label class="text-[#333] text-xs font-bold">
                            CVV
                            <span class="text-[#C72615]">*</span>
                        </label>
                        <div id="{{$methodData->gateway_key}}_card_cvv"
                            class="mt-[6px] border border-[#E0DFDD] rounded-md bg-white p-[10px] worldpay-card-input"></div>
                        <span class="text-red-600 text-xs error_input"></span>
                    </div>
                </div>
            </div>
            @component('payment.components.billing_information', [
                                                                'methodData' => $methodData,
                                                                'comboCountry' => $comboCountry
                                                                ])
            @endcomponent
            <input name="_gl" type="hidden" >
            <input name="session_href" type="hidden" id="{{$methodData->gateway_key}}_session_href" >
        </form>
    </div>
</div>
@php
    $worldpayEnv = config('gateway.worldpay.environment', 'sandbox');
    $worldpayCheckoutId = config('gateway.worldpay.checkout_id') ?? '';
    $worldpaySdkSrc = $worldpayEnv === 'live' 
        ? 'https://access.worldpay.com/access-checkout/v2/checkout.js' 
        : 'https://try.access.worldpay.com/access-checkout/v2/checkout.js';
    $worldpaySessionBase = $worldpayEnv === 'live' ? 'https://access.worldpay.com' : 'https://try.access.worldpay.com';
@endphp
<style>
    .worldpay-card-input {
        height: 40px;
    }
    
    /* Fix text wrapping cho error message */
    [id$="_payment_error_message"] {
        word-wrap: break-word;
        word-break: break-word;
        overflow-wrap: break-word;
        white-space: normal;
        max-width: 100%;
        box-sizing: border-box;
    }
    
    [id$="_payment_error_message"] span {
        word-wrap: break-word;
        word-break: break-word;
        overflow-wrap: break-word;
        white-space: normal;
        display: inline-block;
        max-width: 100%;
    }
</style>
<script type="text/javascript">
    $(document).ready(function() {
        const borderDefaultColor = "#ddd";
        const borderSelectedColor = "#0174C3";

        const csrfToken = $('meta[name="csrf-token"]').attr('content');
        const worldpayCheckoutId = @json($worldpayCheckoutId);
        const worldpaySessionBase = @json($worldpaySessionBase);
        const worldpaySdkSrc = @json($worldpaySdkSrc);

        var worldpayCheckout = null;
        var worldpaySdkLoaded = false;
        var worldpayFieldMessages = {
            pan: 'Card number is required',
            expiry: 'Expiry date is required',
            cvv: 'Security code is required',
            panInvalid: 'Card number format is invalid',
            expiryInvalid: 'Expiry date format is invalid'
        };

        function loadWorldpaySdk() {
            return new Promise(function(resolve, reject) {
                if (worldpaySdkLoaded && window.Worldpay && window.Worldpay.checkout) {
                    resolve();
                    return;
                }

                if (window.Worldpay && window.Worldpay.checkout) {
                    worldpaySdkLoaded = true;
                    resolve();
                    return;
                }

                var script = document.createElement('script');
                script.src = worldpaySdkSrc;
                script.async = true;
                script.onload = function() {
                    worldpaySdkLoaded = true;
                    resolve();
                };
                script.onerror = function() {
                    reject('Unable to load payment gateway SDK. Please try again later.');
                };
                document.head.appendChild(script);
            });
        }

        function initialiseWorldpaySdk() {
            if (worldpayCheckout) {
                return;
            }

            if (!worldpayCheckoutId || worldpayCheckoutId === '') {
                showError('Payment gateway Checkout ID is not configured. Please check configuration in .env file');
                return;
            }

            var form = document.getElementById('form_{{$methodData->gateway_key}}');
            if (!form) {
                showError('Payment form not found.');
                return;
            }

            Worldpay.checkout.init({
                id: worldpayCheckoutId,
                form: '#form_{{$methodData->gateway_key}}',
                fields: {
                    pan: {
                        selector: '#{{$methodData->gateway_key}}_card_number',
                        placeholder: '•••• •••• •••• ••••'
                    },
                    expiry: {
                        selector: '#{{$methodData->gateway_key}}_card_expiry',
                        placeholder: 'MM / YY'
                    },
                    cvv: {
                        selector: '#{{$methodData->gateway_key}}_card_cvv',
                        placeholder: '•••'
                    }
                },
                styles: {
                    input: {
                        color: '#333',
                        'font-weight': '400',
                        'font-size': '14px',
                        'letter-spacing': '0.05em',
                        padding: '0',
                        border: 'none',
                        width: '100%',
                        height: '100%',
                        outline: 'none',
                        background: 'transparent'
                    },
                    'input#pan': {
                        'font-size': '14px'
                    },
                    'input.is-valid': {
                        color: '#333'
                    },
                    'input.is-invalid': {
                        color: '#C72615'
                    },
                    'input.is-onfocus': {
                        color: '#333',
                        outline: 'none'
                    }
                },
                accessibility: {
                    ariaLabel: {
                        pan: 'Card number',
                        expiry: 'Expiry date',
                        cvv: 'Security code'
                    },
                    lang: {
                        locale: 'en-GB'
                    },
                    title: {
                        enabled: true,
                        pan: 'Card number',
                        expiry: 'Expiry date',
                        cvv: 'Security code'
                    }
                },
                acceptedCardBrands: ["amex", "diners", "discover", "jcb", "maestro", "mastercard", "visa"],
                enablePanFormatting: true
            }, function(err, checkout) {
                if (err) {
                    console.error('Payment gateway init error:', err);
                    showError('Unable to initialize payment gateway: ' + (err.message || err));
                    return;
                }
                worldpayCheckout = checkout;
                }, 100);
            
        }

        function clearWorldpayFieldErrors() {
            $('#{{$methodData->gateway_key}}_card_number').parent().find('.error_input').html('');
            $('#{{$methodData->gateway_key}}_card_expiry').parent().find('.error_input').html('');
            $('#{{$methodData->gateway_key}}_card_cvv').parent().find('.error_input').html('');
        }

        function setWorldpayFieldError(fieldKey, message) {
            var fieldSelector = '';
            if (fieldKey === 'pan') {
                fieldSelector = '#{{$methodData->gateway_key}}_card_number';
            } else if (fieldKey === 'expiry') {
                fieldSelector = '#{{$methodData->gateway_key}}_card_expiry';
            } else if (fieldKey === 'cvv') {
                fieldSelector = '#{{$methodData->gateway_key}}_card_cvv';
            }

            if (!fieldSelector) {
                return;
            }

            $(fieldSelector).parent().find('.error_input').html(message || worldpayFieldMessages[fieldKey] || 'This field is required');
        }

        function normalizeWorldpayValidationErrors(err) {
            var fieldErrors = { pan: '', expiry: '', cvv: '' };
            var validationErrors = (err && (err.validationErrors || err.details || err.errors)) || null;

            function assignFieldError(key, value) {
                if (!key || !value) {
                    return;
                }

                var normalizedKey = (key + '').toLowerCase();
                var normalizedValue = typeof value === 'string'
                    ? value
                    : (value.message || value.error || value.description || '');

                if (!normalizedValue) {
                    return;
                }

                if (normalizedKey.indexOf('pan') !== -1 || normalizedKey.indexOf('cardnumber') !== -1 || normalizedKey.indexOf('card_number') !== -1 || normalizedKey.indexOf('number') !== -1) {
                    fieldErrors.pan = normalizedValue;
                }
                if (normalizedKey.indexOf('expiry') !== -1 || normalizedKey.indexOf('expirymonth') !== -1 || normalizedKey.indexOf('expiryyear') !== -1 || normalizedKey.indexOf('exp') !== -1) {
                    fieldErrors.expiry = normalizedValue;
                }
                if (normalizedKey.indexOf('cvv') !== -1 || normalizedKey.indexOf('cvc') !== -1 || normalizedKey.indexOf('securitycode') !== -1 || normalizedKey.indexOf('security_code') !== -1) {
                    fieldErrors.cvv = normalizedValue;
                }
            }

            if (Array.isArray(validationErrors)) {
                for (var i = 0; i < validationErrors.length; i++) {
                    var item = validationErrors[i];
                    if (!item) {
                        continue;
                    }
                    assignFieldError(item.field || item.key || item.code || '', item);
                    assignFieldError(item.message || '', item.message || '');
                }
            } else if (validationErrors && typeof validationErrors === 'object') {
                for (var key in validationErrors) {
                    if (!Object.prototype.hasOwnProperty.call(validationErrors, key)) {
                        continue;
                    }
                    assignFieldError(key, validationErrors[key]);
                }
            }

            var messageText = ((err && (err.message || err.error || err.description)) || '').toLowerCase();
            if (messageText) {
                if (!fieldErrors.pan && (messageText.indexOf('card number') !== -1 || messageText.indexOf('pan') !== -1)) {
                    fieldErrors.pan = worldpayFieldMessages.pan;
                }
                if (!fieldErrors.expiry && (messageText.indexOf('expiry') !== -1 || messageText.indexOf('expiration') !== -1)) {
                    fieldErrors.expiry = worldpayFieldMessages.expiry;
                }
                if (!fieldErrors.cvv && (messageText.indexOf('cvv') !== -1 || messageText.indexOf('cvc') !== -1 || messageText.indexOf('security code') !== -1)) {
                    fieldErrors.cvv = worldpayFieldMessages.cvv;
                }
            }

            return fieldErrors;
        }

        function renderWorldpayValidationErrors(fieldErrors) {
            var hasError = false;

            if (fieldErrors.pan) {
                setWorldpayFieldError('pan', fieldErrors.pan);
                hasError = true;
            }
            if (fieldErrors.expiry) {
                setWorldpayFieldError('expiry', fieldErrors.expiry);
                hasError = true;
            }
            if (fieldErrors.cvv) {
                setWorldpayFieldError('cvv', fieldErrors.cvv);
                hasError = true;
            }

            return hasError;
        }

        function renderRequiredWorldpayFieldErrors() {
            setWorldpayFieldError('pan', worldpayFieldMessages.pan);
            setWorldpayFieldError('expiry', worldpayFieldMessages.expiry);
            setWorldpayFieldError('cvv', worldpayFieldMessages.cvv);
        }

        function getWorldpayFieldState(fieldSelector) {
            var fieldEl = $(fieldSelector);
            var hasIframe = fieldEl.find('iframe').length > 0;
            var isValid = fieldEl.hasClass('is-valid');
            var isInvalid = fieldEl.hasClass('is-invalid');
            var isEmpty = fieldEl.hasClass('is-empty');

            // If SDK has not mounted yet, treat as empty.
            if (!hasIframe) {
                return {
                    valid: false,
                    empty: true,
                    invalid: false
                };
            }

            // Unknown state (no class yet) behaves as empty until user provides valid input.
            if (!isValid && !isInvalid && !isEmpty) {
                isEmpty = true;
            }

            return {
                valid: isValid,
                empty: isEmpty,
                invalid: isInvalid
            };
        }

        function checkWorldpayEmbeddedFields() {
            var panState = getWorldpayFieldState('#{{$methodData->gateway_key}}_card_number');
            var expiryState = getWorldpayFieldState('#{{$methodData->gateway_key}}_card_expiry');
            var cvvState = getWorldpayFieldState('#{{$methodData->gateway_key}}_card_cvv');
            var isValid = true;

            if (!panState.valid) {
                if (panState.empty) {
                    setWorldpayFieldError('pan', worldpayFieldMessages.pan);
                } else if (panState.invalid) {
                    setWorldpayFieldError('pan', worldpayFieldMessages.panInvalid);
                } else {
                    setWorldpayFieldError('pan', 'Enter the complete card number');
                }
                isValid = false;
            }
            if (!expiryState.valid) {
                if (expiryState.empty) {
                    setWorldpayFieldError('expiry', worldpayFieldMessages.expiry);
                } else if (expiryState.invalid) {
                    setWorldpayFieldError('expiry', worldpayFieldMessages.expiryInvalid);
                } else {
                    setWorldpayFieldError('expiry', 'Enter a valid expiry date');
                }
                isValid = false;
            }
            if (!cvvState.valid) {
                setWorldpayFieldError('cvv', cvvState.empty ? worldpayFieldMessages.cvv : 'Enter a valid security code');
                isValid = false;
            }

            return isValid;
        }

        function clearWorldpayFieldErrorBySelector(fieldSelector) {
            $(fieldSelector).parent().find('.error_input').html('');
        }

        function refreshWorldpayInlineErrors() {
            var panState = getWorldpayFieldState('#{{$methodData->gateway_key}}_card_number');
            var expiryState = getWorldpayFieldState('#{{$methodData->gateway_key}}_card_expiry');
            var cvvState = getWorldpayFieldState('#{{$methodData->gateway_key}}_card_cvv');

            if (panState.valid) {
                clearWorldpayFieldErrorBySelector('#{{$methodData->gateway_key}}_card_number');
            }
            if (expiryState.valid) {
                clearWorldpayFieldErrorBySelector('#{{$methodData->gateway_key}}_card_expiry');
            }
            if (cvvState.valid) {
                clearWorldpayFieldErrorBySelector('#{{$methodData->gateway_key}}_card_cvv');
            }
        }

        function bindWorldpayFieldStateObserver() {
            var selectors = [
                '#{{$methodData->gateway_key}}_card_number',
                '#{{$methodData->gateway_key}}_card_expiry',
                '#{{$methodData->gateway_key}}_card_cvv'
            ];

            selectors.forEach(function(selector) {
                var target = document.querySelector(selector);
                if (!target || target.__worldpayObserverBound) {
                    return;
                }

                var observer = new MutationObserver(function() {
                    refreshWorldpayInlineErrors();
                });

                observer.observe(target, {
                    attributes: true,
                    attributeFilter: ['class']
                });

                target.__worldpayObserverBound = true;
            });
        }

        $('input[name="radioGroup"]').change(function() {
            if ($('#radioButton_{{$methodData->gateway_key}}').is(':checked')) {   
                $('#loading-bar').show();
                loadWorldpaySdk().then(function() {
                    initialiseWorldpaySdk();
                    bindWorldpayFieldStateObserver();
                    $('#loading-bar').hide();
                }).catch(function(error) {
                    $('#loading-bar').hide();
                    showError(error);
                });
            }
        });

        $('button[name="continue"]').on('click', function(event) {
            var methodSelected = $('input[name="radioGroup"]:checked').val();

            if(methodSelected !== '{{$methodData->gateway_key}}'){
                return;
            }

            hideError();
            clearWorldpayFieldErrors();

            $('#loading-bar').show();
            $('button[name="continue"]').attr('disabled', true);

            var checkForm1 = checkBillingInformation();
            var checkWorldpayForm = false;

            if (!worldpayCheckout) {
                showError('Payment gateway is not initialized. Please try again.');
                $('#loading-bar').hide();
                $('button[name="continue"]').attr('disabled', false);
                event.preventDefault();
                return;
            }

            checkWorldpayForm = checkWorldpayEmbeddedFields();

            if(!checkForm1 || !checkWorldpayForm) {
                if (!checkWorldpayForm) {
                    showError('Please complete card information.');
                }
                $('#loading-bar').hide();
                $('button[name="continue"]').attr('disabled', false);
                var methodSelected = $('input[name="radioGroup"]:checked');
                var scrollPos = methodSelected.offset().top;

                $('html, body').animate({
                    scrollTop: scrollPos
                }, 1000);

                event.preventDefault();
            } else {
                worldpayCheckout.generateSessions(function(err, sessions) {
                    if (err) {
                        $('#loading-bar').hide();
                        $('button[name="continue"]').attr('disabled', false);
                        var fieldErrors = normalizeWorldpayValidationErrors(err);
                        var hasFieldErrors = renderWorldpayValidationErrors(fieldErrors);

                        if (hasFieldErrors) {
                            showError('Please complete card information.');
                        } else {
                            renderRequiredWorldpayFieldErrors();
                            showError('Unable to create payment session: ' + (err.message || err));
                        }
                        return;
                    }

                    if (sessions && sessions.card) {
                        worldpaySessionHref = sessions.card;
                        $('#{{$methodData->gateway_key}}_session_href').val(worldpaySessionHref);
                        $('#loading-bar').hide();
                        submitWorldPayOrder();
                    } else {
                        $('#loading-bar').hide();
                        $('button[name="continue"]').attr('disabled', false);
                        showError('Unable to create payment session.');
                    }
                });
            }
        });

        function showError(message) {
            $('#{{$methodData->gateway_key}}_payment_error_message').removeClass('hidden');
            $('#{{$methodData->gateway_key}}_payment_error_message span').text(message);
            
            var errorDiv = $('#{{$methodData->gateway_key}}_payment_error_message');
            if (errorDiv.length) {
                var scrollPos = errorDiv.offset().top - 100;
                $('html, body').animate({
                    scrollTop: scrollPos
                }, 500);
            }
        }
        
        function hideError() {
            $('#{{$methodData->gateway_key}}_payment_error_message').addClass('hidden');
            $('#{{$methodData->gateway_key}}_payment_error_message span').text('');
        }

        function submitWorldPayOrder() {
            var firstName = $('input[name="{{$methodData->gateway_key}}_card_first_name"]').val();
            var lastName = $('input[name="{{$methodData->gateway_key}}_card_last_name"]').val();
            var country = $('select[name="{{$methodData->gateway_key}}_country"]').val();
            var address = $('input[name="{{$methodData->gateway_key}}_address"]').val();
            var city = $('input[name="{{$methodData->gateway_key}}_city"]').val();
            var zipCode = $('input[name="{{$methodData->gateway_key}}_zipcode"]').val();
            var cardName = $('input[name="{{$methodData->gateway_key}}_card_name"]').val();
            var arrCountry = ['US', 'CA', 'IT', 'NL', 'AE'];
            var state = '';

            if (jQuery.inArray(country, arrCountry) != -1) {
                state = $('#{{$methodData->gateway_key}}_state_slb').val();
            } else {
                state = $('#{{$methodData->gateway_key}}_state_input').val();
            }

            $('#loading-bar').show();

            $.ajax({
                url: '{{route("payment.create.worldpay")}}',
                method: 'POST',
                data: {
                    gvctoken: "{{$gvcToken}}",
                    _gl: $('#anchorCrossDomain').attr('href') ? $('#anchorCrossDomain').attr('href').split("_gl=")[1] : '',
                    session_href: worldpaySessionHref,
                    card_first_name: firstName,
                    card_last_name: lastName,
                    card_name: cardName,
                    address: address,
                    city: city,
                    state: state,
                    zipcode: zipCode,
                    country: country,
                    country_name: $('select[name="{{$methodData->gateway_key}}_country"] option:selected').text(),
                    _token: csrfToken
                },
                success: function(response) {
                    if (response.success) {
                        if (response.data.is_success && !response.data.requires_3ds) {
                            var redirectUrl = '{{route("payment.capture.worldpay")}}?gvctoken=' + encodeURIComponent('{{$gvcToken}}');
                            window.location.href = redirectUrl;
                        } else if (response.data.requires_3ds) {
                            var paymentData = response.data.payment_data || {};
                            var fullResponse = paymentData.full_response || {};
                            if (paymentData.deviceDataCollection && paymentData.deviceDataCollection.jwt && paymentData.deviceDataCollection.url) {
                                handleDeviceDataCollection(paymentData.deviceDataCollection, paymentData.transaction_reference);
                            } else {
                                $('#loading-bar').hide();
                                $('button[name="continue"]').attr('disabled', false);
                                showError(response.data.message || 'Payment failed. Please try again.');
                            }
                        } else {
                            $('#loading-bar').hide();
                            $('button[name="continue"]').attr('disabled', false);
                            showError(response.data.message || 'Payment failed. Please try again.');
                        }
                    } else {
                        $('#loading-bar').hide();
                        $('button[name="continue"]').attr('disabled', false);
                        showError(response.message || 'Unable to create order. Please try again.');
                    }
                },
                error: function(xhr, status, error) {
                    $('#loading-bar').hide();
                    $('button[name="continue"]').attr('disabled', false);

                    var errorMsg = 'Unable to create order. Please try again.';

                    if (xhr && xhr.responseJSON && xhr.responseJSON.message) {
                        errorMsg = xhr.responseJSON.message;
                    } else if (xhr && xhr.responseText) {
                        try {
                            var response = JSON.parse(xhr.responseText);
                            if (response && response.message) errorMsg = response.message;
                        } catch(e) {

                         }
                    } else if (error) {
                        errorMsg = error;
                    }

                    showError(errorMsg);
                }
            });
        }

        function handleDeviceDataCollection(deviceDataCollection, transactionReference) {
            $('#loading-bar').show();
            if (!deviceDataCollection || !deviceDataCollection.jwt || !deviceDataCollection.url) {
                console.error('Invalid device data collection data', deviceDataCollection);
                $('#loading-bar').hide();
                $('button[name="continue"]').attr('disabled', false);
                showError('Invalid device data collection data');
                return;
            }

            var jwt = deviceDataCollection.jwt;
            var ddcUrl = deviceDataCollection.url;
            var bin = deviceDataCollection.bin || '';

            var ddcFormUrl = '{{route("payment.worldpay.ddc-form")}}?gvctoken=' + encodeURIComponent('{{$gvcToken}}') + '&jwt=' + encodeURIComponent(jwt) + 
                           '&url=' + encodeURIComponent(ddcUrl) + 
                           '&bin=' + encodeURIComponent(bin) +
                           '&transactionReference=' + encodeURIComponent(transactionReference);

            var iframe = document.createElement('iframe');
            iframe.id = 'worldpay-ddc-iframe';
            iframe.height = '1';
            iframe.width = '1';
            iframe.style.display = 'none';
            iframe.style.position = 'absolute';
            iframe.style.visibility = 'hidden';
            iframe.src = ddcFormUrl;
            document.body.appendChild(iframe);

            var ddcIframeWindow = null;
            iframe.onload = function() {
                try {
                    ddcIframeWindow = iframe.contentWindow;
                    console.log('DDC iframe loaded');
                    $('#loading-bar').hide();
                } catch(e) {
                    $('#loading-bar').hide();
                    console.warn('Cannot access iframe contentWindow (cross-origin):', e);
                }
            };

            var ddcMessageHandler = function(event) {
                if (event.origin && (
                    event.origin.includes('chrome-extension://') || 
                    event.origin.includes('moz-extension://') ||
                    event.origin.includes('safari-extension://')
                )) {
                    return;
                }

                var allowedOrigins = [
                    'https://centinelapistag.cardinalcommerce.com',
                    'https://centinelapi.cardinalcommerce.com'
                ];
                    
                var originMatch = false;
                for (var i = 0; i < allowedOrigins.length; i++) {
                    if (event.origin === allowedOrigins[i]) {
                        originMatch = true;
                        break;
                    }
                }
                    
                if (!originMatch) {
                    return;
                }

                var message = event.data;

                if (typeof message === 'string') {
                    try {
                        message = JSON.parse(message);
                    } catch(e) {
                        return;
                    }
                }

                if (!message || (message.MessageType !== 'profile.completed' && message.messageType !== 'profile.completed')) {
                    return;
                }

                if (ddcIframeWindow && event.source !== ddcIframeWindow && event.source !== window) {
                    return;
                }

                clearTimeout(ddcTimeout);
                
                window.removeEventListener('message', ddcMessageHandler, false);
                
                var iframeEl = document.getElementById('worldpay-ddc-iframe');
                if (iframeEl) {
                    iframeEl.remove();
                }

                var status = message.Status || message.status;
                var sessionId = message.SessionId || message.sessionId;

                if (status === true && sessionId) {
                    var postData = {
                        gvctoken: '{{$gvcToken}}',
                        session_id: sessionId,
                        _token: '{{ csrf_token() }}'
                    };
                    
                    $('#loading-bar').show();

                    $.ajax({
                        url: '{{ route("payment.supply-3ds-device-data.worldpay") }}',
                        method: 'POST',
                        data: postData,
                        success: function(response) {
                            $('#loading-bar').hide();
                            if (response.success ) {
                                var responseData = response.data;
                                console.log('ddcMessageHandler responseData')
                                if (responseData.is_success) {
                                    var redirectUrl = '{{ route("payment.capture.worldpay") }}?gvctoken=' + encodeURIComponent('{{$gvcToken}}');
                                    window.location.href = redirectUrl;
                                }else{
                                    if (responseData.requires_3ds_challenge && responseData.challenge_data) {
                                        handle3DSChallenge(
                                            {
                                                jwt: responseData.challenge_data.jwt, 
                                                url: responseData.challenge_data.url, 
                                                reference: responseData.challenge_data.reference || ''
                                            }
                                        );
                                    } else {
                                        $('button[name="continue"]').attr('disabled', false);
                                        console.error(response.message || 'Failed to complete 3DS');
                                        showError(response.message || 'Failed to complete 3DS.');
                                    }
                                }
                            }else {
                                $('button[name="continue"]').attr('disabled', false);
                                console.error(response.message || 'Failed to complete 3DS');
                                showError(response.message || 'Failed to complete 3DS.');
                            }
                        },
                        error: function(xhr) {
                            $('#loading-bar').hide();
                            $('button[name="continue"]').attr('disabled', false);

                            let errorMsg = 'An error occurred during 3DS processing.';

                            if (xhr && xhr.responseJSON && xhr.responseJSON.message) {
                                errorMsg = xhr.responseJSON.message;
                            } else if (xhr && xhr.responseText) {
                                try {
                                    var parsed = JSON.parse(xhr.responseText);
                                    if (parsed && parsed.message) {
                                        errorMsg = parsed.message;
                                    }
                                } catch (e) {
                                }
                            }
                            showError(errorMsg);
                        }
                    });
                } else {
                    console.error('DDC completed but no SessionId - proceeding anyway', message);
                }
            };

            var ddcTimeout = setTimeout(function() {
                console.warn('DDC timeout after 10 seconds - proceeding without SessionId');
                window.removeEventListener('message', ddcMessageHandler, false);

                var iframeEl = document.getElementById('worldpay-ddc-iframe');
                if (iframeEl) {
                    iframeEl.remove();
                }
                
                $('button[name="continue"]').attr('disabled', false);
                showError('Failed to complete 3DS. Please try again.');
            }, 15000);

            window.addEventListener('message', ddcMessageHandler, false);
        }

        function handle3DSChallenge(challenge) {
            console.log('handle3DSChallenge', challenge);
            if (!challenge || !challenge.jwt || !challenge.url || !challenge.reference) {
                $('#loading-bar').hide();
                $('button[name="continue"]').attr('disabled', false);
                showError('Invalid 3DS challenge data');
                return;
            }

            var jwt = challenge.jwt;
            var challengeUrl = challenge.url;
            var challengeReference = challenge.reference || '';

            var challengeFormUrl = '{{route("payment.worldpay.challenge-form")}}?jwt=' + encodeURIComponent(jwt) + 
                                 '&url=' + encodeURIComponent(challengeUrl) + 
                                 '&reference=' + encodeURIComponent(challengeReference) +
                                 '&gvctoken=' + encodeURIComponent('{{$gvcToken}}');

            var modal = document.createElement('div');
            modal.id = 'worldpay-challenge-modal';
            modal.style.cssText = 'position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.7); z-index: 10000; display: flex; align-items: center; justify-content: center;';
            
            var modalContent = document.createElement('div');
            modalContent.style.cssText = 'background: white; border-radius: 8px; padding: 20px; max-width: 500px; width: 90%; max-height: 90vh; overflow: auto; position: relative;';
            
            var title = document.createElement('h3');
            title.textContent = '3D Secure Authentication';
            title.style.cssText = 'margin-top: 0; margin-bottom: 15px;';
            
            var closeBtn = document.createElement('button');
            closeBtn.innerHTML = '×';
            closeBtn.style.cssText = 'position: absolute; top: 10px; right: 10px; background: none; border: none; font-size: 24px; cursor: pointer; color: #666; width: 30px; height: 30px; line-height: 30px;';
            
            var iframe = document.createElement('iframe');
            iframe.id = 'worldpay-challenge-iframe';
            iframe.style.cssText = 'width: 100%; min-height: 400px; border: none;';
            iframe.src = challengeFormUrl;
            
            var challengeMessageHandler = function(event) {
                console.log('Parent window received challenge message:', event);
                var message = event.data;
                if (typeof message === 'string') {
                    try {
                        message = JSON.parse(message);
                    } catch(e) {
                        return;
                    }
                }

                if(!message) {
                    return;
                }

                var messageType = message.MessageType;

                if(!messageType) {
                    return;
                }

                if (messageType === 'challenge.completed') {
                    window.removeEventListener('message', challengeMessageHandler, false);
                    
                    var modalEl = document.getElementById('worldpay-challenge-modal');
                    if (modalEl) {
                        modalEl.remove();
                    }
                    
                    var returnUrl = '{{route("payment.capture.worldpay")}}?gvctoken=' + encodeURIComponent('{{$gvcToken}}');
                    window.location.href = returnUrl;
                }
            };
            
            window.addEventListener('message', challengeMessageHandler, false);
            
            closeBtn.onclick = function() {
                window.removeEventListener('message', challengeMessageHandler, false);
                modal.remove();
                $('#loading-bar').hide();
                $('button[name="continue"]').attr('disabled', false);
                showError('3DS authentication cancelled');
            };
            
            modalContent.appendChild(closeBtn);
            modalContent.appendChild(title);
            modalContent.appendChild(iframe);
            modal.appendChild(modalContent);
            document.body.appendChild(modal);
        }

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
            correct = correct & checkAndMarkInput(cardName, 255);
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
                
                loadWorldpaySdk().then(function() {
                    initialiseWorldpaySdk();
                    bindWorldpayFieldStateObserver();
                }).catch(function(error) {
                    showError(error);
                });
            @endif
        @endif
    });
</script>

