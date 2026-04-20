<?php
namespace App\Libraries\Paypal;

use App\Utils\GatewayKey;
use GuzzleHttp\Client;
use GuzzleHttp\Exception\RequestException;

class PayPalClient
{
    protected Client $http;
    protected string $clientId;
    protected string $clientSecret;
    protected string $env;

    public function __construct($siteId)
    {
        $config = $this->getPayPalSmartButtonConfig($siteId);
        $this->env          = $config['environment'] ?? 'sandbox';
        $this->clientId     = $config['client_id'] ?? '';
        $this->clientSecret = $config['client_secret'] ?? '';

        $this->http = new Client([
            'base_uri' => $this->baseUrl(),
            'timeout'  => 60,
        ]);
    }

    /**
     * @param int $siteId
     * @return array{client_id?:string,client_secret?:string,environment?:string}
     */
    private function getPayPalSmartButtonConfig($siteId)
    {
        $gatewayList = ReturnGatewayList($siteId) ?? [];
        $entry = $gatewayList[GatewayKey::PAYPAL_SMART_BUTTON] ?? null;

        if (is_array($entry) && !empty($entry['config'])) {
            $cfg = $entry['config'];
            return [
                'client_id'     => $cfg['client_id'] ?? null,
                'client_secret' => $cfg['client_secret'] ?? null,
                'environment'   => $entry['environment'] ?? $cfg['environment'] ?? 'sandbox',
            ];
        }

        return config('gateway.paypal_smart_buttons', []);
    }

    protected function baseUrl(): string
    {
        return $this->env === 'live'
            ? 'https://api-m.paypal.com/'
            : 'https://api-m.sandbox.paypal.com/';
    }

    public function getAccessToken(): string
    {
        try {
            $response = $this->http->post('v1/oauth2/token', [
                'auth'        => [$this->clientId, $this->clientSecret],
                'form_params' => ['grant_type' => 'client_credentials'],
                'headers'     => ['Accept' => 'application/json'],
            ]);

            $data = json_decode((string) $response->getBody(), true);
            if (empty($data['access_token'])) {
                throw new \RuntimeException('Missing access_token in PayPal auth response.');
            }
            return $data['access_token'];
        } catch (RequestException $e) {
            $body = $e->getResponse()?->getBody()?->getContents();
            throw new \RuntimeException('PayPal auth failed: ' . ($body ?: $e->getMessage()));
        }
    }

    public function request(string $method, string $uri, array $payload = [], array $headers = []): array
    {
        $token = $this->getAccessToken();

        $options = [
            'headers' => array_merge([
                'Authorization' => "Bearer {$token}",
                'Content-Type'  => 'application/json',
                'Accept'        => 'application/json',
            ], $headers),
        ];

        if (!empty($payload)) {
            $options['json'] = $payload;
        }

        try {
            $res  = $this->http->request($method, ltrim($uri, '/'), $options);
            $data = json_decode((string) $res->getBody(), true);
            return $data ?? [];
        } catch (RequestException $e) {
            $status = $e->getResponse()?->getStatusCode();
            $body   = $e->getResponse()?->getBody()?->getContents();
            throw new \RuntimeException("PayPal API {$method} {$uri} failed [{$status}]: " . ($body ?: $e->getMessage()));
        }
    }
}