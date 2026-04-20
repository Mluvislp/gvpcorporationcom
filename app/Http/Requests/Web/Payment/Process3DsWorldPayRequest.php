<?php

namespace App\Http\Requests\Web\Payment;

use App\Utils\GatewayKey;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Session;

class Process3DsWorldPayRequest extends FormRequest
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

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            "session_id" => [
                'required',
            ],
        ];
    }

    public function messages()
    {
        return [
                "session_id.required" => "This field is required",
            ];
    }
protected function failedValidation(\Illuminate\Contracts\Validation\Validator $validator)
    {
        Session::flash("{$this->key}_gateway_key", $this->key);
    }
}
