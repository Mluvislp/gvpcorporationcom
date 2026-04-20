@extends('payment.layout')

@section('fav_icon',$configData['fav_icon'])
@section('site_title',$configData['tag']['tag_title'])
@section('site_meta_keywords',$configData['tag']['tag_meta_keywords'])
@section('site_meta_description',$configData['tag']['tag_meta_descriptions'])
<style>
    @media (min-width: 992px){
        .grid-custom {
            display: grid;
            grid-template-areas:
                "aa bb"
                "cc bb";
        }}
</style>
@section('content')
    <main class=" mt-3 mb-[30px] lg:mt-0">
        <div class="">
            <nav class=" lg:flex lg:max-w-[980px] lg:mx-auto pb-3 border-b border-dotted border-[#2399B7] mx-[15px]" aria-label="Breadcrumb">
                @include('payment.partials.makepayment.breadcrumb')
            </nav>
            <div class="lg:max-w-[980px] lg:mx-auto lg:flex lg:flex-col-reverse py-0 lg:py-5">
                @include('payment.partials.local_time')
            </div>
            <div class="lg:max-w-[980px] lg:mx-auto lg:px-0 px-[15px]">
                @foreach($gatewayMethod as $index => $method)
                    <div name="method_description" id="method_description_{{$method->gateway_key}}" class="@if($index !== 0) hidden @endif mb-[30px] p-[10px] text-xs text-[#333] leading-[18px] border-solid border border-[#00783E] rounded-md bg-[rgba(0,120,62,0.05)] lg:p[15px]">
                        {!! $method->gateway_content !!}
                    </div>
                @endforeach
            </div>
            @include('payment.script.validate_script')
            <div class="gap-[18px] max-w-[980px] mx-auto grid-custom">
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
                            <div id="general-message" class="hidden bg-[#f2dede] border-[#ebccd1] rounded border p-[10px] text-center text-sm lg:text-base mb-[10px]">
                                <span class="text-red-600">

                                </span>
                            </div>
                    </div>

                    <div class="w-full p-[0_30px_10px] relative">
                        <a href="{{$urlLocalSite['urlHome']}}" onclick="return false" id="anchorCrossDomain">
                            <button style="background-color: {{$configData['color_code']['button_color']}};
                            @if(isset($configData['color_code']['button_text_color'])) color: {{$configData['color_code']['button_text_color']}}; @endif"
                                    class="w-full flex justify-center items-center rounded-md shadow-[0_1px_0_0_rgba(255,255,255,0.25)_inset] text-sm font-bold text-white h-10 lg:w-[200px] lg:mx-auto leading-[17px]"
                                    name="continue" id="btn-continue">
                                CONTINUE
                            </button>
                        </a>
                        <div id="google-pay-container" class="hidden"></div>
                    </div>
                    <div class="flex flex-wrap gap-2 mb-7 mt-10">
                        <img class="lg:w-[150px]" src="https://d3e5x5g6n8is1m.cloudfront.net/gvcglcom/visa-psv.svg" alt="Visa" title="Visa" loading="lazy" />
                        <img class="lg:w-[125px]" src="https://d3e5x5g6n8is1m.cloudfront.net/gvcglcom/master-card-psv.svg" alt="Master card" title="Master card" loading="lazy" />
                        <img class="lg:w-[150px]" src="https://d3e5x5g6n8is1m.cloudfront.net/gvcglcom/safe-key-psv.svg" alt="Safe key" title="Safe key" loading="lazy" />
                        <img class="lg:w-[128px]" src="https://d3e5x5g6n8is1m.cloudfront.net/gvcglcom/pci-psv.svg" alt="PCI" title="PCI" loading="lazy" />
                        <img class="lg:w-[92px]" src="https://d3e5x5g6n8is1m.cloudfront.net/gvcglcom/trusted-commerce-psv.svg" alt="Trusted commerce" title="Trusted commerce" loading="lazy" />
                    </div>
                </div>
                <div class="px-[15px] lg:w-[296px] lg:px-0">
                    @include('payment.partials.makepayment.payment_summary')
                    @include('payment.partials.makepayment.support')
                </div>
                @include('payment.partials.makepayment.footer')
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
