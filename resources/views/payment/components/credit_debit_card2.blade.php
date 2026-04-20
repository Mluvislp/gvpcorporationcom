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
                @if($addMethodNameDetailPayPalDirect)
                    {{$methodData->gateway_title . ' (PayPal)'}}
                @else
                    {{$methodData->gateway_title}}
                @endif  
            </div>
            @php
                $icon = json_decode($methodData->gateway_icon);
                $icon_visa_card = !empty($icon) ? $icon->visa_card : '';
                $icon_master_card = !empty($icon) ? $icon->master_card : '';
                $icon_diners_card = !empty($icon) ? $icon->diners_card : '';
                $icon_discover = !empty($icon) ? $icon->discover : '';
            @endphp
            <div class="flex gap-[6px]">
                <img class="lg:w-[50px] lg:h-[30px]" src="{{$icon_visa_card}}" loading="lazy"
                     alt="Visa card" title="Visa card" />
                <img class="lg:w-[50px] lg:h-[30px]" src="{{$icon_master_card}}" loading="lazy"
                     alt="Master card" title="Master card" />
                <img class="lg:w-[50px] lg:h-[30px]" src="{{$icon_discover}}" loading="lazy"
                         alt="Discover" title="Discover" />
                <img class="w-[50px] h-[30px]" width="50" height="47" src="{{$icon_diners_card}}" loading="lazy" 
                alt="Diners Club" title="Diners Club" />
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
                <h3 class="text-[#000] font-bold text-base leading-5 mb-[15px]">
                    Enter card information
                </h3>

                <input name="gvctoken" type="hidden" value="{{$gvcToken}}">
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
                                    <img class="opacity-50" src="{{$icon_discover}}" loading="lazy" alt="Discover"
                                         id="{{$methodData->gateway_key}}_creditcard_discover"
                                         title="Discover" />
                                    <img class="opacity-50" src="{{$icon_diners_card}}" loading="lazy" alt="Diners Club"
                                         id="{{$methodData->gateway_key}}_creditcard_diners"
                                         title="Diners Club" style="height: 28px;" />
                                </span>
                        <input type="number"
                               oninput="javascript: if (this.value.length > this.maxLength) this.value = this.value.slice(0, this.maxLength);"
                               maxlength = "16"
                               value="{{old("{$methodData->gateway_key}_card_number")}}"
                               name="{{$methodData->gateway_key}}_card_number"
                               class="mt-[6px] border border-[#E0DFDD] text-[#767676] rounded-md focus:ring-blue-500 focus:border-blue-500 block w-full py-[7px] px-[10px] text-[13px]"
                               required placeholder="•••• •••• •••• ••••" />
                        <span class="text-red-600 text-xs error_input">
                            @error ("{$methodData->gateway_key}_card_number")
                                {{ $message }}
                            @enderror
                        </span>
                    </div>
                </div>

                <div class="flex gap-[15px] lg:gap-5">
                    <div class="lg:w-6/12 flex-1">
                        <label for="{{$methodData->gateway_key}}_card_expiry_month" class="text-[#333] text-xs font-bold">Expiry date
                            <span class="text-[#C72615]">*</span></label>
                        <div class="flex gap-[5px] lg:gap-[10px]">

                            <div class="w-full">
                                <select
                                    class="h-10 mt-[6px] border border-[#E0DFDD] text-[#767676] rounded-md focus:ring-blue-500 focus:border-blue-500 block w-full py-[7px] px-[10px] text-[13px] leading-5  bg-no-repeat bg-[calc(100%-10px)_center]"
                                    name="{{$methodData->gateway_key}}_card_expiry_month">
                                    <option value="">Month</option>
                                    @for($i = 1; $i <= 12; $i++)
                                        @php
                                            $monthNum = str_pad($i, 2, '0', STR_PAD_LEFT);
                                            $selected = (old("{$methodData->gateway_key}_card_expiry_month") == $monthNum) ? 'selected' : '';
                                        @endphp
                                        <option value="{{$monthNum}}" {{$selected}}>{{$monthNum}}</option>
                                    @endfor
                                </select>

                                <span class="text-red-600 text-xs error_input">
                                    @error ("{$methodData->gateway_key}_card_expiry_month")
                                    {{ $message }}
                                    @enderror
                                </span>
                            </div>
                            <div class="w-full">
                                <select
                                    class="h-10 mt-[6px] border border-[#E0DFDD] text-[#767676] rounded-md focus:ring-blue-500 focus:border-blue-500 block w-full py-[7px] px-[10px] text-[13px] leading-5  bg-no-repeat bg-[calc(100%-10px)_center]"
                                    name="{{$methodData->gateway_key}}_card_expiry_year">
                                    <option value="">Year</option>
                                    @php
                                        $startYear = date('Y', time());
                                    @endphp
                                    @for($i = 0; $i <= 29; $i++)
                                        @php
                                            $selected = (old("{$methodData->gateway_key}_card_expiry_year") == $startYear + $i) ? 'selected' : '';
                                        @endphp
                                        <option value="{{$startYear + $i}}" {{$selected}}>{{$startYear + $i}}</option>
                                    @endfor
                                </select>
                                <span class="text-red-600 text-xs error_input">
                                    @error ("{$methodData->gateway_key}_card_expiry_year")
                                    {{ $message }}
                                    @enderror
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
                        <input type="number"
                               pattern="\d*"
                               oninput="javascript: if (this.value.length > this.maxLength) this.value = this.value.slice(0, this.maxLength);"
                               maxlength="3"
                               name="{{$methodData->gateway_key}}_card_cvv"
                               value="{{old("{$methodData->gateway_key}_card_cvv")}}"
                               class="h-10 mt-[6px] border border-[#E0DFDD] text-[#767676] rounded-md focus:ring-blue-500 focus:border-blue-500 block w-full py-[7px] px-[10px] text-[13px]"
                               required placeholder="•••" />
                        <span class="text-red-600 text-xs error_input">
                            @error ("{$methodData->gateway_key}_card_cvv")
                                {{ $message }}
                            @enderror
                        </span>
                    </div>
                </div>
            </div>
            @component('payment.components.billing_information', [
                                                                'methodData' => $methodData,
                                                                'comboCountry' => $comboCountry
                                                                ])
            @endcomponent
            <input name="_gl" type="hidden" >
        </form>
    </div>
