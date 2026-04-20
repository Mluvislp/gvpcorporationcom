<?php

namespace App\Http\Requests\Web\Payment;

use App\Utils\GatewayKey;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Session;

class CreatePaymentPayPalCheckout extends FormRequest
{
    protected $key = GatewayKey::PAYPAL_CHECKOUT;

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
            ]
        ];
    }
    public function messages()
    {
        return [
            "gvctoken.required" => "This field is required"
        ];
    }
    protected function failedValidation(\Illuminate\Contracts\Validation\Validator $validator)
    {
        Session::flash("{$this->key}_gateway_key", $this->key);
    }
}
