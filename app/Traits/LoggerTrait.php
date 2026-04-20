<?php

namespace App\Traits;

use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

trait LoggerTrait
{
    public function loggerPayment($id, $folder_name, $type, $status, $data = [])
    {
        try {
            $slugFolder     = Str::slug($folder_name);
            $fileName = storage_path("logs/{$slugFolder}/{$type}-{$id}.log");

            if (!is_dir(dirname($fileName))) {
                mkdir(dirname($fileName), 0777, true);
            }

            $data = "TIME :" . time() . ' - STATUS: ' . strtoupper($status) . json_encode($data) . PHP_EOL;

            file_put_contents($fileName, $data, FILE_APPEND);
        } catch (\Exception $exception) {
            Log::error($exception->getMessage() . ' Line: ' . $exception->getLine());
        }
    }

    public function loggerPaypalDirectPayment($siteId, $orderId, $type, $data = [])
    {
        $date = new \DateTime("now", new \DateTimeZone('Asia/Ho_Chi_Minh'));
        $data = array_merge(['site_id' => $siteId, 'order_id' => $orderId, 'type' => $type], $data);
        $data['date'] = $date->format('Y-m-d H:i:s');
        Log::channel('log_paypal_direct_payment')->info(json_encode($data));
    }

    public function loggerDebug($data = [])
    {
        $date = new \DateTime("now", new \DateTimeZone('Asia/Ho_Chi_Minh'));

        $data['date'] = $date->format('Y-m-d H:i:s');

        Log::channel('log_api_debug')->info(json_encode($data));

        return true;
    }

    public function loggerMiddleWare($data = [])
    {
        $date = new \DateTime("now", new \DateTimeZone('Asia/Ho_Chi_Minh'));

        $data['date'] = $date->format('Y-m-d H:i:s');

        Log::channel('log_middle_ware')->info(json_encode($data));

        return true;
    }

    public function loggerHook($data = []) 
    {
        $date = new \DateTime("now", new \DateTimeZone('Asia/Ho_Chi_Minh'));

        $data['date'] = $date->format('Y-m-d H:i:s');

        Log::channel('log_payment_hook')->info(json_encode($data));
    }

    public function loggerExceptionPayment($data = []) 
    {
        $date = new \DateTime("now", new \DateTimeZone('Asia/Ho_Chi_Minh'));

        $data['date'] = $date->format('Y-m-d H:i:s');

        Log::channel('log_exception_payment')->info(json_encode($data));
    }

    public function loggerTazapayCard($data = []) {
        $date = new \DateTime("now", new \DateTimeZone('Asia/Ho_Chi_Minh'));

        $data['date'] = $date->format('Y-m-d H:i:s');

        Log::channel('log_tazapay_card')->info(json_encode($data));
    }

    public function loggerTazapayCheckout($data = []) {
        $date = new \DateTime("now", new \DateTimeZone('Asia/Ho_Chi_Minh'));

        $data['date'] = $date->format('Y-m-d H:i:s');

        Log::channel('log_tazapay_checkout')->info(json_encode($data));
    }
    
    public function loggerPaypalSmartButtonPayment( $orderId, $action, $data = []) 
    {
        $date = new \DateTime("now", new \DateTimeZone('Asia/Ho_Chi_Minh'));
        $data = array_merge(['action' => $action, 'order_id' => $orderId], $data);
        $data['date'] = $date->format('Y-m-d H:i:s');
        Log::channel('log_paypal_smart_button_payment')->info(json_encode($data));
    }

    public function loggerWorldPayPaymentCard( $orderId, $action, $data = []) 
     {
        $date = new \DateTime("now", new \DateTimeZone('Asia/Ho_Chi_Minh'));
        $data = array_merge(['action' => $action, 'order_id' => $orderId], $data);
        $data['date'] = $date->format('Y-m-d H:i:s');
        Log::channel('log_worldpay_payment_card')->info(json_encode($data));
    }
    
    public function loggerHitPayPayment( $orderId, $action, $data = []) 
    {
        $date = new \DateTime("now", new \DateTimeZone('Asia/Ho_Chi_Minh'));
        $data = array_merge(['action' => $action, 'order_id' => $orderId], $data);
        $data['date'] = $date->format('Y-m-d H:i:s');
        Log::channel('log_hit_pay_payment')->info(json_encode($data));
    }

    public function loggerCurrencyConversion( $data = []) 
    {
        $date = new \DateTime("now", new \DateTimeZone('Asia/Ho_Chi_Minh'));
        $data['date'] = $date->format('Y-m-d H:i:s');
        Log::channel('log_currency_conversion')->info(json_encode($data));
        return true;
    }

}
