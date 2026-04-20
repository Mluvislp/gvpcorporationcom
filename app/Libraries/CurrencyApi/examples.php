<?php

/**
 * Currency API Library Usage Examples
 * 
 * These are practical examples of how to use the library
 * Do not run this file directly, use it as reference only
 */

use App\Libraries\CurrencyApi\CurrencyApi;
use App\Libraries\CurrencyApi\Exceptions\CurrencyApiException;

// ============================================
// EXAMPLE 1: Get Basic Exchange Rates
// ============================================
function example1_basic_rates()
{
    try {
        $api = new CurrencyApi();
        
        // Get VND and EUR rates compared to USD
        $response = $api->getRates('USD', ['VND', 'EUR']);
        
        if ($response->isSuccess()) {
            echo "USD Exchange Rates:\n";
            echo "- 1 USD = " . number_format($response->getRate('VND')) . " VND\n";
            echo "- 1 USD = " . $response->getRate('EUR') . " EUR\n";
        }
        
    } catch (CurrencyApiException $e) {
        echo "Error: " . $e->getMessage() . "\n";
    }
}

// ============================================
// EXAMPLE 2: Convert Currency
// ============================================
function example2_convert_currency()
{
    try {
        $api = new CurrencyApi();
        
        $amountUSD = 100;
        $amountVND = $api->convert($amountUSD, 'USD', 'VND');
        
        echo "{$amountUSD} USD = " . number_format($amountVND) . " VND\n";
        
    } catch (CurrencyApiException $e) {
        echo "Error: " . $e->getMessage() . "\n";
    }
}

// ============================================
// EXAMPLE 3: Using Quick Methods
// ============================================
function example3_quick_methods()
{
    // No need for try-catch, returns null if error
    $rate = CurrencyApi::quickRate('USD', 'VND');
    
    if ($rate !== null) {
        echo "USD/VND Exchange Rate: " . number_format($rate) . "\n";
    } else {
        echo "Unable to get exchange rate\n";
    }
    
    // Quick conversion
    $converted = CurrencyApi::quickConvert(100, 'USD', 'VND');
    
    if ($converted !== null) {
        echo "100 USD = " . number_format($converted) . " VND\n";
    }
}

// ============================================
// EXAMPLE 4: Get Currency List
// ============================================
function example4_currency_list()
{
    try {
        $api = new CurrencyApi();
        $response = $api->getCurrencyList();
        
        if ($response->isSuccess()) {
            // Search for currencies containing "dollar"
            $dollars = $response->search('dollar');
            
            echo "Dollar Currencies:\n";
            foreach ($dollars as $code => $name) {
                echo "- {$code}: {$name}\n";
            }
            
            // Check currency support
            if ($response->hasCurrency('VND')) {
                echo "\nVND is supported: " . $response->getCurrencyName('VND') . "\n";
            }
        }
        
    } catch (CurrencyApiException $e) {
        echo "Error: " . $e->getMessage() . "\n";
    }
}

// ============================================
// EXAMPLE 5: Multi-Currency Product Pricing
// ============================================
function example5_product_pricing()
{
    try {
        $api = new CurrencyApi();
        
        $productPriceUSD = 99.99;
        $currencies = ['VND', 'EUR', 'GBP', 'JPY'];
        
        // Get all rates in one call
        $response = $api->getRates('USD', $currencies);
        
        if ($response->isSuccess()) {
            echo "Product Prices:\n";
            echo sprintf("- %s %.2f\n", 'USD', $productPriceUSD);
            
            foreach ($currencies as $currency) {
                $price = $response->convert($productPriceUSD, $currency);
                if ($price !== null) {
                    echo sprintf("- %s %.2f\n", $currency, $price);
                }
            }
        }
        
    } catch (CurrencyApiException $e) {
        echo "Error: " . $e->getMessage() . "\n";
    }
}

// ============================================
// EXAMPLE 6: Calculate Multi-Currency Order Total
// ============================================
function example6_multi_currency_order()
{
    try {
        $api = new CurrencyApi();
        
        // Cart with items in different currencies
        $cartItems = [
            ['name' => 'Product A', 'price' => 100, 'currency' => 'USD'],
            ['name' => 'Product B', 'price' => 50, 'currency' => 'EUR'],
            ['name' => 'Product C', 'price' => 2000000, 'currency' => 'VND'],
        ];
        
        $totalUSD = 0;
        
        foreach ($cartItems as $item) {
            if ($item['currency'] === 'USD') {
                $priceUSD = $item['price'];
            } else {
                // Convert to USD
                $response = $api->getRates($item['currency'], ['USD']);
                $priceUSD = $response->convert($item['price'], 'USD');
            }
            
            $totalUSD += $priceUSD;
            echo "{$item['name']}: {$item['currency']} {$item['price']} = USD " . number_format($priceUSD, 2) . "\n";
        }
        
        echo "\nTotal: USD " . number_format($totalUSD, 2) . "\n";
        
    } catch (CurrencyApiException $e) {
        echo "Error: " . $e->getMessage() . "\n";
    }
}

