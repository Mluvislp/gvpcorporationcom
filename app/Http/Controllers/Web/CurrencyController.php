<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Libraries\CurrencyApi\CurrencyApi;
use App\Libraries\CurrencyApi\Exceptions\CurrencyApiException;
use App\Traits\JWTTokenTrait;
use App\Traits\LoggerTrait;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;

class CurrencyController extends Controller
{
    use JWTTokenTrait, LoggerTrait;

    /**
     * Convert currency for order or payment
     * 
     * Decode gvctoken to get total information, then convert to requested currency
     * 
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     * 
     * Request parameters:
     * - gvctoken (required): Token containing order/payment information
     * - target_currency (required): Target currency code (e.g., VND, EUR, JPY)
     * - source_currency (optional): Source currency code (default: USD)
     * 
     * Response format:
     * {
     *   "success": true,
     *   "data": {
     *     "order_id": "123456",
     *     "f_order_id": "F123456",
     *     "original_amount": 100,
     *     "original_currency": "USD",
     *     "converted_amount": 2227500,
     *     "target_currency": "VND",
     *     "exchange_rate": 22275,
     *     "converted_at": "2024-12-04 10:30:00"
     *   },
     *   "message": "Currency conversion successful"
     * }
     */
    public function convertCurrencyForOrderOrPayment(Request $request)
    {
        // Validate request
        $validator = Validator::make($request->all(), [
            'gvctoken' => 'required|string',
            'source_currency' => 'nullable|string|size:3',
        ], [
            'gvctoken.required' => 'Token is required',
            'gvctoken.string' => 'Token must be a string',
            'source_currency.string' => 'Source currency must be a string',
            'source_currency.size' => 'Currency code must be 3 characters (e.g., VND, USD, EUR)',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid data',
                'errors' => $validator->errors()
            ], 422);
        }

        $this->loggerCurrencyConversion([
            'request' => $request->all(),
        ]);

