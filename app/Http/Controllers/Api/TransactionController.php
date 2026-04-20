<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\BaseController;
use App\Models\GVCGL\GatewayTransaction;
use Illuminate\Http\Request;

class TransactionController extends BaseController
{
    public function get(Request $request){
        $transaction_order = GatewayTransaction::where('transaction_status' , 'Success')
                                               ->where('transaction_type' , 'ApplyVisa')
                                               ->where('transaction_payment_gateway_id' , 2)->get();
        $data_order = $transaction_order->toArray();

        $sqlOrder = "UPDATE visa_order
                    SET transaction_id_tmp = CASE ";
        $sqlIN = '(';
        foreach ($data_order as $val){
            $id = json_decode($val["transaction_response"], true)["id"];
            $sqlOrder.= "WHEN payment_id = ".$val['transaction_order_id']." THEN '".$id."'";

            $sqlIN .= $val['transaction_order_id'] . ',';
        }
        $sqlIN .= ')';
        $sqlOrder .= "END WHERE order_id IN".$sqlIN;

        echo($sqlOrder);
        echo('<br>');
        echo('----------------------');

        $transaction_make_payment = GatewayTransaction::where('transaction_status' , 'Success')
                                                      ->where('transaction_type' , 'MakePayment')
                                                        ->where('transaction_payment_gateway_id' , 2)->get();
        $data_make_payment = $transaction_make_payment->toArray();

        $sqlPayment = "UPDATE visa_payment
                    SET transaction_id_tmp = CASE ";
        $sqlINPayment = '(';
        foreach ($data_make_payment as $val){
            $id = json_decode($val["transaction_response"], true)["id"];
            $sqlPayment.= "WHEN payment_id = ".$val['transaction_order_id']." THEN '".$id."'";

            $sqlINPayment .= $val['transaction_order_id'] . ',';
        }
        $sqlINPayment .= ')';
        $sqlPayment .= "END WHERE payment_id IN".$sqlINPayment;
        echo($sqlPayment);
    }
}
