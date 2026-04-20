<?php

namespace App\Libraries\CurrencyApi\Exceptions;

use Exception;

/**
 * Exception thrown when there is an error from Currency API
 */
class CurrencyApiException extends Exception
{
    protected $errorCode;
    protected $errorType;

    public function __construct(string $message, int $errorCode = 0, ?string $errorType = null)
    {
        parent::__construct($message, $errorCode);
        $this->errorCode = $errorCode;
        $this->errorType = $errorType;
    }

    /**
     * Get error code from API
     */
    public function getErrorCode(): int
    {
        return $this->errorCode;
    }

    /**
     * Get error type from API
     */
    public function getErrorType(): ?string
    {
        return $this->errorType;
    }

    /**
     * Create exception from API response
     */
    public static function fromApiResponse(array $response): self
    {
        $message = $response['info'] ?? $response['error']['info'] ?? 'Unknown API error';
        $code = $response['code'] ?? $response['error']['code'] ?? 0;
        $type = $response['type'] ?? $response['error']['type'] ?? null;

        return new self($message, $code, $type);
    }
}

