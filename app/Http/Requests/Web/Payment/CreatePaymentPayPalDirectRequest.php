<?php

namespace App\Http\Requests\Web\Payment;

use App\Utils\GatewayKey;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Session;

class CreatePaymentPayPalDirectRequest extends FormRequest
{
    protected $key = GatewayKey::PAYPAL_DIRECT;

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
            "gvctoken" => [
                'required',
            ],
            "{$this->key}_card_number" => [
                'required',
                'numeric',
                function ($attribute, $value, $fail) {
                    $digitsOnly = preg_replace('/\D/', '', $value);
                    $length = strlen($digitsOnly);
                    if ($length < 13 || $length > 19) {
                        $fail("Card number must be between 13 and 19 digits.");
                    }
                    if ($digitsOnly <= 0) {
                        $fail("This field is invalid");
                    }
                },
             ],
            "{$this->key}_card_expiry_year" => [
                'required',
                function ($attribute, $value, $fail) {
                    if ($value <= 0) {
                        $fail("This field is invalid");
                    }
                },
             ],
            "{$this->key}_card_expiry_month" => [
                'required',
                function ($attribute, $value, $fail) {
                    if ($value <= 0) {
                        $fail("This field is invalid");
                    }
                },
             ],
            "{$this->key}_card_cvv" => [
                'required',
                function ($attribute, $value, $fail) {
                    if (!is_numeric($value) || $value < 0) {
                        $fail("This field is invalid");
                    }
                },
             ],
             "{$this->key}_card_first_name" => [
                 'required',
             ],
             "{$this->key}_card_last_name" => [
                 'required',
             ],
             "{$this->key}_country" => [
                 'required',
             ],
             "{$this->key}_address" => [
                'required',
             ],
             "{$this->key}_city" => [
                'required',
             ],
             "{$this->key}_state" => [
                'required',
             ],
             "{$this->key}_zipcode" => [
                'required',
             ],
        ];
    }
    public function messages()
    {
        return [
            "gvctoken.required"                       => "This field is required",
            "{$this->key}_card_number.required"       => "This field is required",
            "{$this->key}_card_number.*"              => "This field is invalid",
            "{$this->key}_card_expiry_year.required"  => "This field is required",
            "{$this->key}_card_expiry_month.required" => "This field is required",
            "{$this->key}_card_cvv.required"          => "This field is required",
            "{$this->key}_card_first_name.required"   => "This field is required",
            "{$this->key}_card_last_name.required"    => "This field is required",
            "{$this->key}_country.required"           => "This field is required",
            "{$this->key}_address.required"           => "This field is required",
            "{$this->key}_city.required"              => "This field is required",
            "{$this->key}_state.required"             => "This field is required",
            "{$this->key}_zipcode.required"           => "This field is required",
        ];
    }
    protected function failedValidation(\Illuminate\Contracts\Validation\Validator $validator)
    {
        Session::flash("{$this->key}_gateway_key", $this->key);
    }
}
