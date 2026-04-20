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
              @if($addMethodNameDetailTazapayCard)
                  {{$methodData->gateway_title . ' (Tazapay)'}}
              @else
                  {{$methodData->gateway_title}}
              @endif  
            </div>
            @php
                $icon = json_decode($methodData->gateway_icon);
                $icon_visa_card = !empty($icon) ? $icon->visa_card : '';
                $icon_master_card = !empty($icon) ? $icon->master_card : '';
                $icon_elo = !empty($icon) ? $icon->elo : '';
                $icon_mada = !empty($icon) ? $icon->mada : '';
            @endphp
            <div class="flex gap-[6px]">
                <img class="lg:w-[50px] lg:h-[30px]" src="{{$icon_visa_card}}" loading="lazy"
                    alt="Visa card" title="Visa card" />
                <img class="lg:w-[50px] lg:h-[30px]" src="{{$icon_master_card}}" loading="lazy"
                    alt="Master card" title="Master card" />
                <img class="lg:w-[50px] lg:h-[30px]" src="{{$icon_elo}}" loading="lazy"
                    alt="Elo" title="Elo" />
                <img class="lg:w-[50px] lg:h-[30px]" src="{{$icon_mada}}" loading="lazy"
                    alt="Mada" title="Mada" />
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
            <div id="card-embed"></div>
          </div>
          @component('payment.components.billing_information', [
              'methodData' => $methodData,
              'comboCountry' => $comboCountry
                          ])
          @endcomponent
        </form>
    </div>
