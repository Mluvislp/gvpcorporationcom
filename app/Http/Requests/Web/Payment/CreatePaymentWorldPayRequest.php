<?php

namespace App\Http\Requests\Web\Payment;

use App\Utils\GatewayKey;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Session;

class CreatePaymentWorldPayRequest extends FormRequest
{
    protected $key = GatewayKey::WORLDPAY_CARD;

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
            "session_href" => [
                'required',
            ],
            "card_name" => [
                'required',
            ],
            "card_first_name" => [
                'required',
            ],
            "card_last_name" => [
                'required',
            ],
            "country" => [
                'required',
            ],
            "country_name" => [
                'required',
            ],
            "address" => [
                'required',
            ],
            "city" => [
                'required',
            ],
            "state" => [
                'required',
            ],
            "zipcode" => [
                'required',
            ],
        ];
    }
    
    public function messages()
    {
        return [
            "session_href.required"       => "This field is required",
            "card_name.required"          => "This field is required",
            "card_first_name.required"    => "This field is required",
            "card_last_name.required"    => "This field is required",
            "country.required"            => "This field is required",
            "country_name.required"      => "This field is required",
            "address.required"            => "This field is required",
            "city.required"               => "This field is required",
            "state.required"              => "This field is required",
            "zipcode.required"            => "This field is required",
        ];
    }
    
    protected function failedValidation(\Illuminate\Contracts\Validation\Validator $validator)
    {
        Session::flash("{$this->key}_gateway_key", $this->key);
    }
}

