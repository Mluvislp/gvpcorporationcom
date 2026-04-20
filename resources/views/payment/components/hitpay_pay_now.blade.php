
<style>
    .cc-alert {
      background: #eaf7f1;          
      border: 1px solid #cfe9dc;   
      border-radius: 10px;
      padding: 12px 14px;
      margin-bottom: 12px;
      font-family: system-ui, -apple-system, Segoe UI, Roboto, Arial, sans-serif;
    }
  
    .cc-row {
      display: flex;
      align-items: flex-start;
      gap: 10px;
    }
  
    .cc-icon {
      width: 20px;
      height: 20px;
      margin-top: 2px;
      flex: 0 0 auto;
      color: #22c55e;     
    }
  
    .cc-title {
      font-size: 13px;
      font-weight: 600;
      color: #1f6f4a;              
      margin: 0;
    }
  
    .cc-body {
      margin-top: 8px;
      font-size: 13px;
      color: #334155;              
    }
  
    .cc-mainline {
      display: flex;
      align-items: center;
      gap: 10px;
      font-weight: 600;
    }
  
    .cc-arrow {
      color: #94a3b8;              
      font-weight: 500;
    }
  
    .cc-amount {
      color: #0f172a;              
      font-weight: 600;
    }
  
    .cc-meta {
      margin-top: 10px;
      font-size: 12px;
      line-height: 1.35;
      color: #64748b;             
    }
  
    .cc-updated {
      color: #94a3b8;       
    }

    .cc-updated-space{
    display: block;      
    margin-top: 8px;
    }
  </style>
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
                $icon_pay_now = !empty($icon) ? $icon->icon_pay_now : '';
            @endphp
            <div class="flex gap-[6px]" style="flex-wrap: wrap;">
                <img class="lg:w-[50px] lg:h-[30px]" src="{{$icon_pay_now}}" loading="lazy"
                     alt="Pay Now" title="Pay Now" />
            </div>
        </label>
    </div>
    <div class="collapse-content hidden mt-[10px]" id="content_{{$methodData->gateway_key}}">

        <div id="{{$methodData->gateway_key}}_payment_error_message" class="hidden bg-[#f2dede] border-[#ebccd1] rounded border p-[10px] text-center text-sm lg:text-base mb-[10px]">
            <span class="text-red-600"></span>
        </div>

        <form id ="form_{{$methodData->gateway_key}}" method="post" action="#">
            <div class="border rounded-md border-[#ddd] p-[15px] lg:p-5">
                <h3 class="text-[#000] font-bold text-base leading-5 mb-[15px]">
                    Currency Conversion
                </h3>
                <div id="currency-conversion-container" class="mb-[10px]">
                    <!-- Success Display -->
                    <div id="conversion-success" class="hidden">

                        <div class="cc-alert">
                        <div class="cc-row">
                            <svg class="cc-icon" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                            </svg>

                            <div style="flex:1">
                            <p class="cc-title">Conversion Successful</p>

                            <div class="cc-body">
                                <div class="cc-mainline">
                                <span>
                                    <span id="original-amount">100.00</span>
                                    <span id="original-currency">USD</span>
                                </span>

                                <span class="cc-arrow">→</span>

                                <span class="cc-amount">
                                    <span id="converted-amount-value">200.00</span>
                                    <span id="target-currency">VND</span>
                                </span>
                                </div>

                                <div class="cc-meta">
                                Exchange Rate:
                                <span id="exchange-rate">1 USD = 2.000000 VND</span>
                                <br />
                                <span id="conversion-time" class="cc-updated  cc-updated-space">Updated: 2025-12-10 08:09:11</span>
                                </div>
                            </div>
                            </div>
                        </div>
                        </div>
                          
                    </div>
    
                    <!-- Error Display -->
                    <div id="conversion-error" class="hidden">
                        <div class="bg-red-50 border border-red-200 rounded-md p-3">
                            <div class="flex items-start">
                                <svg class="w-5 h-5 text-red-600 mt-0.5 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/>
                                </svg>
                                <div class="flex-1">
                                    <p class="text-sm font-medium text-red-800">Currency conversion failed for using PayNow. Please select another payment method.</p>
                                    <p class="text-sm text-red-700 mt-1" id="error-message"></p>
                                    <p class="text-xs text-red-600 mt-1" id="error-details"></p>
                                </div>
                            </div>
                        </div>
                    </div>
    
                    <!-- Loading Display -->
                    <div id="conversion-loading" class="hidden">
                        <div class="bg-blue-50 border border-blue-200 rounded-md p-3">
                            <div class="flex items-center">
                                <svg class="animate-spin h-5 w-5 text-blue-600 mr-2" fill="none" viewBox="0 0 24 24">
                                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                </svg>
                                <span class="text-sm text-blue-700">Converting currency...</span>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- BILLING INFORMATION -->
                <h3 class="text-[#000] font-bold text-base leading-5 mb-[15px]">
                    Billing information
                </h3>
                <div class="mb-[15px]">
                    <label for="{{$methodData->gateway_key}}_card_first_name" class="text-[#333] text-xs font-bold">First Name
                        <span class="text-[#C72615]">*</span></label>
                    <input type="text"
                           maxlength = "75"
                           name="{{$methodData->gateway_key}}_card_first_name"
                           value="{{old("{$methodData->gateway_key}_card_first_name")}}"
                           class="h-10 mt-[6px] border border-[#E0DFDD] text-[#767676] rounded-md focus:ring-blue-500 focus:border-blue-500 block w-full py-[7px] px-[10px] text-[13px] leading-5"
                           required placeholder="First Name" />
                    <span class="text-red-600 text-xs error_input">
                        @error ("{$methodData->gateway_key}_card_first_name")
                        {{ $message }}
                        @enderror
                    </span>
                </div>
                <div class="mb-[15px]">
                    <label for="{{$methodData->gateway_key}}_card_last_name" class="text-[#333] text-xs font-bold">Last Name
                        <span class="text-[#C72615]">*</span></label>
                    <input type="text"
                           maxlength = "75"
                           name="{{$methodData->gateway_key}}_card_last_name"
                           value="{{old("{$methodData->gateway_key}_card_last_name")}}"
                           class="h-10 mt-[6px] border border-[#E0DFDD] text-[#767676] rounded-md focus:ring-blue-500 focus:border-blue-500 block w-full py-[7px] px-[10px] text-[13px] leading-5"
                           required placeholder="Last Name" />
                    <span class="text-red-600 text-xs error_input">
                        @error ("{$methodData->gateway_key}_card_last_name")
                        {{ $message }}
                        @enderror
                    </span>
                </div>
                <div class="mb-[15px]">
                    <label for="{{$methodData->gateway_key}}_country" class="text-[#333] text-xs font-bold">Country <span
                            class="text-[#C72615]">*</span></label>
                    <select
                        class="h-10 mt-[6px] border border-[#E0DFDD] text-[#767676] rounded-md focus:ring-blue-500 focus:border-blue-500 block w-full py-[7px] px-[10px] text-[13px] leading-5  bg-no-repeat bg-[calc(100%-10px)_center]"
                        name="{{$methodData->gateway_key}}_country">
                        <option value="">Please select</option>
                        {!! $comboCountry !!}
                    </select>
                    <span class="text-red-600 text-xs error_input">
                        @error ("{$methodData->gateway_key}_country")
                        {{ $message }}
                        @enderror
                    </span>
                </div>
                <div class="lg:flex lg:justify-between">
                    <div class="mb-[15px] lg:w-[310px]">
                        <label for="{{$methodData->gateway_key}}_address" class="text-[#333] text-xs font-bold">Address
                            <span class="text-[#C72615]">*</span></label>
                        <input type="text"
                               autocomplete="one-time-code"
                               name="{{$methodData->gateway_key}}_address"
                               value="{{old("{$methodData->gateway_key}_address")}}"
                               class="h-10 mt-[6px] border border-[#E0DFDD] text-[#767676] rounded-md focus:ring-blue-500 focus:border-blue-500 block w-full py-[7px] px-[10px] text-[13px] leading-5"
                               required placeholder="Address" />
                        <span class="text-red-600 text-xs error_input">
                            @error ("{$methodData->gateway_key}_address")
                            {{ $message }}
                            @enderror
                        </span>
                    </div>
            
                    <div class="mb-[15px] lg:w-[310px]">
                        <label class="text-[#333] text-xs font-bold">City/County
                            <span class="text-[#C72615]">*</span></label>
                        <input type="text"
                               autocomplete="one-time-code"
                               name="{{$methodData->gateway_key}}_city"
                               value="{{old("{$methodData->gateway_key}_city")}}"
                               class="h-10 mt-[6px] border border-[#E0DFDD] text-[#767676] rounded-md focus:ring-blue-500 focus:border-blue-500 block w-full py-[7px] px-[10px] text-[13px] leading-5"
                               required placeholder="City/County" />
                        <span class="text-red-600 text-xs error_input">
                            @error ("{$methodData->gateway_key}_city")
                            {{ $message }}
                            @enderror
                        </span>
                    </div>
                </div>
                <div class="lg:flex lg:justify-between">
                    <div class="mb-[15px] lg:mb-0 lg:w-[310px]">
                        <label for="card-number" class="text-[#333] text-xs font-bold title_state">State/Province/Region
                            <span class="text-[#C72615]">*</span></label>
                        <input type="text"
                               autocomplete="one-time-code"
                               id="{{$methodData->gateway_key}}_state_input"
                               name="{{$methodData->gateway_key}}_state"
                               value="{{old("{$methodData->gateway_key}_state")}}"
                               class="h-10 mt-[6px] border border-[#E0DFDD] text-[#767676] rounded-md focus:ring-blue-500 focus:border-blue-500 block w-full py-[7px] px-[10px] text-[13px] leading-5"
                               required placeholder="State/Province/Region" />
                        <select
                            disabled
                            style="display: none"
                            id="{{$methodData->gateway_key}}_state_slb"
                            class="h-10 mt-[6px] border border-[#E0DFDD] text-[#767676] rounded-md focus:ring-blue-500 focus:border-blue-500 block w-full py-[7px] px-[10px] text-[13px] leading-5  bg-no-repeat bg-[calc(100%-10px)_center]"
                            name="{{$methodData->gateway_key}}_state">
                        </select>
                        <span class="text-red-600 text-xs error_input">
                            @error ("{$methodData->gateway_key}_state")
                            {{ $message }}
                            @enderror
                        </span>
                    </div>
                    <div class="lg:w-[310px]">
                        <label for="{{$methodData->gateway_key}}_zipcode" class="text-[#333] text-xs font-bold">ZIP/Postal code
                            <span class="text-[#C72615]">*</span></label>
                        <input type="text"
                               autocomplete="one-time-code"
                               oninput="javascript: if (this.value.length > this.maxLength) this.value = this.value.slice(0, this.maxLength);"
                               maxlength = "15"
                               name="{{$methodData->gateway_key}}_zipcode"
                               value="{{old("{$methodData->gateway_key}_zipcode")}}"
                               class="h-10 mt-[6px] border border-[#E0DFDD] text-[#767676] rounded-md focus:ring-blue-500 focus:border-blue-500 block w-full py-[7px] px-[10px] text-[13px] leading-5"
                               required placeholder="ZIP/Postal code" />
                        <span class="text-red-600 text-xs error_input">
                            @error ("{$methodData->gateway_key}_zipcode")
                            {{ $message }}
                            @enderror
                        </span>
                    </div>
                </div>
            </div>
            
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

        $('input[name="radioGroup"]').change(function() {
            if ($('#radioButton_{{$methodData->gateway_key}}').is(':checked')) {
                $('#conversion-success').hide();
                $('#conversion-error').hide();
                $('#conversion-loading').show();

                $.ajax({
                    url: '{{route("currency.convert")}}',
                    method: 'POST',
                    data: {
                        gvctoken: "{{$gvcToken}}",
                        target_currency: "SGD",
                        _token: csrfToken
                    },
                    success: function(response) {
                        console.log('Currency conversion response:', response);
                        
                        $('#conversion-loading').hide();
                        
                        if(response.success && response.data) {
                            $('#original-amount').text(response.data.original_amount.toFixed(2));
                            $('#original-currency').text(response.data.original_currency);
                            $('#converted-amount-value').text(response.data.converted_amount_formatted);
                            $('#target-currency').text(response.data.target_currency);
                            $('#exchange-rate').text('1 ' + response.data.original_currency + ' = ' + response.data.exchange_rate.toFixed(6) + ' ' + response.data.target_currency);
                            $('#conversion-time').text('Updated: ' + response.data.converted_at);
                            
                            $('#conversion-success').removeClass('hidden').show();
                        } else {
                            $('#error-message').text(response.message || 'Unable to convert currency');
                            $('#error-details').text(response.error || '');
                            $('#conversion-error').removeClass('hidden').show();
                        }
                    },
                    error: function(xhr) {
                        console.error('Currency conversion error:', xhr);
                        
                        $('#conversion-loading').hide();
                        
                        var errorMessage = 'Unable to convert currency';
                        var errorDetails = '';
                        
                        try {
                            var errorResponse = xhr.responseJSON;
                            if (errorResponse) {
                                errorMessage = errorResponse.message || errorMessage;
                                errorDetails = errorResponse.error || '';
                                
                                if (errorResponse.error_code) {
                                    errorDetails += ' (Error Code: ' + errorResponse.error_code + ')';
                                }
                            }
                        } catch(e) {
                            errorDetails = 'Status: ' + xhr.status + ' - ' + xhr.statusText;
                        }
                        
                        $('#error-message').text(errorMessage);
                        $('#error-details').text(errorDetails);
                        $('#conversion-error').removeClass('hidden').show();
                    }
                });
            } else {
                $('#conversion-success').hide();
                $('#conversion-error').hide();
                $('#conversion-loading').hide();
            }
        });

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
                url: '{{route("payment.create.hitpay-pay-now")}}',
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
            window.location.href = '{{route('payment.capture.hitpay-pay-now')}}?gvctoken={{$gvcToken}}';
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
