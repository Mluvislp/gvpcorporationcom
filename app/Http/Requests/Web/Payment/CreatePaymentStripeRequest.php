<?php

namespace App\Http\Requests\Web\Payment;

use App\Utils\GatewayKey;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Session;

class CreatePaymentStripeRequest extends FormRequest
{
    protected $key = GatewayKey::STRIPE;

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
            "payment_method_id" => [
                'required',
            ],
            "card_first_name" => [
                'required',
            ],
            "card_last_name" => [
                'required',
            ],
            "card_last_number" => [
                'required',
            ],
            "card_type"=>[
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
            "gvctoken.required"          => "This field is required",
            "payment_method_id.required" => "This field is required",
            "card_first_name.required"   => "This field is required",
            "card_last_name.required"    => "This field is required",
            "country.required"           => "This field is required",
            "country_name.required"      => "This field is required",
            "address.required"           => "This field is required",
            "city.required"              => "This field is required",
            "state.required"             => "This field is required",
            "zipcode.required"           => "This field is required",
            "card_last_number.required"  => "This field is required",
            "card_type.required"         => "This field is required",
        ];
    }
    protected function failedValidation(\Illuminate\Contracts\Validation\Validator $validator)
    {
        Session::flash("{$this->key}_gateway_key", $this->key);
    }
}
