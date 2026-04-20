<?php

namespace App\Libraries\CurrencyApi;

use App\Libraries\CurrencyApi\Exceptions\CurrencyApiException;
use App\Libraries\CurrencyApi\Responses\CurrencyRateResponse;
use App\Libraries\CurrencyApi\Responses\CurrencyListResponse;
use Illuminate\Support\Facades\Log;

/**
 * Library for working with Currency Layer API
 * 
 * @example
 * // Get exchange rates from USD
 * $api = new CurrencyApi();
 * $response = $api->getRates('USD', ['VND', 'EUR']);
 * 
 * if ($response->isSuccess()) {
 *     $vndRate = $response->getRate('VND');
 *     $convertedAmount = $response->convert(100, 'VND');
 * }
 */
class CurrencyApi
{
    private const API_LIVE_URL = "https://api.apilayer.com/currency_data/live";
    private const API_LIST_URL = "https://api.apilayer.com/currency_data/list";
    
    private string $apiKey;
    private int $timeout;
    private bool $useHttps;

    /**
     * Initialize Currency API
     * 
     * @param string|null $apiKey API key (default from config)
     * @param int $timeout Timeout for request (seconds)
     * @param bool $useHttps Use HTTPS or not
     */
    public function __construct(?string $apiKey = null, int $timeout = 10, bool $useHttps = true)
    {
        $this->apiKey = $apiKey ?? config('gateway.api_currency.key');
        $this->timeout = $timeout;
        $this->useHttps = $useHttps;

        if (empty($this->apiKey)) {
            throw new CurrencyApiException('API key cannot be empty. Please configure API_KEY_CURRENCY in .env');
        }
    }

    /**
     * Get exchange rates
     * 
     * @param string $source Source currency code (e.g., USD)
     * @param array|null $currencies List of target currency codes (e.g., ['VND', 'EUR']). Null = get all
     * @return CurrencyRateResponse
     * @throws CurrencyApiException
     * 
     * @example
     * $response = $api->getRates('USD', ['VND', 'EUR']);
     * echo $response->getRate('VND'); // 22275
     */
    public function getRates(string $source, ?array $currencies = null): CurrencyRateResponse
    {
        $url = $this->buildUrl(self::API_LIVE_URL, [
            'source' => strtoupper($source),
            'currencies' => $currencies ? implode(',', array_map('strtoupper', $currencies)) : null,
        ]);

        $data = $this->makeRequest($url);
        
        return new CurrencyRateResponse($data);
    }

    /**
     * Get list of all supported currencies
     * 
     * @return CurrencyListResponse
     * @throws CurrencyApiException
     * 
     * @example
     * $response = $api->getCurrencyList();
     * $allCurrencies = $response->getAllCurrencies();
     * echo $response->getCurrencyName('VND'); // Vietnamese Dong
     */
    public function getCurrencyList(): CurrencyListResponse
    {
        $url = $this->buildUrl(self::API_LIST_URL);
        $data = $this->makeRequest($url);
        
        return new CurrencyListResponse($data);
    }

    /**
     * Convert amount between currencies
     * 
     * @param float $amount Amount to convert
     * @param string $from Source currency code
     * @param string $to Target currency code
     * @return float Converted amount
     * @throws CurrencyApiException
     * 
     * @example
     * $converted = $api->convert(100, 'USD', 'VND'); // 2227500
     */
    public function convert(float $amount, string $from, string $to): float
    {
        $response = $this->getRates($from, [$to]);
        
        if (!$response->isSuccess()) {
            throw new CurrencyApiException('Unable to get exchange rate for conversion');
        }

        $rate = $response->getRate($to);
        
        if ($rate === null) {
            throw new CurrencyApiException("Exchange rate not found for {$to}");
        }

        return $amount * $rate;
    }

