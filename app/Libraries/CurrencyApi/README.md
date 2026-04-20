# Currency API Library - User Guide

A PHP library for working with Currency Layer API in a simple and clear way.

## 📦 Installation

### Configure API Key

Add API key to `.env` file:

```env
API_KEY_CURRENCY=your_api_key_here
```

## 🚀 Usage

### 1. Simple Initialization

```php
use App\Libraries\CurrencyApi\CurrencyApi;

// Automatically get API key from config
$api = new CurrencyApi();

// Or use factory method
$api = CurrencyApi::make();
```

### 2. Get Exchange Rates

#### Get One or Multiple Rates

```php
// Get VND and EUR rates compared to USD
$response = $api->getRates('USD', ['VND', 'EUR']);

if ($response->isSuccess()) {
    // Get VND rate
    $vndRate = $response->getRate('VND'); // 22275
    
    // Get EUR rate
    $eurRate = $response->getRate('EUR'); // 0.894402
    
    // Get all rates
    $allRates = $response->getAllRates();
    // ['VND' => 22275, 'EUR' => 0.894402]
}
```

#### Get All Rates

```php
// Don't pass currencies parameter to get all
$response = $api->getRates('USD');
$allRates = $response->getAllRates();
```

### 3. Convert Currency

#### Method 1: Using Response Object

```php
$response = $api->getRates('USD', ['VND']);
$convertedAmount = $response->convert(100, 'VND');
echo $convertedAmount; // 2227500
```

#### Method 2: Using Convert Method

```php
// Convert 100 USD to VND
$amount = $api->convert(100, 'USD', 'VND');
echo $amount; // 2227500
```

#### Method 3: Using Static Method (Quick)

```php
// Quick call, no need to initialize object
$amount = CurrencyApi::quickConvert(100, 'USD', 'VND');
echo $amount; // 2227500 or null if error
```

### 4. Get Currency List

```php
$response = $api->getCurrencyList();

if ($response->isSuccess()) {
    // Get all currencies
    $currencies = $response->getAllCurrencies();
    // ['USD' => 'United States Dollar', 'VND' => 'Vietnamese Dong', ...]
    
    // Get name of a currency
    $name = $response->getCurrencyName('VND');
    echo $name; // Vietnamese Dong
    
    // Check if currency exists
    if ($response->hasCurrency('VND')) {
        echo 'VND is supported';
    }
    
    // Get list of currency codes
    $codes = $response->getCurrencyCodes();
    // ['USD', 'VND', 'EUR', ...]
    
    // Search currencies
    $results = $response->search('dollar');
    // ['USD' => 'United States Dollar', 'AUD' => 'Australian Dollar', ...]
}
```

### 5. Check if Currency is Supported

```php
if ($api->isSupported('VND')) {
    echo 'VND is supported';
} else {
    echo 'VND is not supported';
}
```

### 6. Using Static Methods (Quick Methods)

For quick calls without initializing object:

```php
// Get rate quickly
$rate = CurrencyApi::quickRate('USD', 'VND');
echo $rate; // 22275 or null if error

// Convert quickly
$amount = CurrencyApi::quickConvert(100, 'USD', 'VND');
echo $amount; // 2227500 or null if error
```

## 🎯 Practical Examples

### Example 1: Display Product Price in Multiple Currencies

```php
use App\Libraries\CurrencyApi\CurrencyApi;

try {
    $api = new CurrencyApi();
    $priceUSD = 100; // Base price in USD
    
    // Get rates for currencies to display
    $response = $api->getRates('USD', ['VND', 'EUR', 'JPY']);
    
    if ($response->isSuccess()) {
        echo "Product Prices:\n";
        echo "- USD: $" . $priceUSD . "\n";
        echo "- VND: " . number_format($response->convert($priceUSD, 'VND')) . " ₫\n";
        echo "- EUR: €" . $response->convert($priceUSD, 'EUR') . "\n";
        echo "- JPY: ¥" . $response->convert($priceUSD, 'JPY') . "\n";
    }
} catch (\App\Libraries\CurrencyApi\Exceptions\CurrencyApiException $e) {
    echo "Error: " . $e->getMessage();
}
```

### Example 2: Calculate Order Total with Multiple Currencies