</div>
<script type="text/javascript">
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

            var formValid = checkBillingInformation();
            
            let valid = true;

            let cardNumber = $('input[name="{{$methodData->gateway_key}}_card_number"]');
            let cardCVV = $('input[name="{{$methodData->gateway_key}}_card_cvv"]');
            let cardMonth = $('select[name="{{$methodData->gateway_key}}_card_expiry_month"]');
            let cardYear = $('select[name="{{$methodData->gateway_key}}_card_expiry_year"]');

            if(!(checkCreditCard(prettyCardNumber(cardNumber.val()), "Visa") 
            || checkCreditCard(prettyCardNumber(cardNumber.val()), "MasterCard")
            || checkCreditCard(prettyCardNumber(cardNumber.val()), "DinersClub")
            || checkCreditCard(prettyCardNumber(cardNumber.val()), "Discover"))) {
                valid = false;
                if (!cardNumber.val()) {
                    cardNumber.parent().find('.error_input').html('Card number is required');
                } else {
                    cardNumber.parent().find('.error_input').html('Card type not support');
                }
            } else {
                cardNumber.parent().find('.error_input').html('');
            }

            if(!checkAndMarkInputCardCVV(cardCVV)) {
                valid = false;
                if (!cardCVV.val()) {
                    cardCVV.parent().find('.error_input').html('This field is required');
                } else {
                    cardCVV.parent().find('.error_input').html('This field is invalid');
                }
            } else {
                cardCVV.parent().find('.error_input').html('');
            }
            
            
            let validMonthYear = true;

            if(!checkAndMarkInput(cardMonth)){
                valid = false;
                validMonthYear = false;
            }

            if(!checkAndMarkInput(cardYear)){
                valid = false;
                validMonthYear = false;
            }

            if(validMonthYear){
                if(!checkValidMonthAndYearCvv(cardMonth, cardYear)){
                    valid = false;
                }
            }

            if(!valid || !formValid) {
                var methodSelected = $('input[name="radioGroup"]:checked');
                var scrollPos = methodSelected.offset().top;

                $('html, body').animate({
                    scrollTop: scrollPos
                }, 1000);

                event.preventDefault();
            }else {
                $('button[name="continue"]').attr('disabled', true);
                let href = $('#anchorCrossDomain').attr('href');
                $('input[name=_gl]').val(href.split("_gl=")[1]);
                $('#form_{{$methodData->gateway_key}}').submit();
                $('#loading-bar').show();
                $('button[name="continue"]').attr('disabled', true);
            }
        });

        var cardNumber = $('input[name="{{$methodData->gateway_key}}_card_number"]');
        var cardCVV = $('input[name="{{$methodData->gateway_key}}_card_cvv"]');
        var cardMonth = $('select[name="{{$methodData->gateway_key}}_card_expiry_month"]');
        var cardYear = $('select[name="{{$methodData->gateway_key}}_card_expiry_year"]');
        var cardFirstName = $('input[name="{{$methodData->gateway_key}}_card_first_name"]');
        var cardLastName = $('input[name="{{$methodData->gateway_key}}_card_last_name"]');
        var address = $('input[name="{{$methodData->gateway_key}}_address"]');
        var city = $('input[name="{{$methodData->gateway_key}}_city"]');
        var state = $('input[name="{{$methodData->gateway_key}}_state"]');
        var zipcode = $('input[name="{{$methodData->gateway_key}}_zipcode"]');
        var country = $('select[name="{{$methodData->gateway_key}}_country"]');

        function updateCardIcons(accountNumberFormatted, errorElement) {
            var $visa = $('#{{$methodData->gateway_key}}_creditcard_visa');
            var $master = $('#{{$methodData->gateway_key}}_creditcard_master');
            var $discover = $('#{{$methodData->gateway_key}}_creditcard_discover');
            var $diners = $('#{{$methodData->gateway_key}}_creditcard_diners');
            var $icons = $visa.add($master).add($discover).add($diners);

            $icons.addClass('hidden').addClass('opacity-50');
            if (!accountNumberFormatted) {
                $icons.removeClass('hidden');
                return;
            }
            if (checkCreditCard(accountNumberFormatted, "Visa")) {
                $visa.removeClass('hidden').removeClass('opacity-50');
                errorElement.html('');
            } else if (checkCreditCard(accountNumberFormatted, "MasterCard")) {
                $master.removeClass('hidden').removeClass('opacity-50');
                errorElement.html('');
            } else if (checkCreditCard(accountNumberFormatted, "Discover")) {
                $discover.removeClass('hidden').removeClass('opacity-50');
                errorElement.html('');
            } else if (checkCreditCard(accountNumberFormatted, "DinersClub")) {
                $diners.removeClass('hidden').removeClass('opacity-50');
                errorElement.html('');
            } else {
                errorElement.html('Card type not support.');
            }
        }

        cardNumber.on('input', function () {
            var accountNumberFormatted = prettyCardNumber($(this).val());
            updateCardIcons(accountNumberFormatted, $(this).parent().find('.error_input'));
        });
        cardNumber.blur(function () {
            checkAndMarkInput($(this));
            var accountNumberFormatted = prettyCardNumber($(this).val());
            updateCardIcons(accountNumberFormatted, $(this).parent().find('.error_input'));
        });
        updateCardIcons(prettyCardNumber(cardNumber.val()), cardNumber.parent().find('.error_input'));
        cardCVV.blur(function () {
            checkAndMarkInput($(this));
        });
        cardMonth.blur(function () {
            checkAndMarkInput($(this));
        });
        cardYear.blur(function () {
            checkAndMarkInput($(this));
        });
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