    /**
     * Check if a currency is supported
     * 
     * @param string $currency Currency code
     * @return bool
     * @throws CurrencyApiException
     * 
     * @example
     * if ($api->isSupported('VND')) {
     *     echo 'VND is supported';
     * }
     */
    public function isSupported(string $currency): bool
    {
        $list = $this->getCurrencyList();
        return $list->hasCurrency(strtoupper($currency));
    }

    /**
     * Build URL for API request
     * 
     * @param string $baseUrl Base URL
     * @param array $params Additional parameters
     * @return string Complete URL
     */
    private function buildUrl(string $baseUrl, array $params = []): string
    {
        // Convert to HTTPS if needed
        if ($this->useHttps) {
            $baseUrl = str_replace('http://', 'https://', $baseUrl);
        }

        // Filter out null values from parameters
        $queryParams = array_filter($params, fn($value) => $value !== null);

        // Build URL with query parameters (no access_key here, it goes in headers)
        if (!empty($queryParams)) {
            return $baseUrl . '?' . http_build_query($queryParams);
        }

        return $baseUrl;
    }

    /**
     * Make HTTP request
     * 
     * @param string $url URL to request
     * @return array Response data
     * @throws CurrencyApiException
     */
    private function makeRequest(string $url): array
    {
        $ch = curl_init();

        // Build headers with API key
        $headers = [
            "Content-Type: text/plain",
            "apikey: {$this->apiKey}"
        ];

        curl_setopt_array($ch, [
            CURLOPT_URL => $url,
            CURLOPT_HTTPHEADER => $headers,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => "",
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 30, // Increased timeout to 30 seconds
            CURLOPT_CONNECTTIMEOUT => 15, // Connection timeout 15 seconds
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => "GET",
            CURLOPT_SSL_VERIFYPEER => false, // Disable SSL verification for now
            CURLOPT_SSL_VERIFYHOST => false,
            CURLOPT_VERBOSE => false,
        ]);

        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $curlError = curl_error($ch);
        $curlErrno = curl_errno($ch);

        if ($curlErrno !== 0) {
            throw new CurrencyApiException(
                "API connection error: {$curlError}",
                $curlErrno
            );
        }

        if ($httpCode !== 200) {
            throw new CurrencyApiException(
                "API returned HTTP code {$httpCode}. Response: {$response}",
                $httpCode
            );
        }

        $data = json_decode($response, true);

        if (json_last_error() !== JSON_ERROR_NONE) {
            throw new CurrencyApiException(
                'Unable to parse JSON response: ' . json_last_error_msg(),
                json_last_error()
            );
        }

        if (isset($data['success']) && $data['success'] === false) {
            throw CurrencyApiException::fromApiResponse($data);
        }

        return $data;
    }

    /**
     * Create instance with default config (Static Factory Method)
     * 
     * @return self
     */
    public static function make(): self
    {
        return new self();
    }

    /**
     * Get exchange rate quickly (static method for quick call)
     * 
     * @param string $from Source currency code
     * @param string $to Target currency code
     * @return float|null Exchange rate or null if error
     * 
     * @example
     * $rate = CurrencyApi::quickRate('USD', 'VND'); // 22275
     */
    public static function quickRate(string $from, string $to): ?float
    {
        try {
            $api = self::make();
            $response = $api->getRates($from, [$to]);
            return $response->getRate($to);
        } catch (CurrencyApiException $e) {
            // Log error if needed
            return null;
        }
    }

    /**
     * Convert quickly (static method for quick call)
     * 
     * @param float $amount Amount to convert
     * @param string $from Source currency code
     * @param string $to Target currency code
     * @return float|null Converted amount or null if error
     * 
     * @example
     * $converted = CurrencyApi::quickConvert(100, 'USD', 'VND'); // 2227500
     */
    public static function quickConvert(float $amount, string $from, string $to): ?float
    {
        try {
            $api = self::make();
            return $api->convert($amount, $from, $to);
        } catch (CurrencyApiException $e) {
            // Log error if needed
            return null;
        }
    }
}