```php
use App\Libraries\CurrencyApi\CurrencyApi;

$items = [
    ['price' => 100, 'currency' => 'USD'],
    ['price' => 50, 'currency' => 'EUR'],
    ['price' => 5000, 'currency' => 'JPY'],
];

try {
    $api = new CurrencyApi();
    $totalUSD = 0;
    
    foreach ($items as $item) {
        if ($item['currency'] === 'USD') {
            $totalUSD += $item['price'];
        } else {
            // Convert to USD
            $response = $api->getRates($item['currency'], ['USD']);
            $totalUSD += $response->convert($item['price'], 'USD');
        }
    }
    
    echo "Total Value: $" . number_format($totalUSD, 2);
} catch (\App\Libraries\CurrencyApi\Exceptions\CurrencyApiException $e) {
    echo "Error: " . $e->getMessage();
}
```

### Example 3: Cache Rates to Reduce API Calls

```php
use App\Libraries\CurrencyApi\CurrencyApi;
use Illuminate\Support\Facades\Cache;

function getExchangeRate($from, $to) {
    $cacheKey = "exchange_rate_{$from}_{$to}";
    
    // Cache for 1 hour
    return Cache::remember($cacheKey, 3600, function () use ($from, $to) {
        try {
            return CurrencyApi::quickRate($from, $to);
        } catch (\Exception $e) {
            \Log::error("Error getting exchange rate: " . $e->getMessage());
            return null;
        }
    });
}

// Usage
$rate = getExchangeRate('USD', 'VND');
if ($rate !== null) {
    echo "USD/VND Exchange Rate: " . $rate;
}
```

## ⚠️ Error Handling

The library uses `CurrencyApiException` for error handling:

```php
use App\Libraries\CurrencyApi\CurrencyApi;
use App\Libraries\CurrencyApi\Exceptions\CurrencyApiException;

try {
    $api = new CurrencyApi();
    $response = $api->getRates('USD', ['VND']);
    
} catch (CurrencyApiException $e) {
    echo "Error: " . $e->getMessage();
    echo "Error Code: " . $e->getErrorCode();
    echo "Error Type: " . $e->getErrorType();
    
    // Log error
    \Log::error('Currency API Error', [
        'message' => $e->getMessage(),
        'code' => $e->getErrorCode(),
        'type' => $e->getErrorType(),
    ]);
}
```

## 🔧 Advanced Customization

### Customize Timeout and HTTPS

```php
// API key, timeout 30s, use HTTPS
$api = new CurrencyApi('your_api_key', 30, true);

// Or use HTTP (not recommended)
$api = new CurrencyApi(null, 10, false);
```

## 📊 Response Objects

### CurrencyRateResponse

```php
$response->isSuccess();              // bool: Check if successful
$response->getSource();              // string: Source currency code
$response->getTimestamp();           // int: Unix timestamp
$response->getAllRates();            // array: All exchange rates
$response->getRate('VND');           // float|null: Rate for VND
$response->convert(100, 'VND');      // float|null: Convert 100 to VND
$response->getTerms();               // string|null: Terms URL
$response->getPrivacy();             // string|null: Privacy URL
$response->toArray();                // array: Convert to array
```

### CurrencyListResponse

```php
$response->isSuccess();              // bool: Check if successful
$response->getAllCurrencies();       // array: All currencies
$response->getCurrencyName('VND');   // string|null: Currency name
$response->hasCurrency('VND');       // bool: Check if exists
$response->getCurrencyCodes();       // array: List of currency codes
$response->search('dollar');         // array: Search currencies
$response->getTerms();               // string|null: Terms URL
$response->getPrivacy();             // string|null: Privacy URL
$response->toArray();                // array: Convert to array
```

## 📝 Notes

1. **API Key**: Ensure `API_KEY_CURRENCY` is configured in `.env` file
2. **Rate Limiting**: Free plan of Currency Layer has API call limits
3. **Cache**: Should cache results to reduce API calls
4. **Error Handling**: Always use try-catch for error handling
5. **HTTPS**: Should use HTTPS (default) for security

## 🆚 Comparison with Old Version

### Old Version
```php
$result = CurrencyApi::getCurrencyData('USD', ['VND']);
$rate = $result['quotes']['USDVND'] ?? null; // Hard to read
```

### New Version
```php
$response = $api->getRates('USD', ['VND']);
$rate = $response->getRate('VND'); // Clear and easy to read
```

## 📚 API Documentation

Details about Currency Layer API: https://currencylayer.com/documentation

## 🐛 Report Issues

If you encounter issues, please check:
1. Is API key correct
2. Internet connection
3. Log file for detailed errors

## 📄 License

MIT License

