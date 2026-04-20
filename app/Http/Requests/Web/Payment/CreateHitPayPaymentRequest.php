<?php

namespace App\Http\Requests\Web\Payment;

use App\Utils\GatewayKey;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Session;

class CreateHitPayPaymentRequest extends FormRequest
{
    protected $key = GatewayKey::HITPAY;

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
            "card_first_name" => [
                'required',
            ],
            "card_last_name" => [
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
            "_gl" => [
                'nullable',
            ],
        ];
    }
    public function messages()
    {
        return [
            "gvctoken.required"                 => "This field is required",
            "card_first_name.required"       => "This field is required",
            "card_last_name.required"        => "This field is required",
        ];
    }
    protected function failedValidation(\Illuminate\Contracts\Validation\Validator $validator)
    {
        Session::flash("{$this->key}_gateway_key", $this->key);
    }
}
