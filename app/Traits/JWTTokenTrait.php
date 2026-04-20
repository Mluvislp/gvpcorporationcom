<?php

namespace App\Traits;

use Firebase\JWT\JWT;
use Firebase\JWT\Key;

trait JWTTokenTrait
{
    public function decode($token)
    {
        $secretKey   = config('paymentjwt.app_key');
        $alg         = config('paymentjwt.encoded_alg');
        JWT::$leeway = 60;
        $decodeValue    = JWT::decode($token, new Key($secretKey, $alg));

        return json_decode(json_encode($decodeValue), true);
    }

    public function encodeData($general_order_data, $method, $pay_msg, $payment_status, $payment_data = [])
    {
        $localAppID     = config('paymentjwt.local_app_id');
        $localSecretKey = config('paymentjwt.local_app_key');
        $alg            = config('paymentjwt.encoded_alg');
        $token = [
            "iss"            => config('app.url'),
            'data'           => $general_order_data['data'],
            'method'         => $method,
            'pay_msg'        => [
                'type'    => $pay_msg['type'],
                'cancel'  => $pay_msg['cancel'],
                'message' => $pay_msg['message'],
            ],
            "payment_status" => $payment_status,
            'payment_data'   => $payment_data,
            'total'          => $general_order_data['total'],
            'order_id'       => $general_order_data['order_id'],
            'f_order_id'     => $general_order_data['f_order_id'],
            "iat"            => time(),
            "nbf"            => time(),
            "exp"            => time() + 60 * 60 * 24
        ];

        return JWT::encode($token, $localSecretKey, $alg, $localAppID);
    }

    public function encodeDataWithoutKeyData($general_order_data, $method, $pay_msg, $payment_status, $payment_data = [])
    {
        $localAppID     = config('paymentjwt.local_app_id');
        $localSecretKey = config('paymentjwt.local_app_key');
        $alg            = config('paymentjwt.encoded_alg');
        $token = [
            "iss"            => config('app.url'),
            'method'         => $method,
            'pay_msg'        => [
                'type'    => $pay_msg['type'],
                'cancel'  => $pay_msg['cancel'],
                'message' => $pay_msg['message'],
            ],
            "payment_status" => $payment_status,
            'payment_data'   => $payment_data,
            'total'          => $general_order_data['total'],
            'order_id'       => $general_order_data['order_id'],
            'f_order_id'     => $general_order_data['f_order_id'],
            "iat"            => time(),
            "nbf"            => time(),
            "exp"            => time() + 60 * 60 * 24
        ];

        return JWT::encode($token, $localSecretKey, $alg, $localAppID);
    }


    public function encode($data){
        $localAppID     = config('paymentjwt.local_app_id');
        $localSecretKey = config('paymentjwt.local_app_key');
        $alg            = config('paymentjwt.encoded_alg');

        return JWT::encode($data, $localSecretKey, $alg, $localAppID);
    }
}