// ============================================
// EXAMPLE 7: Cache for Performance Optimization
// ============================================
function example7_with_caching()
{
    // Using Laravel Cache
    $cacheKey = 'exchange_rate_USD_VND';
    $cacheDuration = 3600; // 1 hour
    
    $rate = \Cache::remember($cacheKey, $cacheDuration, function () {
        try {
            $api = new CurrencyApi();
            $response = $api->getRates('USD', ['VND']);
            return $response->getRate('VND');
        } catch (CurrencyApiException $e) {
            \Log::error('Currency API Error: ' . $e->getMessage());
            return null;
        }
    });
    
    if ($rate !== null) {
        echo "Exchange Rate (from cache): 1 USD = " . number_format($rate) . " VND\n";
    } else {
        echo "Unable to get exchange rate\n";
    }
}

// ============================================
// EXAMPLE 8: Detailed Error Handling
// ============================================
function example8_error_handling()
{
    try {
        $api = new CurrencyApi();
        $response = $api->getRates('INVALID', ['VND']);
        
    } catch (CurrencyApiException $e) {
        // Log detailed error
        \Log::error('Currency API Error', [
            'message' => $e->getMessage(),
            'error_code' => $e->getErrorCode(),
            'error_type' => $e->getErrorType(),
            'trace' => $e->getTraceAsString(),
        ]);
        
        // Display user-friendly message
        echo "Sorry, unable to get exchange rates at the moment. Please try again later.\n";
        
        // Or use fallback rate
        $fallbackRate = 23000; // Fallback rate
        echo "Using fallback rate: 1 USD = " . number_format($fallbackRate) . " VND\n";
    }
}

// ============================================
// EXAMPLE 9: Create Helper Function for Controller
// ============================================
function example9_helper_for_controller()
{
    /**
     * Helper function for use in Controller
     */
    if (!function_exists('convert_currency')) {
        function convert_currency($amount, $from, $to, $fallback = null)
        {
            try {
                return CurrencyApi::quickConvert($amount, $from, $to);
            } catch (\Exception $e) {
                \Log::warning("Currency conversion failed: {$from} to {$to}", [
                    'error' => $e->getMessage()
                ]);
                return $fallback;
            }
        }
    }
    
    // Usage in Controller
    $priceUSD = 100;
    $priceVND = convert_currency($priceUSD, 'USD', 'VND', $priceUSD * 23000);
    
    echo "Price: " . number_format($priceVND) . " VND\n";
}

// ============================================
// EXAMPLE 10: Using in Laravel Controller
// ============================================
class ExampleController
{
    public function showProductPrice($productId)
    {
        $product = Product::findOrFail($productId);
        $userCurrency = auth()->user()->preferred_currency ?? 'USD';
        
        try {
            $api = new CurrencyApi();
            
            // Product base price is in USD
            $priceUSD = $product->price;
            
            if ($userCurrency === 'USD') {
                $displayPrice = $priceUSD;
            } else {
                // Convert to user's currency
                $displayPrice = $api->convert($priceUSD, 'USD', $userCurrency);
            }
            
            return view('product.show', [
                'product' => $product,
                'price' => $displayPrice,
                'currency' => $userCurrency,
            ]);
            
        } catch (CurrencyApiException $e) {
            \Log::error('Currency conversion failed', [
                'product_id' => $productId,
                'currency' => $userCurrency,
                'error' => $e->getMessage(),
            ]);
            
            // Fallback: display USD price
            return view('product.show', [
                'product' => $product,
                'price' => $product->price,
                'currency' => 'USD',
                'conversion_error' => true,
            ]);
        }
    }
    
    public function getCurrencyList()
    {
        try {
            $api = new CurrencyApi();
            $response = $api->getCurrencyList();
            
            if ($response->isSuccess()) {
                return response()->json([
                    'success' => true,
                    'currencies' => $response->getAllCurrencies(),
                ]);
            }
            
        } catch (CurrencyApiException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Unable to retrieve currency list',
            ], 500);
        }
    }
}

// ============================================
// RUN EXAMPLES (for demo only)
// ============================================

/*
// Uncomment to run individual examples

echo "=== EXAMPLE 1: Get Basic Exchange Rates ===\n";
example1_basic_rates();

echo "\n=== EXAMPLE 2: Convert Currency ===\n";
example2_convert_currency();

echo "\n=== EXAMPLE 3: Using Quick Methods ===\n";
example3_quick_methods();

echo "\n=== EXAMPLE 4: Get Currency List ===\n";
example4_currency_list();

echo "\n=== EXAMPLE 5: Multi-Currency Product Pricing ===\n";
example5_product_pricing();

echo "\n=== EXAMPLE 6: Calculate Multi-Currency Order Total ===\n";
example6_multi_currency_order();

echo "\n=== EXAMPLE 7: Cache for Performance Optimization ===\n";
example7_with_caching();

echo "\n=== EXAMPLE 8: Detailed Error Handling ===\n";
example8_error_handling();

echo "\n=== EXAMPLE 9: Create Helper Function ===\n";
example9_helper_for_controller();
*/

