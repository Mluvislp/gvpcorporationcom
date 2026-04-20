<?php

namespace App\Traits;

use App\Traits\MailTrait;
use Carbon\Carbon;
use App\Traits\LoggerTrait;

trait HttpTrait
{
    use LoggerTrait;

    public function redirectResponse($decode_value, $gateway_key, $pay_msg_status, $order_status, $message = '',$payment_data = [], $cancel = false){
        $payMsg = [
            'type'    => $pay_msg_status,
            'cancel'  => $cancel,
            'message' => $message,
        ];
        if(CheckSiteNextjs($decode_value['site_id'])) {
            $tokenResponse = $this->encodeDataWithoutKeyData($decode_value, $gateway_key, $payMsg, $order_status , $payment_data);
        } else {
            $tokenResponse = $this->encodeData($decode_value, $gateway_key, $payMsg, $order_status , $payment_data);
        }
        $hookSttArr['hook_stt'] = $this->runHookFunc($decode_value['hook_url'], $tokenResponse, $decode_value);

        if(!$hookSttArr['hook_stt']){
            //if false -> call again
            $hookSttArr['hook_stt'] = $hookSttArr['hook_stt'] = $this->runHookFunc($decode_value['hook_url'], $tokenResponse, $decode_value);
        }

        $encodeHookStt = $this->encode($hookSttArr);

        return $this->redirectResponseURL($tokenResponse, $pay_msg_status, $decode_value, $gateway_key, $encodeHookStt);
    }

    public function runHookFunc($url, $token ,$decode_value)
    {
        $site_id = $decode_value['site_id'];
        $type = $decode_value['type'];

        if(CheckSiteNextjs($site_id)) {
            if(env('APP_ENV') == 'live') {
                switch ($type){
                    case config('generate.type_payment.apply') :
                        $url = config('generate.api_python_url.apply');
                    break;
                    case config('generate.type_payment.make_payment') :
                        $url = config('generate.api_python_url.make-payment');
                    break;
                }
            } else {
                switch ($type){
                    case config('generate.type_payment.apply') :
                        $url = config('generate.api_python_url_sandbox.apply');
                    break;
                    case config('generate.type_payment.make_payment') :
                        $url = config('generate.api_python_url_sandbox.make-payment');
                    break;
                }
            }
        }

        $curl = curl_init();

        curl_setopt_array($curl, array(
            CURLOPT_URL => $url,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => '',
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 0,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => 'POST',
            CURLOPT_POSTFIELDS => http_build_query(['token' => $token]),
            CURLOPT_HTTPHEADER => array(
                'Accept: application/json',
                'Content-Type: application/x-www-form-urlencoded',
                'api-public-key: '. config('generate.api_uaeimmigration_org_public_key'),
                'api-site-id: ' . $decode_value['site_id'],
            ),
        ));

        $response = curl_exec($curl);
        $httpCode = curl_getinfo($curl, CURLINFO_HTTP_CODE);
        
        $this->loggerHook([
            'url' => $url,
            'decode_value' => $decode_value,
            'response' => $response,
            'http_code' => $httpCode,
            'token' => $token,
        ]);

        if($httpCode !== 200 || (strlen($response) > 500)){
            $now = Carbon::now();
            $now->setTimezone('Asia/Bangkok');
            $subject = "GVCGL - Webhook error ".$now;

            if(config('generate.site_environment') == 'sandbox'){
                $sendTo = config('generate.site_dev_email');
            }else{
                $sendTo = config('generate.site_error_group_email');
            }

            $fileName   = "response" . "_" . time() . ".txt";
            $folderPath = storage_path('public/temp-files');
            $filePath   = $folderPath . '/' . $fileName;

            if (!file_exists($folderPath)) {
                mkdir($folderPath, 0755, true);
            }

            file_put_contents($filePath, $response);

            foreach ($sendTo as $email){
                MailTrait::sendEmail(
                    $email , $subject, '<b>Value</b> :'.json_encode($decode_value).'<br><b>Response code</b> : '.$httpCode,[],$filePath
                );
            }

            unlink($filePath);

            return false;
        }

        return true;
    }