</div>
@php $isLive = config('gateway.tazapay.env') === 'live'; @endphp
<script src="{{$isLive ? 'https://js.tazapay.com/v3.js' : 'https://js-sandbox.tazapay.com/v3.js'}}"></script>
<script>
$(function () {
  let initialized = false;

  const containerSelector = '#card-embed';
  var csrfToken = $('meta[name="csrf-token"]').attr('content');

  $('input[name="radioGroup"]').on('change', function () {
    if (!$('#radioButton_{{$methodData->gateway_key}}').is(':checked')) return;
    /* if (initialized) return; */
    initialized = true;
    var csrfToken = $('meta[name="csrf-token"]').attr('content');
    $('#loading-bar').show();
    $.post('{{ route('payment.create-payin.tazapay') }}', {
      _token: $('meta[name="csrf-token"]').attr('content'),
      gvctoken: '{{$gvcToken}}',
      _gl: ($('#anchorCrossDomain').attr('href') || '').split('_gl=')[1] || ''
    })
    .done(function (resp) {
      $('#loading-bar').hide();
      if (!resp?.success || !resp?.data) {
        console.error('Invalid token response:', resp);
        return;
      }

      if (!window.tazapay) {
        console.error('Tazapay SDK not loaded');
        return;
      }
      const el = document.querySelector(containerSelector);
      if (!el) {
        console.error('Missing container', containerSelector);
        return;
      }

      const clientToken = resp.data.payin_token;
      const user_infor = resp.data.user_infor;
      const publishableKey = "{{ config('gateway.tazapay.publishable_key') }}";

      const initInstance = () => {
        try {
          const maybePromise = window.tazapay(publishableKey);
          if (maybePromise && typeof maybePromise.then === 'function') {
            return maybePromise;
          }
          return Promise.resolve(maybePromise);
        } catch (e) {
          return Promise.reject(e);
        }
      };

      const onSDKReady = () => initInstance().then(function (tazapay) {
        retrieveUrl = "{{ route('payment.tazapay-card.retrieve') }}?gvctoken={{$gvcToken}}";
        const embeds = tazapay.embeds();

        const card = embeds.create('card', {
          style: {
            label: {
              fontWeight: '700',
              color: '#333333',
              fontSize: '14px'
            },
            input: {
              fontSize: '14px'
            }
          },
          showLabels: true,
          hideErrors: false,
          layout: 'three-rows',
          cvvMask: true,
          customPayButton: true
        });
        card.mount('card-embed');
        const $payBtn = $('#btn-continue');

        card.on('change', function (event) {
          $payBtn.prop('disabled', !event?.complete);
        });

        $payBtn.off('click.tazapay').on('click.tazapay', function (e) {
          if (!$('#radioButton_{{$methodData->gateway_key}}').is(':checked')) return;
          e.preventDefault();
          $('button[name="continue"]').attr('disabled', true);
          $('button[name="continue"]').css('background-color', '#e9d8d2');

          var checkForm1 = checkBillingInformation();
          
          if(!checkForm1) {
              $('button[name="continue"]').attr('disabled', false);
              $('button[name="continue"]').css('background-color', '#FF632A');

              var methodSelected = $('input[name="radioGroup"]:checked');
              var scrollPos = methodSelected.offset().top;

              $('html, body').animate({
                  scrollTop: scrollPos
              }, 1000);

              event.preventDefault();
          } else {      
            $('button[name="continue"]').attr('disabled', true);
            $('button[name="continue"]').css('background-color', '#e9d8d2'); 
            
            var cardFirstName = $('input[name="{{$methodData->gateway_key}}_card_first_name"]');
            var cardLastName = $('input[name="{{$methodData->gateway_key}}_card_last_name"]');
            var address = $('input[name="{{$methodData->gateway_key}}_address"]');
            var city = $('input[name="{{$methodData->gateway_key}}_city"]');
            var state = $('input[name="{{$methodData->gateway_key}}_state"]');
            var zipcode = $('input[name="{{$methodData->gateway_key}}_zipcode"]');
            var country = $('select[name="{{$methodData->gateway_key}}_country"]');

            var cut = (cardFirstName.val() || '').length;
            var retrieveUrlWithCut = retrieveUrl + '&cut=' + encodeURIComponent(cut);

            const details = {
              payment_method_details: {
                type: 'card',
                card: { card: card }
              },
              customer_details: {
                email: user_infor.email,
                name: user_infor.name,
                country: user_infor.country
              },
              billing_details: {
                name: cardFirstName.val() + " " + cardLastName.val()  ,
                address: {
                    line1: address.val(),
                    line2: "",
                    city: city.val(),
                    state: state.val(),
                    country: country.val(),
                    postal_code: zipcode.val(),
                }
              },
              success_url: retrieveUrlWithCut,
              cancel_url: retrieveUrlWithCut,
            };

            $('button[name="continue"]').attr('disabled', true);
            $('button[name="continue"]').css('background-color', '#e9d8d2');
            $('#anchorCrossDomain').attr('disabled', true);
            $('#anchorCrossDomain').css('pointer-events', 'none');
            
            $('#loading-bar').show();
            tazapay.confirmPayment(clientToken, details)
              .then(function (res) {
                window.location.href = retrieveUrlWithCut;
                }).catch(function (err) {
                  console.error('Tazapay payment failed', err);
                  window.location.href = retrieveUrlWithCut;
                });
          }        
        });
      }).catch(function (e) {
        $('#loading-bar').hide();
        console.error('Init Tazapay instance failed', e);
        $('#{{$methodData->gateway_key}}_payment_error_message').removeClass('hidden').find('span').text('Payment system initialization failed. Please try again.');
      });

      const ensureV3 = function () {
        return new Promise(function (resolve) {
          if (typeof window.tazapay === 'function') {
            resolve();
            return;
          }
          $('#loading-bar').show();
          var script = document.createElement('script');
          script.src = "{{$isLive ? 'https://js.tazapay.com/v3.js' : 'https://js-sandbox.tazapay.com/v3.js'}}";
          script.async = true;
          script.onload = function() {
            $('#loading-bar').hide();
          };
          document.head.appendChild(script);
          window.addEventListener('tazapaySDKReady', function handler() {
            window.removeEventListener('tazapaySDKReady', handler);
            resolve();
          });
        });
      };

      ensureV3().then(function () {
        if (typeof window.addEventListener === 'function') {
          if (!window.__tazapaySDKReadyHookAdded) {
            window.__tazapaySDKReadyHookAdded = true;
            window.addEventListener('tazapaySDKReady', function () {
              onSDKReady();
            });
          }
        }
        onSDKReady();
      });
    })
    .fail(function (xhr) {
      $('#loading-bar').hide();
      $('#{{$methodData->gateway_key}}_payment_error_message').removeClass('hidden').find('span').text('Unable to create payment session. Please try again.');
    });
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
        console.log(country);
        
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

  @if(session()->has("{$methodData->gateway_key}_gateway_key") 
      && session()->get("{$methodData->gateway_key}_gateway_key") == $methodData->gateway_key)
    $('#radioButton_{{$methodData->gateway_key}}').prop('checked', true).trigger('change');
  @endif
});
</script>
