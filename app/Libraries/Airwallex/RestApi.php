<?php
namespace App\Libraries\Airwallex;
use App\Utils\GatewayKey;
use \Exception;
use Illuminate\Support\Facades\Log;

class RestApi
{
    const URL_AUTHENTICATION = '/authentication/login';

    private $apiKey;
    private $clientId;
    private $connectedAccountId;
    private $baseUrl;


    /* https://www.airwallex.com/docs/api#/Introduction */
    public function __construct($siteId, $connectedAccountId = null){
        $config = $this->getAirwallexConfig($siteId);
        $this->clientId = $config['client_id'] ?? '';
        $this->apiKey = $config['api_key'] ?? '';
        $environment = $config['environment'] ?? 'sandbox';
        $this->baseUrl = ($environment == 'live' ? 'https://api.airwallex.com/api/v1' : 'https://api-demo.airwallex.com/api/v1');
        $this->connectedAccountId = $connectedAccountId;
    }

    /**
     * @param int $siteId
     * @return array{client_id?:string,api_key?:string,environment?:string}
     */
    private function getAirwallexConfig($siteId)
    {
        $gatewayList = ReturnGatewayList($siteId) ?? [];
        $entry = $gatewayList[GatewayKey::AIRWALLEX]
            ?? $gatewayList[GatewayKey::AIRWALLEX_GOOGLE_PAY]
            ?? $gatewayList[GatewayKey::AIRWALLEX_APPLE_PAY]
            ?? null;

        if (is_array($entry) && !empty($entry['config'])) {
            $cfg = $entry['config'];
            return [
                'client_id' => $cfg['client_id'] ?? null,
                'api_key' => $cfg['api_key'] ?? null,
                'environment' => $entry['environment'] ?? $cfg['environment'] ?? 'sandbox',
            ];
        }

        return config('gateway.airwallex', []);
    }

    /*
     * @return string the API key used for requests
     */
    private function getApiKey()
    {
        return $this->apiKey;
    }

    /*
     * @return string the client id used for requests
     */
    private function getClientId()
    {
        return $this->clientId;
    }

    /*
     * @return string the base url used for requests
     */
    private function getBaseUrl()
    {
        return $this->baseUrl;
    }

    /*
     * @return string the connect account id used for requests
     */
    private function getConnectAccountId()
    {
        return $this->connectedAccountId;
    }

    /*
     * @return string the url endpoint to call api
     */
    protected function getApiUrl($url)
    {
        return $this->getBaseUrl() . (substr($url, 0,1)!='/'?'/'.$url:$url);
    }

    protected function authenticate()
    {
        //prepare credentials (login)
        $headers = [
            'x-client-id' => $this->getClientId(),
            'x-api-key' => $this->getApiKey(),
        ];

        $response = $this->post( self::URL_AUTHENTICATION, $headers);

        return $response['data']['token'];
    }

    /**
     * @param string $url
     * @param null|array $requestParams
     * @return array
     */
    public function get($url, $requestParams = [])
    {
        $token = $this->authenticate();
        $headers = [
            'Authorization' => $token
        ];
        return $this->call($url, $requestParams, $headers,'GET');
    }

    /**
     * @param string $url
     * @param null|array $requestParams
     * @return array
     */
    public function post($url, $requestParams = [])
    {
        if($url == self::URL_AUTHENTICATION){
            $headers = $requestParams;
            $requestParams = [];
        } else {
            $token = $this->authenticate();
            $headers = [
                'Authorization' => $token
            ];
        }
        return $this->call($url, $requestParams, $headers,'POST');
    }


    /**
     * @param string $url
     * @param array $params
     * @param array $headers
     * @param string $method
     * @return mixed
     */
    protected function call($url, $params = [], $headers = [], $method = 'GET') {
        $data['timestamp'] = date('Y-m-d H:i:s');
        $data['url'] = $url;
        $data['params'] = $params;
        $data['headers'] = $headers;
        $data['method'] = $method;
        Log::channel('log_api_request_airwallex')->info(json_encode($data));


        ini_set('max_execution_time', 180);

        $httpHeader = $this->applyHeaders($headers);
        $requestUrl = $this->getApiUrl($url);
        if($method == 'GET' && !empty($params)){
            $requestUrl = sprintf("%s?%s", $requestUrl, http_build_query($params));
        }

        $result['success'] = false;
        $retryCount = 0;
        $maxRetries = 1;
        
        do {
            try {
                $curl = curl_init();
                $settingCURL = array(
                    CURLOPT_URL => $requestUrl,
                    CURLOPT_RETURNTRANSFER => true,
                    CURLOPT_ENCODING => '',
                    CURLOPT_MAXREDIRS => 10,
                    CURLOPT_TIMEOUT => 120,
                    CURLOPT_FOLLOWLOCATION => true,
                    CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
                    CURLOPT_CUSTOMREQUEST => $method,
                    CURLOPT_HTTPHEADER => $httpHeader,

                    CURLOPT_SSL_VERIFYHOST => false,
                    CURLOPT_SSL_VERIFYPEER => false,
                );
                if($method === 'POST'){
                    $settingCURL[CURLOPT_POSTFIELDS] = json_encode($params);
                }
                curl_setopt_array($curl, $settingCURL);
                $response = curl_exec($curl);
                $httpCode = curl_getinfo($curl, CURLINFO_HTTP_CODE);
                
                curl_close($curl);
                
                // Kiểm tra nếu gặp lỗi 429 và chưa retry thì retry lại
                if($httpCode == 429 && $retryCount < $maxRetries) {
                    Log::channel('log_api_request_airwallex')->info( 'Retry: ' . $retryCount);
                    $retryCount++;
                    continue;
                }
                
                $data = @json_decode($response, true);
                Log::channel('log_api_request_airwallex')->info( 'Response: ' . json_encode($data));
                if(!is_array($data) || !empty($data['code'])){
                    $result['message'] = $data['message'];
                } else {
                    $result['success'] = true;
                    $result['data'] = $data;
                }
                
                // Nếu không phải lỗi 429 hoặc đã retry rồi thì thoát vòng lặp
                break;
                
            } catch (Exception $message){
                $result['msg'] = $message->getMessage();
                break;
            }
        } while($retryCount <= $maxRetries);
        
        return $result;
    }

    private function applyHeaders($headers){
        $httpHeader = [];
        if(!empty($this->getConnectAccountId())){
            $headers['x-on-behalf-of'] = $this->getConnectAccountId();
        }
        $headers['Content-Type'] = 'application/json';
        $headers['Cache-Control'] = 'no-cache';
        foreach ($headers as $key => $header) {
            if ('Authorization' === $key) {
                $httpHeader[] = $key.': Bearer '.$header;
            } else {
                $httpHeader[] = $key.': '.$header;
            }
        }
        return $httpHeader;
    }
}