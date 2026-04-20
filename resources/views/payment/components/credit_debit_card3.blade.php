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
                $icon_union_pay = !empty($icon) ? $icon->union_pay : '';
            @endphp
            <div class="flex gap-[6px]">
                <img class="lg:w-[50px] lg:h-[30px]" src="{{$icon_visa_card}}" loading="lazy"
                     alt="Visa card" title="Visa card" />
                <img class="lg:w-[50px] lg:h-[30px]" src="{{$icon_master_card}}" loading="lazy"
                     alt="Master card" title="Master card" />
                <img class="lg:w-[50px] lg:h-[30px]" src="{{$icon_union_pay}}" loading="lazy"
                     alt="UnionPay" title="UnionPay" />
            </div>
        </label>
    </div>
    <div class="collapse-content hidden mt-[10px]" id="content_{{$methodData->gateway_key}}">

        <div id="{{$methodData->gateway_key}}_payment_error_message" class="hidden bg-[#f2dede] border-[#ebccd1] rounded border p-[10px] text-center text-sm lg:text-base mb-[10px]">
            <span class="text-red-600">

            </span>
        </div>

        <form id ="form_{{$methodData->gateway_key}}" method="post" action="{{route('payment.handle.paypal-direct')}}">
            <div class="border rounded-md border-[#ddd] p-[15px] lg:p-5 mb-[15px] lg:p-[20px]">
                <h3 class="text-[#000] font-bold text-base leading-5 mb-[15px]">
                    Enter card information
                </h3>
                @csrf

                <div class="mb-[15px]">
                    <label for="card-number" class="text-[#333] text-xs font-bold">Card number
                        <span class="text-[#C72615]">*</span></label>
                    <div class="relative">
                                <span class="flex absolute gap-1 top-[5px] right-[5px]">
                                    <img class="opacity-50" src="{{$icon_visa_card}}" loading="lazy" alt="Visa card"
                                         id="{{$methodData->gateway_key}}_creditcard_visa"
                                         title="Visa card" />
                                    <img class="opacity-50" src="{{$icon_master_card}}" loading="lazy" alt="Master card"
                                         id="{{$methodData->gateway_key}}_creditcard_master"
                                         title="Master card" />
                                    <img class="opacity-50" src="{{$icon_union_pay}}" loading="lazy" alt="UnionPay"
                                         id="{{$methodData->gateway_key}}_creditcard_union_pay"
                                         title="UnionPay" />
                                </span>
                        <div   name="{{$methodData->gateway_key}}_card_number"
                               id="{{$methodData->gateway_key}}_card_number"
                               class=" mt-[6px] border border-[#E0DFDD] text-[#767676] rounded-md focus:ring-blue-500 focus:border-blue-500 block w-full  text-base p-3"
                              /></div>
                        <span class="text-red-600 text-xs error_input">

                        </span>
                    </div>
                </div>

                <div class="flex gap-[15px] lg:gap-5">
                    <div class="lg:w-6/12 flex-1">
                        <label for="{{$methodData->gateway_key}}_card_expiry" class="text-[#333] text-xs font-bold">Expiry date
                            <span class="text-[#C72615]">*</span></label>
                        <div class="flex gap-[5px] lg:gap-[10px]">

                            <div class="w-full">
                                <div
                                    class="mt-[6px] border border-[#E0DFDD] text-[#767676] rounded-md focus:ring-blue-500 focus:border-blue-500 block w-full p-3 text-[13px] leading-5 "
                                    name="{{$methodData->gateway_key}}_card_expiry"
                                    id="{{$methodData->gateway_key}}_card_expiry">
                                </div>

                                <span class="text-red-600 text-xs error_input">

                                </span>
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
                               class="mt-[6px] border border-[#E0DFDD] text-[#767676] rounded-md focus:ring-blue-500 focus:border-blue-500 block w-full p-3 text-base"
                            /></div>
                        <span class="text-red-600 text-xs error_input">

                        </span>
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
<script type="text/javascript" src="https://js.stripe.com/v3/"></script>
<script type="text/javascript">

    var stripe = Stripe('{{$stripePublishableKey}}');
    var elements = stripe.elements();
    var inputElemetStyle = {
        base: {
            fontFamily: 'Tahoma ,Geneva, sans-serif',
            fontSize: '12px',
            color:"#606060",
        },
        invalid: {
            color: '#606060',
            '::placeholder': {
                color: '#606060',
            },
        },
    };

    var cardNumber = elements.create('cardNumber', {
        style: inputElemetStyle,
        placeholder: '•••• •••• •••• ••••',
    });
    cardNumber.mount('#{{$methodData->gateway_key}}_card_number');

    var cardExpiry = elements.create('cardExpiry', {
        style: inputElemetStyle,
    });
    cardExpiry.mount('#{{$methodData->gateway_key}}_card_expiry');

    var cardCvc = elements.create('cardCvc', {
        style: inputElemetStyle,
        placeholder: '•••',
    });
    cardCvc.mount('#{{$methodData->gateway_key}}_card_cvv');

    var cardAccepted = false;

    cardNumber.addEventListener('change', function (event) {

        var brand = event.brand;

        if (brand == 'visa') {
            $('#{{$methodData->gateway_key}}_creditcard_visa').removeClass('opacity-50');
            $('#{{$methodData->gateway_key}}_creditcard_master').addClass('opacity-50');
            $('#{{$methodData->gateway_key}}_creditcard_union_pay').addClass('opacity-50');
            $('#{{$methodData->gateway_key}}_card_number').parent().find('.error_input').html('');
            cardAccepted = true;
        } else if ( brand == "mastercard") {
            $('#{{$methodData->gateway_key}}_creditcard_visa').addClass('opacity-50');
            $('#{{$methodData->gateway_key}}_creditcard_union_pay').addClass('opacity-50');
            $('#{{$methodData->gateway_key}}_creditcard_master').removeClass('opacity-50');
            $('#{{$methodData->gateway_key}}_card_number').parent().find('.error_input').html('');
            cardAccepted = true;
        } else if ( brand == "unionpay") {
            $('#{{$methodData->gateway_key}}_creditcard_visa').addClass('opacity-50');
            $('#{{$methodData->gateway_key}}_creditcard_master').addClass('opacity-50');
            $('#{{$methodData->gateway_key}}_creditcard_union_pay').removeClass('opacity-50');
            $('#{{$methodData->gateway_key}}_card_number').parent().find('.error_input').html('');
            cardAccepted = true;
        } else {
            $('#{{$methodData->gateway_key}}_creditcard_visa').addClass('opacity-50');
            $('#{{$methodData->gateway_key}}_creditcard_master').addClass('opacity-50');
            $('#{{$methodData->gateway_key}}_creditcard_union_pay').addClass('opacity-50');
            $('#{{$methodData->gateway_key}}_card_number').parent().find('.error_input').html('Card type not support.');
            cardAccepted = false;
        }
        if(event.empty){
            $('#{{$methodData->gateway_key}}_card_number').parent().find('.error_input').html('');
            cardAccepted = false;
        }
        if(event.error != null){
            $('#{{$methodData->gateway_key}}_creditcard_visa').addClass('opacity-50');
            $('#{{$methodData->gateway_key}}_creditcard_master').addClass('opacity-50');
            $('#{{$methodData->gateway_key}}_creditcard_union_pay').addClass('opacity-50');
            $('#{{$methodData->gateway_key}}_card_number').parent().find('.error_input').html(event.error.message);
            cardAccepted = false;
        }
    });

    var expiryAccepted = false;
    cardExpiry.addEventListener('change', function (event) {
        if(event.error != null){
            $('#{{$methodData->gateway_key}}_card_expiry').parent().find('.error_input').html(event.error.message);
            expiryAccepted = false;
        }else{
            $('#{{$methodData->gateway_key}}_card_expiry').parent().find('.error_input').html('');
            expiryAccepted = true
        }
    });

    var cvvAccepted = false;
    cardCvc.addEventListener('change', function (event) {
        if(event.error != null){
            $('#{{$methodData->gateway_key}}_card_cvv').parent().find('.error_input').html(event.error.message);
            cvvAccepted = false;
        }else{
            $('#{{$methodData->gateway_key}}_card_cvv').parent().find('.error_input').html('');
            cvvAccepted = true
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
            var checkForm2 = checkValidPaymentForm();

            if(!checkForm1 || !checkForm2) {
                $('#loading-bar').hide();
                $('button[name="continue"]').attr('disabled', false);

                var methodSelected = $('input[name="radioGroup"]:checked');
                var scrollPos = methodSelected.offset().top;

                $('html, body').animate({
                    scrollTop: scrollPos
                }, 1000);

                event.preventDefault();
            }else {
                var cardNumberElement = elements.getElement('cardNumber')

                stripe.createPaymentMethod({
                    type: 'card',
                    card: cardNumberElement
                }).then(function(result) {
                    if (result.error) {
                        var message = result.error.message;
                        $('#{{$methodData->gateway_key}}_payment_error_message').removeClass('hidden');
                        $("#{{$methodData->gateway_key}}_payment_error_message span").text(message);

                        $('#loading-bar').hide();
                        $('button[name="continue"]').attr('disabled', false);
                    } else {
                        handlePaymentIntent(result)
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

        function checkValidPaymentForm(){
            var cardElementContainer = document.querySelector('#{{$methodData->gateway_key}}_card_number');
            var cardElementEmpty = cardElementContainer.classList.contains('StripeElement--empty');

            if(cardElementEmpty){
                $('#{{$methodData->gateway_key}}_creditcard_visa').addClass('opacity-50');
                $('#{{$methodData->gateway_key}}_creditcard_master').addClass('opacity-50');
                $('#{{$methodData->gateway_key}}_card_number').parent().find('.error_input').html('This field is required');
            }

            var expiryElementContainer = document.querySelector('#{{$methodData->gateway_key}}_card_expiry');
            var expiryElementEmpty = expiryElementContainer.classList.contains('StripeElement--empty');

            if(expiryElementEmpty){
                $('#{{$methodData->gateway_key}}_card_expiry').parent().find('.error_input').html('This field is required');
            }

            var cvcElementContainer = document.querySelector('#{{$methodData->gateway_key}}_card_cvv');
            var cvcElementEmpty = cvcElementContainer.classList.contains('StripeElement--empty');

            if(cvcElementEmpty){
                $('#{{$methodData->gateway_key}}_card_cvv').parent().find('.error_input').html('This field is required');
            }

            if(cardAccepted && expiryAccepted && cvvAccepted && !cardElementEmpty && !expiryElementEmpty && !cvcElementEmpty){
                return true;
            }
            return false
        }
        function handlePaymentIntent(result) {
            var csrfToken = $('meta[name="csrf-token"]').attr('content');
            var firstName = $('input[name="{{$methodData->gateway_key}}_card_first_name"]').val();
            var lastName = $('input[name="{{$methodData->gateway_key}}_card_last_name"]').val();
            var country = $('select[name="{{$methodData->gateway_key}}_country"]').val();
            var address = $('input[name="{{$methodData->gateway_key}}_address"]').val();
            var city = $('input[name="{{$methodData->gateway_key}}_city"]').val();
            var zipCode = $('input[name="{{$methodData->gateway_key}}_zipcode"]').val();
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
                payment_method_id: result.paymentMethod.id,
                card_first_name: firstName,
                card_last_name: lastName,
                card_last_number: result.paymentMethod.card.last4,
                card_type: result.paymentMethod.card.brand,
                country: country,
                country_name: $('select[name="{{$methodData->gateway_key}}_country"] option:selected').text(),
                address: address,
                city: city,
                zipcode: zipCode,
                state: state
            };

            var cardNumberElement = elements.getElement('cardNumber')
            $.ajax({
                type: 'POST',
                url: '{{route('payment.handle.stripe')}}',
                data: formData,
                success: function(response) {
                    if(response.success){
                        var clientSecret = response.data.client_secret;
                        var redirect = response.data.redirect_link;
                        stripe.confirmCardPayment(clientSecret, {
                            payment_method: {
                                card: cardNumberElement,
                                billing_details: {
                                    "address": {
                                        "city": city,
                                        "country": country,
                                        "postal_code": zipCode,
                                        "state": state
                                    },
                                    "name": firstName +' '+lastName,
                                },
                            }
                        }).then(() => {
                            window.location.href = redirect;
                        });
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
                            if(response.data){
                                if(response.data.redirect_link){
                                   window.location.href = response.data.redirect_link;
                                }
                            }
                        } catch (error) {
                            console.error("Error parsing: " + error);
                        }
                    }else if(xhr.status === 422){
                        if(xhr.responseJSON){
                            var errorResponse = xhr.responseJSON;
                            $.each(errorResponse.errors, function(key, value) {
                                var inputName = "{{$methodData->gateway_key}}" + "_" + key;
                                if(key == 'country'){
                                    var inputElement = $('select[name=' + inputName + ']');
                                }else{
                                    var inputElement = $('input[name=' + inputName + ']');
                                }
                                inputElement.parent().find('.error_input').html(value);
                            });
                        }
                    }else{
                        errorMessage = "An error occurred while processing your payment.";
                        $('#{{$methodData->gateway_key}}_payment_error_message').removeClass('hidden');
                        $("#{{$methodData->gateway_key}}_payment_error_message span").text(errorMessage);
                    }
                }
            });
        }
        @if(session()->has("{$methodData->gateway_key}_gateway_key"))
            @if(session()->get("{$methodData->gateway_key}_gateway_key") == $methodData->gateway_key)
                var radioSelected = $('#radioButton_{{$methodData->gateway_key}}');
                radioSelected.attr('checked', true);
                var parentDiv = radioSelected.parent();
                $('.radioButton').css('border-color', borderDefaultColor);
                parentDiv.css('border-color', borderSelectedColor);

                var divContentId = '#content_'+'{{$methodData->gateway_key}}'
                $('.collapse-content').hide();
                $(divContentId).show();
            @endif
        @endif

    });
</script>