    public function redirectResponseURL($tokenResponse, $status, $data , $payment_method, $hook_stt)
    {
        $sessionCrossDomain = $this->getCrossDomainSession();
        $sessionUtmTracking = $this->getUtmTrackingSession();
        $paramCrossDomain = '';
        $paramUtmTracking = '';
        if($sessionCrossDomain) {
            $paramCrossDomain = '&_gl='.$sessionCrossDomain;
        }
        if($sessionUtmTracking) {
            if($sessionUtmTracking['utm_id']) {
                $paramUtmTracking .= '&utm_id='.$sessionUtmTracking['utm_id'];
            }
            if($sessionUtmTracking['utm_source']) {
                $paramUtmTracking .= '&utm_source='.$sessionUtmTracking['utm_source'];
            }
            if($sessionUtmTracking['utm_medium']) {
                $paramUtmTracking .= '&utm_medium='.$sessionUtmTracking['utm_medium'];
            }
            if($sessionUtmTracking['utm_campaign']) {
                $paramUtmTracking .= '&utm_campaign='.$sessionUtmTracking['utm_campaign'];
            }
        }
        $this->removeCrossDomainSession();
        $this->removeUtmTrackingSession();
        return redirect()->to($this->getRedirectResponseURL($tokenResponse, $status, $data , $payment_method, $hook_stt).$paramCrossDomain.$paramUtmTracking);
    }

    public function getRedirectResponseURL($tokenResponse, $status, $data , $payment_method, $hook_stt)
    {
        $info = 'info=' . $status . '-' . $data['f_order_id'] . '-' . $payment_method;

        $char = '&';
        $hasParam = strpos($data['redirect_response_url'], '?');

        if($hasParam == false){
            $char = '?';
        }

        return $data['redirect_response_url'] . $char . $info. '&token=' . $tokenResponse . '&stt=' . $hook_stt;
    }

    public function redirectError($decodeValue){
        if(existAndNotEmpty($decodeValue, 'iss')){
            return redirect()->to($decodeValue['iss']);
        }else{
            return redirect()->route('notfound');
        }
    }

    public function getBrowser() {
        try {
            $u_agent = $_SERVER['HTTP_USER_AGENT'];
            $bname = 'Unknown';
            $platform = 'Unknown';
            $version= "";

            if (preg_match('/linux/i', $u_agent)) {
                $platform = 'linux';
            }elseif (preg_match('/macintosh|mac os x/i', $u_agent)) {
                $platform = 'mac';
            }elseif (preg_match('/windows|win32/i', $u_agent)) {
                $platform = 'windows';
            }

            if(preg_match('/MSIE/i',$u_agent) && !preg_match('/Opera/i',$u_agent)){
                $bname = 'Internet Explorer';
                $ub = "MSIE";
            }elseif(preg_match('/Firefox/i',$u_agent)){
                $bname = 'Mozilla Firefox';
                $ub = "Firefox";
            }elseif(preg_match('/OPR/i',$u_agent)){
                $bname = 'Opera';
                $ub = "Opera";
            }elseif(preg_match('/Chrome/i',$u_agent) && !preg_match('/Edge/i',$u_agent)){
                $bname = 'Google Chrome';
                $ub = "Chrome";
            }elseif(preg_match('/Safari/i',$u_agent) && !preg_match('/Edge/i',$u_agent)){
                $bname = 'Apple Safari';
                $ub = "Safari";
            }elseif(preg_match('/Netscape/i',$u_agent)){
                $bname = 'Netscape';
                $ub = "Netscape";
            }elseif(preg_match('/Edge/i',$u_agent)){
                $bname = 'Edge';
                $ub = "Edge";
            }elseif(preg_match('/Trident/i',$u_agent)){
                $bname = 'Internet Explorer';
                $ub = "MSIE";
            }

            $known = array('Version', $ub, 'other');
            $pattern = '#(?<browser>' . join('|', $known) .
                ')[/ ]+(?<version>[0-9.|a-zA-Z.]*)#';
            if (!preg_match_all($pattern, $u_agent, $matches)) {

            }
            $i = count($matches['browser']);
            if ($i != 1) {

                if (strripos($u_agent,"Version") < strripos($u_agent,$ub)){
                    $version= $matches['version'][0];
                }else {
                    $version= $matches['version'][1];
                }
            }else {
                $version= $matches['version'][0];
            }

            if ($version==null || $version=="") {$version="?";}

            // Check mobile
            $mobileAgents = array(
                'Android', 'webOS', 'iPhone', 'iPad', 'iPod', 'BlackBerry', 'IEMobile', 'Opera Mini', 'Mobile', 'Windows Phone'
            );
            foreach($mobileAgents as $device){
                if(stripos($u_agent, $device) !== false){
                    $isMobile = true;
                    break;
                }
            }

            return array(
                'userAgent' => $u_agent,
                'name'      => $bname,
                'version'   => $version,
                'platform'  => $platform,
                'pattern'   => $pattern,
                'is_mobile' => $isMobile
            );
        } catch (\Throwable $e) {
            return array(
                'userAgent' => "Unknown",
                'name'      => "Unknown",
                'version'   => "Unknown",
                'platform'  => "Unknown",
                'pattern'   => "Unknown",
                'is_mobile' => false
            );
        }
    }
}
