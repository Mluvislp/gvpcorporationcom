<?php

use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/
    $service = \App\Models\GvpCorporation\GvpType::select('type_keyword')->where('type_parent_id', '=', config('generate.type_id.services'))->get()->toArray();
    $arrKey = [];
    foreach ($service as $item_service){
        $arrKey[] = $item_service['type_keyword'];
    }
    $serviceKeysRegex = implode('|',$arrKey);

    $info = \App\Models\GvpCorporation\GvpArticle::select('article_keyword')->where('article_type_id', '=', config('generate.type_id.information'))->get()->toArray();
    $arrKey = [];
    foreach ($info as $item_info){
        $arrKey[] = $item_info['article_keyword'];
    }
    $infoArticleKeysRegex = implode('|',$arrKey);

    Route::get('/.well-known/apple-developer-merchantid-domain-association', function (\Illuminate\Http\Request $request) {
        $userAgent = $request->header('User-Agent');
        Log::channel('log_api_debug')->info(json_encode([
            'userAgent' => $userAgent,
        ]));
        $clientIp = $request->ip();
        $forwardedFor = $request->header('X-Forwarded-For');
        $allHeaders = $request->headers->all();

        if (str_contains($userAgent, 'oslopartner Client 1.0')) {
            $file = storage_path('app/apple-certificates/airwallex/apple-developer-merchantid-domain-association');
        } else{
            $file = storage_path('app/apple-certificates/adyen/apple-developer-merchantid-domain-association');
        }

        Log::channel('log_api_debug')->info(json_encode([
            'call_well_know' => true,
            'file' => $file,
            'timestamp' => now()->toDateTimeString(),
            'ip' => $clientIp,
            'x_forwarded_for' => $forwardedFor,
            'user_agent' => $userAgent,
            'file_resolved' => $file,
            'request_uri' => $request->getRequestUri(),
            'headers' => $allHeaders,
        ]));

        if(empty($file)) {
            Log::channel('log_api_debug')->info(json_encode([
                'call_well_know' => true,
                'status' => 'error',
            ]));
            abort(404, 'Apple Pay file not found');
        }

        if (!file_exists($file)) {
            Log::channel('log_api_debug')->info(json_encode([
                'call_well_know' => true,
                'status' => 'file_not_found',
            ]));
            abort(404, 'Apple Pay file not found');
        }
        Log::channel('log_api_debug')->info(json_encode([
            'call_well_know' => true,
            'status' => 'success',
        ]));
        return response()->file($file, [
            'Content-Type' => 'application/json',
        ]);
    });


