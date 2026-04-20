@extends('payment.layout')

@section('fav_icon',$configData['fav_icon'])
@section('site_title',$configData['tag']['tag_title'])
@section('site_meta_keywords',$configData['tag']['tag_meta_keywords'])
@section('site_meta_description',$configData['tag']['tag_meta_descriptions'])

@section('content')
    <main class=" lg:mt-0">
        @if (session()->has('processing_popup_shown'))
            @include('payment.components.popup_processing')
        @endif
        <nav class="hidden lg:flex lg:max-w-[980px] lg:mx-auto pb-3 border-b border-dotted border-[#2399B7]"
             aria-label="Breadcrumb">
            @include('payment.partials.applyvisa.breadcrumb')
        </nav>
        <div class="">
                @if($configData['version_menu_mobile']['version'] == 2)
                    <div class="lg:max-w-[980px] lg:mx-auto lg:flex py-0 lg:py-5" style="{{ $isMobile ? 'flex-direction:row' : 'flex-direction:column' }}">
                        <div class="flex justify-between {{ $isMobile ? '' : 'items-center'}}" style="{{ $isMobile ? 'flex-direction:column' : ''}}">
                        @include('payment.partials.local_time')
                        <p class="{{ $isMobile ? 'px-[15px]' : ''}}" style="{{ $isMobile ? 'font-size:11px;' : 'font-size:14px;'}}color:#777;margin-bottom:15px">Local time in {{$configData['site_name']}}: {{$configData['local_time']['time_str_mobile']}} ({{$configData['local_time']['zone_value']}})</p>
                        
                        </div>
                       @include('payment.partials.applyvisa.step_v2')
                    </div>
                @else
                    <div class="lg:max-w-[980px] lg:mx-auto lg:flex lg:flex-col-reverse py-0 lg:py-5">
                        @include('payment.partials.applyvisa.step')
                        @include('payment.partials.local_time')
                    </div>
                @endif
            <div class="lg:max-w-[980px] lg:mx-auto lg:px-0 px-[15px]">
                @php $html_contact = '';
                    if(isset($configData['support_content']['contact']['step_2_3'])) {
                        foreach ($configData['support_content']['contact']['step_2_3'] as $item_site_contact_information) {
                            $html_contact .= ' or '.$item_site_contact_information['contact_name'].' <a href="'.$item_site_contact_information['contact_href'].'" title="'.$item_site_contact_information['contact_value'].'" class="text-[#0082DC]">'.$item_site_contact_information['contact_value'].'</a>';
                        }
                    }
                @endphp
                @foreach($gatewayMethod as $index => $method)
                    <div name="method_description" id="method_description_{{$method->gateway_key}}" class="@if($index !== 0) hidden @endif mb-[30px] p-[10px] text-xs text-[#333] leading-[18px] border-solid border border-[#00783E] rounded-md bg-[rgba(0,120,62,0.05)] lg:p[15px]">
                        {!! $method->gateway_key == \App\Utils\GatewayKey::BANK_TRANSFER && $configData['contentBankTransfer'] ? $configData['contentBankTransfer'] : str_replace('|||LIST_CONTACT|||', $html_contact, $method->gateway_content) !!}
                    </div>
                @endforeach
            </div>
            @include('payment.script.validate_script')
            <div class="lg:flex gap-[25px] max-w-[980px] mx-auto">
                <div class="px-[15px] lg:px-0 lg:w-[680px]">
                    <div class="mb-10">
                        @foreach($gatewayMethod as $method)
                            @php
                                $componentName = 'payment.components.' . $method->gateway_key;
                            @endphp
                            @if(view()->exists($componentName))
                                @component($componentName, [
                                            'methodData' => $method,
                                            'gvcToken' => $gvcToken,
                                            'comboCountry' => $comboCountry,
                                            'stripePublishableKey' => $stripePublishableKey,
                                            'paypalPublishableClientId' => $paypalPublishableClientId,
                                            'orderTotal' => $orderTotal,
                                            'user_email' => $user_email,
                                            'siteId' => $siteId,
                                            'addMethodNameDetailAirwallex' => $addMethodNameDetailAirwallex,
                                            'addMethodNameDetailPayPalDirect' => $addMethodNameDetailPayPalDirect,
                                            'addMethodNameDetailTazapayCard' => $addMethodNameDetailTazapayCard,
                                            'addMethodNameDetailPayPalSmartButtonsCard' => $addMethodNameDetailPayPalSmartButtonsCard,
                                            'addMethodNameDetailWorldPayCard' => $addMethodNameDetailWorldPayCard
                                            ])
                                @endcomponent
                            @endif
                        @endforeach
                    </div>
                    <div class="fixed w-full left-0 bottom-0 p-[0_30px_10px] lg:relative bg-white" style="z-index:9998">
                        <a href="{{$urlLocalSite['urlHome']}}" onclick="return false" id="anchorCrossDomain">
                            <button style="background-color: {{$configData['color_code']['button_color']}};
                            @if(isset($configData['color_code']['button_text_color'])) color: {{$configData['color_code']['button_text_color']}}; @endif
                                    font-size:16px" class="w-full flex justify-center items-center rounded-md shadow-[0_1px_0_0_rgba(255,255,255,0.25)_inset] text-sm font-bold text-white h-10 lg:w-[200px] lg:mx-auto leading-[17px]"
                                    type="button"
                                    name="continue"
                                    id="btn-continue"
                            >CONTINUE</button>
                        </a>
                    </div>
                    @include('payment.partials.applyvisa.footer')
                </div>
                @include('payment.partials.applyvisa.order_summary')
            </div>
        </div>
    </main>
    @php
        $hasButtons   = false;
        $hasGooglePay = false;
        $hasApplePay  = false;
        if (isset($gatewayMethod)) {
            foreach ($gatewayMethod as $_m) {
                $key = $_m->gateway_key ?? null;
                if (in_array($key, [
                    \App\Utils\GatewayKey::PAYPAL_SMART_BUTTON,
                    \App\Utils\GatewayKey::PAYPAL_CHECKOUT_SMART_BUTTON,
                    \App\Utils\GatewayKey::PAYPAL_CHECKOUT,
                ], true)) { $hasButtons = true; }
                if ($key === \App\Utils\GatewayKey::PAYPAL_GOOGLE_PAY) { $hasGooglePay = true; }
                if ($key === \App\Utils\GatewayKey::PAYPAL_APPLE_PAY)  { $hasApplePay = true; }
            }
        }
        $components = [];
        if ($hasButtons)   $components[] = 'buttons';
        if ($hasGooglePay) { $components[] = 'googlepay';}
        if ($hasApplePay)  { $components[] = 'applepay';}
        $componentsParam = implode(',', $components);
    @endphp
    @if(!empty($components))
        <script src="https://www.paypal.com/sdk/js?client-id=<?=$paypalPublishableClientId?>&components={{$componentsParam}}"></script>
    @endif

    @include('payment.script.general_script')
    @include('payment.script.validate_script')
    @include('payment.script.card_script')

@endsection
