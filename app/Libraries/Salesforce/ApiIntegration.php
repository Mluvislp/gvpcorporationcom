<?php
namespace App\Libraries\Salesforce;
use \Exception;

class ApiIntegration {

    const URL_AUTHENTICATION = '/login';

    public function __construct() {}

    /*
     * @return string the url endpoint to call api
     */
    protected function getApiUrl($url)
    {
        return config('paymentjwt.apiintegrationgvpcorporationcom_config_url').(substr($url, 0,1)!='/'?'/'.$url:$url);
    }

    protected function authenticate() {
        $headers = [];

        $response = $this->post( self::URL_AUTHENTICATION, $headers);

        return $response ? $response['data']['access_token'] : '';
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
        if($url == self::URL_AUTHENTICATION) {
            $headers = $requestParams;
            $requestParams = [
                'email'    => config('paymentjwt.apiintegrationgvpcorporationcom_config_user'),
                'password' => config('paymentjwt.apiintegrationgvpcorporationcom_config_password')
            ];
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
    protected function call($url, $params = [], $headers = [], $method = 'GET')
    {
        ini_set('max_execution_time', 180);

        $httpHeader = $this->applyHeaders($headers);
        $requestUrl = $this->getApiUrl($url);

        $result['success'] = false;
        try {
            $curl = curl_init();
            $settingCURL = array(
                CURLOPT_URL => $requestUrl,
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_ENCODING => '',
                CURLOPT_MAXREDIRS => 10,
                CURLOPT_TIMEOUT => 30,
                CURLOPT_FOLLOWLOCATION => true,
                CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
                CURLOPT_CUSTOMREQUEST => $method,
                CURLOPT_HTTPHEADER => $httpHeader,

                CURLOPT_SSL_VERIFYHOST => false,
                CURLOPT_SSL_VERIFYPEER => false,
            );
            if($method === 'POST') {
                $settingCURL[CURLOPT_POSTFIELDS] = json_encode($params);
            }
            curl_setopt_array($curl, $settingCURL);
            $response = curl_exec($curl);

            curl_close($curl);
            $result = @json_decode($response, true);
        } catch (Exception $message) {
            $result['message'] = $message->getMessage();
        }
        return $result;
    }

    private function applyHeaders($headers)
    {
        $httpHeader = [];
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