Route::get('/notfound', [ \App\Http\Controllers\Web\NotFoundController::class, 'index'])->name('notfound');
    Route::get('/live-chat', [ \App\Http\Controllers\Web\LivechatController::class, 'index'])->name('livechat');
    Route::post('/clear-config-cache', [ \App\Http\Controllers\Web\DeleteCacheController::class, 'index']);
    Route::get('/', [ \App\Http\Controllers\Web\IndexController::class, 'index'])->name('index');
    Route::get('/about-us', [ \App\Http\Controllers\Web\AboutusController::class, 'index'])->name('aboutus');
    Route::match(['GET', 'POST'],'/contact-us', [ \App\Http\Controllers\Web\ContactusController::class, 'index'])->name('contactus');
    Route::get('/book-appointment', [ \App\Http\Controllers\Web\ContactusController::class, 'bookappointment'])->name('contactus');
    Route::get('/services', [ \App\Http\Controllers\Web\ServiceController::class, 'index'])->name('service');
    Route::get('/{service_keyword}', [ \App\Http\Controllers\Web\ServiceController::class, 'detail'])->where('service_keyword', $serviceKeysRegex)->name('service');
    Route::get('/our-framework', [ \App\Http\Controllers\Web\OurFrameworkController::class, 'index'])->name('ourframework');
    Route::get('/our-framework/{our_framework_keyword}', [ \App\Http\Controllers\Web\OurFrameworkController::class, 'detail'])->name('ourframework');
    Route::match(['GET', 'POST'],'/unsubscribe', [ \App\Http\Controllers\Web\UnsubscribeController::class, 'index'])->name('unsubscribe');
    Route::get('/{info_article_keyword}', [ \App\Http\Controllers\Web\InfoController::class, 'index'])->where('info_article_keyword', $infoArticleKeysRegex)->name('info');
    Route::get('/faq', [ \App\Http\Controllers\Web\FaqController::class, 'index'])->name('faq');
    Route::get('/faq/search', [ \App\Http\Controllers\Web\FaqController::class, 'search'])->name('faq');
    Route::get('/faq/{faq_keyword}', [ \App\Http\Controllers\Web\FaqController::class, 'type'])->name('faq');
    Route::get('/faq/{faq_keyword}/{article_keyword}', [ \App\Http\Controllers\Web\FaqController::class, 'detail'])->name('faq');
    Route::post('/get-state', [ \App\Http\Controllers\Web\CountryController::class, 'getState'])->name('get_state_by_country_code');
    Route::get('secure-pay/{shorten_key}', [ \App\Http\Controllers\Web\ShortenlinkController::class, 'index']);

    Route::middleware('token.check')->group(function (){
        Route::get('payment', [ \App\Http\Controllers\Web\PaymentController::class, 'payment'])->name('payment');

        /**
         * PayPal direct
         */
        Route::post('payment/handle/paypal-direct', [ \App\Http\Controllers\Web\Gateway\PayPalDirectController::class, 'createPayment3DS'])->name('payment.handle.paypal-direct');
        Route::get('payment/handle/capture-paypal-direct', [ \App\Http\Controllers\Web\Gateway\PayPalDirectController::class, 'capturePayPalDirect'])->name('payment.handle.capture-paypal-direct');
        Route::get('payment/handle/cancel-paypal-direct', [ \App\Http\Controllers\Web\Gateway\PayPalDirectController::class, 'cancelPayPalDirect'])->name('payment.handle.cancel-paypal-direct');

        /**
         * American express
         */
        Route::post('payment/handle/amex', [ \App\Http\Controllers\Web\Gateway\AmericanExpressController::class, 'createPayment'])->name('payment.handle.amex');
        Route::match(['GET', 'POST'],'payment/amex/process3d', [ \App\Http\Controllers\Web\Gateway\AmericanExpressController::class, 'process3d'])->name('payment.amex.process3d');
        Route::get('payment/amex/validate3d', [ \App\Http\Controllers\Web\Gateway\AmericanExpressController::class, 'validate3d'])->name('payment.amex.validate3d');

        /**
         * Stripe
         */
        Route::post('payment/handle/stripe', [ \App\Http\Controllers\Web\Gateway\StripeController::class, 'createPayment3Ds'])->name('payment.handle.stripe');
        Route::get('payment/hook/stripe', [ \App\Http\Controllers\Web\Gateway\StripeController::class, 'capturePayment3Ds'])->name('payment.handle.hook');

        /**
         * Airwallex
         */
        Route::post('payment/handle/airwallex', [ \App\Http\Controllers\Web\Gateway\AirwallexController::class, 'createPayment3Ds'])->name('payment.handle.airwallex');
        Route::get('payment/hook/airwallex', [ \App\Http\Controllers\Web\Gateway\AirwallexController::class, 'capturePayment3Ds'])->name('payment.hook.airwallex');

        /**
         * WorldPay
         */
        Route::post('payment/create/worldpay', [ \App\Http\Controllers\Web\Gateway\WorldPayController::class, 'createPayment3Ds'])->name('payment.create.worldpay');
        Route::get('payment/capture/worldpay', [ \App\Http\Controllers\Web\Gateway\WorldPayController::class, 'capturePayment3Ds'])->name('payment.capture.worldpay');
        Route::get('payment/worldpay/ddc-form', [ \App\Http\Controllers\Web\Gateway\WorldPayController::class, 'ddcForm'])->name('payment.worldpay.ddc-form');
        Route::post('payment/supply-3ds-device-data/worldpay', [ \App\Http\Controllers\Web\Gateway\WorldPayController::class, 'supply3dsDeviceData'])->name('payment.supply-3ds-device-data.worldpay');
        Route::get('payment/worldpay/challenge-form', [ \App\Http\Controllers\Web\Gateway\WorldPayController::class, 'challengeForm'])->name('payment.worldpay.challenge-form');
        Route::post('payment/hook/worldpay-3ds', [ \App\Http\Controllers\Web\Gateway\WorldPayController::class, 'hook3ds'])
            ->name('payment.hook.worldpay-3ds')
            ->withoutMiddleware([\App\Http\Middleware\VerifyCsrfToken::class]);
        Route::get('payment/hook/worldpay-3ds/completed', [ \App\Http\Controllers\Web\Gateway\WorldPayController::class, 'complete3dsChallenge'])->name('payment.hook.worldpay-3ds.completed');


        /**
         * Adyen
         */
        Route::post('payment/handle/adyen', [ \App\Http\Controllers\Web\Gateway\AdyenController::class, 'createPayment3Ds'])->name('payment.handle.adyen');
        Route::get('payment/hook/adyen', [ \App\Http\Controllers\Web\Gateway\AdyenController::class, 'capturePayment3Ds'])->name('payment.hook.adyen');
        Route::get('payment/hook-success/adyen', [ \App\Http\Controllers\Web\Gateway\AdyenController::class, 'completePaymentNormal'])->name('payment.hook-success.adyen');


        /**
         * Checkout
         */
        Route::post('payment/checkout', [ \App\Http\Controllers\Web\Gateway\PayPalCheckoutController::class, 'checkout'])->name('payment.checkout');
        Route::get('payment/checkout/review', [ \App\Http\Controllers\Web\Gateway\PayPalCheckoutController::class, 'review'])->name('payment.checkout.review');
        Route::get('payment/checkout/cancel', [ \App\Http\Controllers\Web\Gateway\PayPalCheckoutController::class, 'cancel'])->name('payment.checkout.cancel');

        /**
         * Bank Transfer
         */
        Route::post('payment/bank-transfer', [ \App\Http\Controllers\Web\Gateway\BankTransferController::class, 'banktransfer'])->name('payment.bank-transfer');


        /**
         * AirWallex Google Pay
         */
        Route::post('payment/handle/google-pay', [ \App\Http\Controllers\Web\Gateway\AirwallexGooglePayController::class, 'createPaymentGooglePay'])->name('payment.handle.google-pay');
        Route::get('payment/hook/google-pay', [ \App\Http\Controllers\Web\Gateway\AirwallexGooglePayController::class, 'retrievePaymentGooglePay'])->name('payment.hook.google-pay');

        /**
         * AirWallex Apple Pay
         */
        Route::post('payment/handle/apple-pay', [ \App\Http\Controllers\Web\Gateway\AirwallexApplePayController::class, 'createPaymentApplePay'])->name('payment.handle.apple-pay');
        Route::get('payment/hook/apple-pay', [ \App\Http\Controllers\Web\Gateway\AirwallexApplePayController::class, 'retrievePaymentApplePay'])->name('payment.hook.apple-pay');

        /**
         * Adyen Google Pay
         */
        Route::post('payment/handle/ad/google-pay', [ \App\Http\Controllers\Web\Gateway\AdyenGooglePayController::class, 'createPayment3Ds'])->name('payment.handle.ad.google-pay');
        Route::get('payment/hook/ad/google-pay', [ \App\Http\Controllers\Web\Gateway\AdyenGooglePayController::class, 'capturePayment3Ds'])->name('payment.hook.ad.google-pay');
        Route::get('payment/hook-success/ad/google-pay', [ \App\Http\Controllers\Web\Gateway\AdyenGooglePayController::class, 'completePaymentNormal'])->name('payment.hook-success.ad.google-pay');

        /**
         * Adyen Apple Pay
         */
        Route::post('payment/handle/ad/apple-pay', [ \App\Http\Controllers\Web\Gateway\AdyenApplePayController::class, 'createPayment3Ds'])->name('payment.handle.ad.apple-pay');
        Route::get('payment/hook/ad/apple-pay', [ \App\Http\Controllers\Web\Gateway\AdyenApplePayController::class, 'capturePayment3Ds'])->name('payment.hook.ad.apple-pay');
        Route::get('payment/hook-success/ad/apple-pay', [ \App\Http\Controllers\Web\Gateway\AdyenApplePayController::class, 'completePaymentNormal'])->name('payment.hook-success.ad.apple-pay');
        Route::post('payment/merchant-id/ad/apple-pay', [ \App\Http\Controllers\Web\Gateway\AdyenApplePayController::class, 'getMerchantIdMethodApplePay'])->name('payment.merchant-id.ad.apple-pay');
    
        /**
         * Tazapay
         */
        Route::post('payment/create-session/tazapay', [ \App\Http\Controllers\Web\Gateway\TazapayController::class, 'createCheckoutSession'])->name('payment.create-session.tazapay');
        Route::get('payment/retrieve/tazapay', [ \App\Http\Controllers\Web\Gateway\TazapayController::class, 'tazapayRetrieve'])->name('payment.tazapay.retrieve');
    
        /**
         * Tazapay Card
         */
        Route::post('payment/create-payin/tazapay', [ \App\Http\Controllers\Web\Gateway\TazapayCardController::class, 'createPayinSession'])->name('payment.create-payin.tazapay');
        Route::get('payment/retrieve/tazapay-card', [ \App\Http\Controllers\Web\Gateway\TazapayCardController::class, 'tazapayCardRetrieve'])->name('payment.tazapay-card.retrieve');
        
        /**
        * PayPal Smart Button
         */
        Route::post('payment/create-order/paypal-smart-button', [ \App\Http\Controllers\Web\Gateway\PayPalSmartButtonController::class, 'createPayment'])->name('payment.create.paypal-smart-button');
        Route::get('payment/capture-order/paypal-smart-button', [ \App\Http\Controllers\Web\Gateway\PayPalSmartButtonController::class, 'capturePayment'])->name('payment.capture.paypal-smart-button');
        
        /**
        * Tazapay
         */
        Route::post('payment/create-session/tazapay', [ \App\Http\Controllers\Web\Gateway\TazapayController::class, 'createCheckoutSession'])->name('payment.create-session.tazapay');
        Route::get('payment/retrieve/tazapay', [ \App\Http\Controllers\Web\Gateway\TazapayController::class, 'tazapayRetrieve'])->name('payment.tazapay.retrieve');
    
        /**
         * Tazapay Card
         */
        Route::post('payment/create-payin/tazapay', [ \App\Http\Controllers\Web\Gateway\TazapayCardController::class, 'createPayinSession'])->name('payment.create-payin.tazapay');
        Route::get('payment/retrieve/tazapay-card', [ \App\Http\Controllers\Web\Gateway\TazapayCardController::class, 'tazapayCardRetrieve'])->name('payment.tazapay-card.retrieve');

        /**
         * PayPal Apple Pay
         */
        Route::post('payment/create-order/paypal-apple-pay', [ \App\Http\Controllers\Web\Gateway\PayPalApplePayController::class, 'createPayment'])->name('payment.create.paypal-apple-pay');
        Route::get('payment/capture-order/paypal-apple-pay', [ \App\Http\Controllers\Web\Gateway\PayPalApplePayController::class, 'capturePayment'])->name('payment.capture.paypal-apple-pay');

        /**
         * PayPal Google Pay
         */
        Route::post('payment/create-order/paypal-google-pay', [ \App\Http\Controllers\Web\Gateway\PayPalGooglePayController::class, 'createPayment'])->name('payment.create.paypal-google-pay');
        Route::get('payment/capture-order/paypal-google-pay', [ \App\Http\Controllers\Web\Gateway\PayPalGooglePayController::class, 'capturePayment'])->name('payment.capture.paypal-google-pay');
       
        /** 
        * HitPay
        */
        Route::post('payment/create-order/hitpay', [ \App\Http\Controllers\Web\Gateway\HitPayController::class, 'createPayment'])->name('payment.create.hitpay');
        Route::get('payment/capture-order/hitpay', [ \App\Http\Controllers\Web\Gateway\HitPayController::class, 'capturePayment'])->name('payment.capture.hitpay');
    
        /**
         * HitPay Card
         */
        Route::post('payment/create-order/hitpay-card', [ \App\Http\Controllers\Web\Gateway\HitPayCardController::class, 'createPayment'])->name('payment.create.hitpay-card');
        Route::get('payment/capture-order/hitpay-card', [ \App\Http\Controllers\Web\Gateway\HitPayCardController::class, 'capturePayment'])->name('payment.capture.hitpay-card');
   
        /**
         * HitPay Pay Now
         */
        Route::post('payment/create-order/hitpay-pay-now', [ \App\Http\Controllers\Web\Gateway\HitPayPayNowController::class, 'createPayment'])->name('payment.create.hitpay-pay-now');
        Route::get('payment/capture-order/hitpay-pay-now', [ \App\Http\Controllers\Web\Gateway\HitPayPayNowController::class, 'capturePayment'])->name('payment.capture.hitpay-pay-now');
   
        /**
         * Currency Conversion
         */
        Route::post('currency/convert', [ \App\Http\Controllers\Web\CurrencyController::class, 'convertCurrencyForOrderOrPayment'])->name('currency.convert');
    });

    /**
     * Currency API - Không yêu cầu token
     */
    Route::get('api/currency/list', [ \App\Http\Controllers\Web\CurrencyController::class, 'getSupportedCurrencies'])->name('api.currency.list');
    Route::get('api/currency/rates', [ \App\Http\Controllers\Web\CurrencyController::class, 'getExchangeRate'])->name('api.currency.rates');

