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
                $icon_bank_transfer = !empty($icon) ? $icon->bank_transfer : '';
            @endphp
            <div class="flex gap-[6px]">
                <img
                    class="lg:w-[50px] lg:h-[30px]"
                    src="{{$icon_bank_transfer}}"
                    loading="lazy"
                    alt="PayPal"
                    title="PayPal"
                /></div
            ></label>
    </div>
    <div class="collapse-content hidden mt-[10px]" id="content_{{$methodData->gateway_key}}">

        <div class="hidden bg-[#f2dede] border-[#ebccd1] rounded border p-[10px] text-center text-sm lg:text-base mb-[10px]">
            <span class="text-red-600">

            </span>
        </div>

        <form id ="form_{{$methodData->gateway_key}}" method="post" action="{{route('payment.bank-transfer')}}">
            @csrf
            <input name="gvctoken" type="hidden" value="{{$gvcToken}}">
            <input name="_gl" type="hidden" >
        </form>
    </div>

</div>
<script type="text/javascript">
    $(document).ready(function() {
        const borderDefaultColor = "#ddd";
        const borderSelectedColor = "#0174C3";

        $('button[name="continue"]').on('click', function(event) {
            var methodSelected = $('input[name="radioGroup"]:checked').val();

            if(methodSelected !== '{{$methodData->gateway_key}}'){
                return;
            }
            $('button[name="continue"]').attr('disabled', true);
            let href = $('#anchorCrossDomain').attr('href');
            $('input[name=_gl]').val(href.split("_gl=")[1]);
            $('#form_{{$methodData->gateway_key}}').submit();
            $('#loading-bar').show();
            $('button[name="continue"]').attr('disabled', true);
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
