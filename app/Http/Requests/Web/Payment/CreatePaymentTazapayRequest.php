<?php

namespace App\Http\Requests\Web\Payment;

use Illuminate\Foundation\Http\FormRequest;
use App\Utils\GatewayKey;
use Illuminate\Support\Facades\Session;

class CreatePaymentTazapayRequest extends FormRequest
{
    protected $key = GatewayKey::TAZAPAY;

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
        ];
    }
    public function messages()
    {
        return [
            "token.required" => "This field is required",
        ];
    }
    protected function failedValidation(\Illuminate\Contracts\Validation\Validator $validator)
    {
        Session::flash("{$this->key}_gateway_key", $this->key);
    }
}
