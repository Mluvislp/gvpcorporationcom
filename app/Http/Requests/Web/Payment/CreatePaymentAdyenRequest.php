<?php

namespace App\Http\Requests\Web\Payment;

use App\Utils\GatewayKey;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Session;

class CreatePaymentAdyenRequest extends FormRequest
{
    protected $key = GatewayKey::ADYEN;

    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            "token" => [
                'required',
            ],
            "card_first_name" => [
                'required',
            ],
            "card_last_name" => [
                'required',
            ],
            "card_name" => [
                'required',
            ],
            "card_type" => [
                'nullable',
            ],
            "checkoutAttemptId" => [
                'required',
            ],
            "encryptedCardNumber" => [
                'required',
            ],
            "encryptedExpiryMonth" => [
                'required',
            ],
            "encryptedExpiryYear" => [
                'required',
            ],
            "encryptedSecurityCode" => [
                'required',
            ],
            "type" => [
                'required',
            ],
            "country_code" => [
                'nullable',
            ],
            "country_name" => [
                'nullable',
            ],
            "address" => [
                'nullable',
            ],
            "city" => [
                'nullable',
            ],
            "state" => [
                'nullable',
            ],
            "zipcode" => [
                'nullable',
            ],
            "acceptHeader" => [
                'nullable',
            ],
            "screenWidth" => [
                'nullable',
            ],
            "screenHeight" => [
                'nullable',
            ],
            "javaEnabled" => [
                'nullable',
            ],
            "timeZoneOffset" => [
                'nullable',
            ],
            "userAgent" => [
                'nullable',
            ],
            "language" => [
                'nullable',
            ],
            "colorDepth" => [
                'nullable',
            ],
        ];
    }
    public function messages()
    {
        return [
            "token.required"                 => "This field is required",
            "card_first_name.required"       => "This field is required",
            "checkoutAttemptId.required"     => "This field is required",
            "encryptedCardNumber.required"   => "This field is required",
            "encryptedExpiryMonth.required"  => "This field is required",
            "encryptedExpiryYear.required"   => "This field is required",
            "encryptedSecurityCode.required" => "This field is required",
            "type.required"                  => "This field is required",
        ];
    }
    protected function failedValidation(\Illuminate\Contracts\Validation\Validator $validator)
    {
        Session::flash("{$this->key}_gateway_key", $this->key);
    }
}
