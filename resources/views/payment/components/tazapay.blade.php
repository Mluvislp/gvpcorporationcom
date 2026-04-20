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
                $icon_visa_card = !empty($icon) ? $icon->visa_card : '';
                $icon_master_card = !empty($icon) ? $icon->master_card : '';
            @endphp
            <div class="flex gap-[6px]">
                <img class="lg:w-[50px] lg:h-[30px]" src="{{$icon_visa_card}}" loading="lazy"
                    alt="Visa card" title="Visa card" />
                <img class="lg:w-[50px] lg:h-[30px]" src="{{$icon_master_card}}" loading="lazy"
                    alt="Master card" title="Master card" />
            </div>
        </label>
    </div>
    <div class="collapse-content hidden mt-[10px]" id="content_{{$methodData->gateway_key}}">
        <div id="{{$methodData->gateway_key}}_payment_error_message" class="hidden bg-[#f2dede] border-[#ebccd1] rounded border p-[10px] text-center text-sm lg:text-base mb-[10px]">
            <span class="text-red-600"></span>
        </div>
        <form id ="form_{{$methodData->gateway_key}}" method="post" action="{{route('payment.handle.paypal-direct')}}">
            <div class="border rounded-md border-[#ddd] p-[15px] lg:p-5 mb-[15px] lg:p-[20px]" id="tz-checkout">
            </div>
        </form>
    </div>
</div>
<script src="{{ config('gateway.tazapay.sdk_js') }}"></script>
<script>
$(function () {
  let initialized = false;

  const containerSelector = '#tz-checkout';
  retrieveUrl = "{{ route('payment.tazapay.retrieve') }}?gvctoken={{$gvcToken}}";

  function showCollapseContentIfChecked() {
    if ($('#radioButton_{{$methodData->gateway_key}}').is(':checked')) {
      if (initialized === false) {
        $('#radioButton_{{$methodData->gateway_key}}').prop('checked', false);
        return;
      }
      $('#content_{{$methodData->gateway_key}}').removeClass('hidden').show();
    }
  }

  setTimeout(function() {
    showCollapseContentIfChecked();
  }, 100);

  $(window).on('load', function() {
    setTimeout(function() {
      showCollapseContentIfChecked();
    }, 50);
  });

  $('input[name="radioGroup"]').on('change', function () {
    if (!$('#radioButton_{{$methodData->gateway_key}}').is(':checked')) return;
    if (initialized) return;

    $('#loading-bar').show();
    $.post('{{ route('payment.create-session.tazapay') }}', {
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

      if (!window.tazapay || !window.tazapay.checkout) {
        console.error('Tazapay SDK not loaded');
        return;
      }
      const el = document.querySelector(containerSelector);
      if (!el) {
        console.error('Missing container', containerSelector);
        return;
      }

      
      initialized = true;

      const options = {
        clientToken: resp.data,
        callbacks: {
          onPaymentSuccess: function () { 
            $('#loading-bar').show();
            window.location.href = retrieveUrl; 
          },
          onPaymentFail: function () { 
            $('#loading-bar').show();
            window.location.href = retrieveUrl; 
          },
          onPaymentMethodSelected: function () { 
          },
          onPaymentCancel: function () { 
          }
        },
        style: {},
        config: {
          redirectionTarget: 'self',
          popup: false
        }
      };
      window.tazapay.checkout(options);
    })
    .fail(function (xhr) {
      $('#loading-bar').hide();
      $('#{{$methodData->gateway_key}}_payment_error_message').removeClass('hidden').find('span').text('Unable to create payment session. Please try again.');
    });
  });

  @if(session()->has("{$methodData->gateway_key}_gateway_key") && session()->get("{$methodData->gateway_key}_gateway_key") == $methodData->gateway_key)
    //$('#radioButton_{{$methodData->gateway_key}}').prop('checked', true).trigger('change');
  @endif
});
</script>
