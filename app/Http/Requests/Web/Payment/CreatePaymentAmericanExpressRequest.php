<?php

namespace App\Http\Requests\Web\Payment;

use App\Utils\GatewayKey;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Session;

class CreatePaymentAmericanExpressRequest extends FormRequest
{
    protected $key = GatewayKey::AMEX;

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
                'integer',
                function ($attribute, $value, $fail) {
                    if(strlen($value) > 16){
                        $fail("Data is too long");
                    }
                    if ($value <= 0) {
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
                'min:0',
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
            "{$this->key}_card_number.integer"        => "This field is invalid",
            "{$this->key}_card_expiry_year.required"  => "This field is required",
            "{$this->key}_card_expiry_month.required" => "This field is required",
            "{$this->key}_card_cvv.min"               => "This field is invalid",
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
