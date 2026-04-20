<?php

namespace App\Libraries\Tazapay;

use App\Utils\GatewayKey;
use Illuminate\Http\Client\Response;
use Illuminate\Support\Facades\Http;

class TazapayApi
{
    private string $base;
    private string $auth;
    private array $config;

    public function __construct($siteId)
    {
        $this->config = self::getTazapayConfig((int)$siteId);
        $this->base = rtrim($this->config['base_uri'] ?? '', '/');
        $key = $this->config['key'] ?? '';
        $secret = $this->config['secret'] ?? '';
        $this->auth = 'Basic ' . base64_encode($key . ':' . $secret);
    }

    /**
     * @param int $siteId
     * @return array{key?:string,secret?:string,base_uri?:string,wh_secret?:string}
     */
    protected static function getTazapayConfig($siteId)
    {
        $gatewayList = ReturnGatewayList($siteId) ?? [];
        $entry = $gatewayList[GatewayKey::TAZAPAY_CARD] ?? $gatewayList[GatewayKey::TAZAPAY] ?? null;

        if (is_array($entry) && !empty($entry['config'])) {
            return $entry['config'];
        }

        return config('gateway.tazapay', []);
    }

    public function createCheckout(array $payload): array
    {
        $response = Http::withHeaders([
                'Authorization' => $this->auth,
                'Accept'        => 'application/json',
                'Content-Type'  => 'application/json',
            ])->post($this->base.'/checkout', $payload);

        if ($response->failed()) {
            throw new \RuntimeException($this->formatError($response));
        }

        return $response->json();
    }

    public function fetchCheckout(string $sessionId): array
    {
        $response = Http::withHeaders([
                'Authorization' => $this->auth,
                'Accept'        => 'application/json',
            ])->get($this->base."/checkout/{$sessionId}");

        if ($response->failed()) {
            throw new \RuntimeException($this->formatError($response));
        }

        return $response->json();
    }

    public function createPayin(array $payload): array
    {
        $response = Http::withHeaders([
                'Authorization' => $this->auth,
                'Accept'        => 'application/json',
                'Content-Type'  => 'application/json',
            ])->post($this->base.'/payin', $payload);

        if ($response->failed()) {
            throw new \RuntimeException($this->formatError($response));
        }

        return $response->json();
    }

    public function fetchPayin(string $payinId): array
    {
        $response = Http::withHeaders([
                'Authorization' => $this->auth,
                'Accept'        => 'application/json',
            ])->get($this->base."/payin/{$payinId}");

        if ($response->failed()) {
            throw new \RuntimeException($this->formatError($response));
        }

        return $response->json();
    }

    public function fetchPaymentAttempt(string $paymentAttemptId): array
    {
        $response = Http::withHeaders([
                'Authorization' => $this->auth,
                'Accept'        => 'application/json',
            ])->get($this->base."/payment_attempt/{$paymentAttemptId}");

        if ($response->failed()) {
            throw new \RuntimeException($this->formatError($response));
        }

        return $response->json();
    }

    public function verifyWebhook(string $payload, array $headers, $siteId = null): bool
    {
        $sig = $headers['webhook-signature'] ?? $headers['signature'] ?? null;
        $ts  = $headers['timestamp'] ?? null;
        if (!$sig || !$ts) return false;

        $secret = $siteId ? (self::getTazapayConfig((int)$siteId)['wh_secret'] ?? null) : null;
        if (!$secret) {
            $secret = config('gateway.tazapay.wh_secret');
        }
        $signed = $ts.'.'.$payload;
        $calc   = base64_encode(hash_hmac('sha256', $signed, $secret, true));

        $fresh  = (time() - (int)$ts) < 300;
        return $fresh && hash_equals($sig, $calc);
    }

    private function formatError(Response $response): string
    {
        $status = $response->status();
        $body   = $response->body();
        $json   = $response->json();

        $message = is_array($json)
            ? ($json['message'] ?? ($json['error']['message'] ?? 'Request failed'))
            : 'Request failed';

        $errors = is_array($json) ? ($json['errors'] ?? []) : [];

        $errorsString = $errors ? json_encode($errors, JSON_UNESCAPED_UNICODE) : '';

        return sprintf(
            'Tazapay API error [%d]: %s%s | body=%s',
            $status,
            $message,
            $errorsString ? ' | errors='.$errorsString : '',
            $body
        );
    }
}
