<?php

namespace App\Libraries\CurrencyApi\Responses;

/**
 * Response object for exchange rate data
 */
class CurrencyRateResponse
{
    private bool $success;
    private string $source;
    private int $timestamp;
    private array $rates;
    private ?string $terms;
    private ?string $privacy;

    public function __construct(array $data)
    {
        $this->success = $data['success'] ?? false;
        $this->source = $data['source'] ?? '';
        $this->timestamp = $data['timestamp'] ?? time();
        $this->terms = $data['terms'] ?? null;
        $this->privacy = $data['privacy'] ?? null;

        // Convert quotes to easier-to-read rates
        $this->rates = $this->parseRates($data['quotes'] ?? [], $this->source);
    }

    /**
     * Convert format from USDVND => VND with corresponding value
     */
    private function parseRates(array $quotes, string $source): array
    {
        $rates = [];
        foreach ($quotes as $key => $value) {
            // USDVND => VND
            $currency = str_replace($source, '', $key);
            $rates[$currency] = $value;
        }
        return $rates;
    }

    /**
     * Check if request was successful
     */
    public function isSuccess(): bool
    {
        return $this->success;
    }

    /**
     * Get source currency code (e.g., USD)
     */
    public function getSource(): string
    {
        return $this->source;
    }

    /**
     * Get data timestamp
     */
    public function getTimestamp(): int
    {
        return $this->timestamp;
    }

    /**
     * Get all rates as array [currency => rate]
     * e.g., ['VND' => 22275, 'EUR' => 0.894402]
     */
    public function getAllRates(): array
    {
        return $this->rates;
    }

    /**
     * Get exchange rate for specific currency
     * 
     * @param string $currency Currency code (e.g., VND, EUR)
     * @return float|null Exchange rate or null if not found
     */
    public function getRate(string $currency): ?float
    {
        return $this->rates[$currency] ?? null;
    }

    /**
     * Convert amount from source currency to destination currency
     * 
     * @param float $amount Amount to convert
     * @param string $toCurrency Target currency code
     * @return float|null Converted amount
     */
    public function convert(float $amount, string $toCurrency): ?float
    {
        $rate = $this->getRate($toCurrency);
        if ($rate === null) {
            return null;
        }
        return $amount * $rate;
    }

    /**
     * Get terms of service URL
     */
    public function getTerms(): ?string
    {
        return $this->terms;
    }

    /**
     * Get privacy policy URL
     */
    public function getPrivacy(): ?string
    {
        return $this->privacy;
    }

    /**
     * Convert to array for easy serialization
     */
    public function toArray(): array
    {
        return [
            'success' => $this->success,
            'source' => $this->source,
            'timestamp' => $this->timestamp,
            'rates' => $this->rates,
            'terms' => $this->terms,
            'privacy' => $this->privacy,
        ];
    }
}

