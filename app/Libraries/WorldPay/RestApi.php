<?php
namespace App\Libraries\WorldPay;
use \Exception;

class RestApi
{
    private $username;
    private $password;
    private $baseUrl;
    private $timeout;

    public function __construct($apiConfig = null){
        if (!$apiConfig) {
            throw new \Exception("WorldPay configuration is required.");
        }

        $mode = strtolower(trim($apiConfig['merchant_environment'] ?? 'sandbox'));
        
        $this->baseUrl = ($mode == 'live') 
        ? 'https://access.worldpay.com'
        : 'https://try.access.worldpay.com';

        $this->username = $apiConfig['merchant_username'] ?? '';
        $this->password = $apiConfig['merchant_password'] ?? '';

        if (empty($this->username) || empty($this->password)) {
            throw new \Exception("merchant_username and merchant_password are required for Basic Auth.");
        }

        $this->timeout = $apiConfig['timeout'] ?? 30;
    }

    private function getBaseUrl()
    {
        return $this->baseUrl;
    }

    protected function getApiUrl($url)
    {
        if (strpos($url, 'http') === 0) {
            return $url;
        }
        return $this->getBaseUrl() . (substr($url, 0, 1) != '/' ? '/' . $url : $url);
    }

    /**
     * @param string $url
     * @param null|array $requestParams
     * @return array
     */
    public function post($url, $requestParams = [])
    {
        return $this->call($url, $requestParams, 'POST');
    }

    /**
     * @param string $url
     * @return array
     */
    public function get($url)
    {
        return $this->call($url, [], 'GET');
    }

    /**
     * @param string $url
     * @param array $params
     * @param string $method
     * @return mixed
     */
    protected function call($url, $params = [], $method = 'POST') {
        ini_set('max_execution_time', 180);

        $requestUrl = $this->getApiUrl($url);
        
        $result['success'] = false;
        try {
            $curl = curl_init();
            
            $httpHeader = [
                'Content-Type: application/json',
                'Accept: application/json',
                'WP-Api-Version: 2024-06-01',
            ];

            $settingCURL = array(
                CURLOPT_URL => $requestUrl,
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_ENCODING => '',
                CURLOPT_MAXREDIRS => 10,
                CURLOPT_TIMEOUT => $this->timeout,
                CURLOPT_FOLLOWLOCATION => true,
                CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
                CURLOPT_CUSTOMREQUEST => $method,
                CURLOPT_HTTPHEADER => $httpHeader,
                CURLOPT_USERPWD => $this->username . ':' . $this->password,
                CURLOPT_HTTPAUTH => CURLAUTH_BASIC,
                CURLOPT_SSL_VERIFYHOST => false,
                CURLOPT_SSL_VERIFYPEER => false,
            );
            
            if($method === 'POST' && !empty($params)){
                $settingCURL[CURLOPT_POSTFIELDS] = json_encode($params);
            }
            
            curl_setopt_array($curl, $settingCURL);
            $response = curl_exec($curl);
            $httpCode = curl_getinfo($curl, CURLINFO_HTTP_CODE);
            $curlError = curl_error($curl);
            
            curl_close($curl);
            
            if ($curlError) {
                throw new \RuntimeException("WorldPay {$method} {$url} error: {$curlError}");
            }

            if ($httpCode >= 400) {
                $data = @json_decode($response, true);
                $errorMsg = is_array($data) && isset($data['message']) 
                    ? $data['message'] 
                    : ($response ?: 'Unknown error');
                throw new \RuntimeException("WorldPay API error {$httpCode} on {$url}: {$errorMsg}");
            }

            $data = @json_decode($response, true);
            if (!is_array($data)) {
                throw new \RuntimeException("Invalid JSON response from WorldPay on {$url}: {$response}");
            }
            
            $result['success'] = true;
            $result['data'] = $data;
        } catch (\RuntimeException $e) {
            $result['success'] = false;
            $result['message'] = $e->getMessage();
        } catch (Exception $e) {
            $result['success'] = false;
            $result['message'] = $e->getMessage();
        }
        
        return $result;
    }
}