        try {
            // Decode gvctoken
            $gvcToken = $request->input('gvctoken');
            $decodeValue = $this->decode($gvcToken);

            // Validate decoded data
            if (!isset($decodeValue['total'])) {
                return response()->json([
                    'success' => false,
                    'message' => 'Token does not contain total information',
                    'error' => 'Invalid token structure'
                ], 400);
            }

            // Get information from decoded token
            $originalAmount = floatval($decodeValue['total']);
            $sourceCurrency = config('gateway.currency.default', 'USD');
            $targetCurrency = strtoupper($request->input('target_currency'));

            // If source and target are the same, no need to convert
            if ($sourceCurrency === $targetCurrency) {
                $this->loggerCurrencyConversion([
                    'type' => 'API convert currency',
                    'response' => [
                        'original_amount' => $originalAmount,
                        'original_currency' => $sourceCurrency,
                        'converted_amount' => $originalAmount,
                        'converted_amount_formatted' => number_format($originalAmount, 2),
                    ],
                ]);
                return response()->json([
                    'success' => true,
                    'data' => [
                        'original_amount' => $originalAmount,
                        'original_currency' => $sourceCurrency,
                        'converted_amount' => $originalAmount,
                        'converted_amount_formatted' => number_format($originalAmount, 2),
                        'target_currency' => $targetCurrency,
                        'exchange_rate' => 1,
                        'converted_at' => now('UTC')->format('Y-m-d H:i:s') . ' UTC+0',
                        'note' => 'No conversion needed, same currency'
                    ],
                    'message' => 'Same currency, no conversion needed'
                ], 200);
            }

            $api = new CurrencyApi();
            
            $response = $api->getRates($sourceCurrency, [$targetCurrency]);

            $this->loggerCurrencyConversion([
                'type' => 'API convert currency 2',
                'response_currency_api' => $response->toArray(),
            ]);

            if (!$response->isSuccess()) {
                throw new CurrencyApiException('Unable to get exchange rate');
            }

            $exchangeRate = $response->getRate($targetCurrency);

            if ($exchangeRate === null) {
                throw new CurrencyApiException("Exchange rate not found for {$targetCurrency}");
            }

            $convertedAmount = $originalAmount * $exchangeRate;

            return response()->json([
                'success' => true,
                'data' => [
                    'original_amount' => $originalAmount,
                    'original_currency' => $sourceCurrency,
                    'converted_amount' => round($convertedAmount, 2),
                    'converted_amount_formatted' => number_format($convertedAmount, 2),
                    'target_currency' => $targetCurrency,
                    'exchange_rate' => $exchangeRate,
                    'exchange_rate_timestamp' => $response->getTimestamp(),
                    'converted_at' => now('UTC')->format('Y-m-d H:i:s') . ' UTC+0',
                ],
                'message' => 'Currency conversion successful'
            ], 200);

        } catch (\Firebase\JWT\ExpiredException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Token has expired',
                'error' => 'Token expired'
            ], 401);
        } catch (\Firebase\JWT\SignatureInvalidException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid token',
                'error' => 'Invalid token signature'
            ], 401);
        } catch (\Firebase\JWT\BeforeValidException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Token not valid yet',
                'error' => 'Token not valid yet'
            ], 401);
        } catch (CurrencyApiException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Unable to convert currency',
                'error' => $e->getMessage(),
                'error_code' => $e->getErrorCode(),
                'error_type' => $e->getErrorType(),
            ], 500);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'An error occurred during currency conversion',
                'error' => config('app.debug') ? $e->getMessage() : 'Internal server error'
            ], 500);
        }
    }

    /**
     * Get list of supported currencies
     * 
     * @return \Illuminate\Http\JsonResponse
     */
    public function getSupportedCurrencies()
    {
        try {
            $api = new CurrencyApi();
            $response = $api->getCurrencyList();

            if ($response->isSuccess()) {
                return response()->json([
                    'success' => true,
                    'data' => [
                        'currencies' => $response->getAllCurrencies(),
                        'total' => count($response->getAllCurrencies()),
                        'codes' => $response->getCurrencyCodes(),
                    ],
                    'message' => 'Currency list retrieved successfully'
                ], 200);
            }

            throw new CurrencyApiException('Unable to retrieve currency list');

        } catch (CurrencyApiException $e) {
            Log::error('Failed to get currency list', [
                'error' => $e->getMessage(),
                'error_code' => $e->getErrorCode(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Unable to retrieve currency list',
                'error' => $e->getMessage()
            ], 500);

        } catch (\Exception $e) {
            Log::error('Unexpected error getting currency list', [
                'error' => $e->getMessage(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'An error occurred',
                'error' => config('app.debug') ? $e->getMessage() : 'Internal server error'
            ], 500);
        }
    }

    /**
     * Get current exchange rates
     * 
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     * 
     * Request parameters:
     * - from (required): Source currency code (e.g., USD)
     * - to (required): Target currency code or list (e.g., VND or VND,EUR,JPY)
     */
    public function getExchangeRate(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'from' => 'required|string|size:3',
            'to' => 'required|string',
        ], [
            'from.required' => 'Source currency is required',
            'from.size' => 'Currency code must be 3 characters',
            'to.required' => 'Target currency is required',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid data',
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            $from = strtoupper($request->input('from'));
            $to = strtoupper($request->input('to'));

            // Parse target currencies (can be VND or VND,EUR,JPY)
            $targetCurrencies = array_map('trim', explode(',', $to));

            $api = new CurrencyApi();
            $response = $api->getRates($from, $targetCurrencies);

            if ($response->isSuccess()) {
                return response()->json([
                    'success' => true,
                    'data' => [
                        'source' => $response->getSource(),
                        'rates' => $response->getAllRates(),
                        'timestamp' => $response->getTimestamp(),
                        'datetime' => date('Y-m-d H:i:s', $response->getTimestamp()),
                    ],
                    'message' => 'Exchange rates retrieved successfully'
                ], 200);
            }

            throw new CurrencyApiException('Unable to retrieve exchange rates');

        } catch (CurrencyApiException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Unable to retrieve exchange rates',
                'error' => $e->getMessage(),
                'error_code' => $e->getErrorCode(),
            ], 500);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'An error occurred',
                'error' => config('app.debug') ? $e->getMessage() : 'Internal server error'
            ], 500);
        }
    }
}
