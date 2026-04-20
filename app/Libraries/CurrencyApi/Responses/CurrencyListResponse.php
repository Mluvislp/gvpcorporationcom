<?php

namespace App\Libraries\CurrencyApi\Responses;

/**
 * Response object for currency list
 */
class CurrencyListResponse
{
    private bool $success;
    private array $currencies;
    private ?string $terms;
    private ?string $privacy;

    public function __construct(array $data)
    {
        $this->success = $data['success'] ?? false;
        $this->currencies = $data['currencies'] ?? [];
        $this->terms = $data['terms'] ?? null;
        $this->privacy = $data['privacy'] ?? null;
    }

    /**
     * Check if request was successful
     */
    public function isSuccess(): bool
    {
        return $this->success;
    }

    /**
     * Get all currencies as array [code => name]
     * e.g., ['USD' => 'United States Dollar', 'VND' => 'Vietnamese Dong']
     */
    public function getAllCurrencies(): array
    {
        return $this->currencies;
    }

    /**
     * Get name of a currency
     * 
     * @param string $code Currency code (e.g., USD, VND)
     * @return string|null Currency name or null if not found
     */
    public function getCurrencyName(string $code): ?string
    {
        return $this->currencies[$code] ?? null;
    }

    /**
     * Check if a currency exists
     * 
     * @param string $code Currency code
     * @return bool
     */
    public function hasCurrency(string $code): bool
    {
        return isset($this->currencies[$code]);
    }

    /**
     * Get list of currency codes
     * 
     * @return array Array of currency codes ['USD', 'VND', 'EUR', ...]
     */
    public function getCurrencyCodes(): array
    {
        return array_keys($this->currencies);
    }

    /**
     * Search currencies by name or code
     * 
     * @param string $search Search keyword
     * @return array Array of matching currencies
     */
    public function search(string $search): array
    {
        $search = strtolower($search);
        $results = [];

        foreach ($this->currencies as $code => $name) {
            if (
                str_contains(strtolower($code), $search) ||
                str_contains(strtolower($name), $search)
            ) {
                $results[$code] = $name;
            }
        }

        return $results;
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
            'currencies' => $this->currencies,
            'terms' => $this->terms,
            'privacy' => $this->privacy,
        ];
    }
}

