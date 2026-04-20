<?php

namespace App\Services\Payment\PaymentGateway;

use App\Repositories\CountryRepository;
use App\Repositories\PaymentGateway\GatewayTransactionRepository;
use App\Utils\GatewayKey;
use Illuminate\Support\Facades\Session;

class GatewayTransactionService
{

    private $countryRepository;
    private $gatewayTransactionRepository;

    public function __construct(GatewayTransactionRepository $gatewayTransactionRepository, CountryRepository $countryRepository)
    {
        $this->gatewayTransactionRepository = $gatewayTransactionRepository;
        $this->countryRepository = $countryRepository;
    }

    public function findFirstTransaction($condition){
        return $this->gatewayTransactionRepository->findFirstTransaction($condition);
    }

    public function updateTransaction($condition, $data){
        return $this->gatewayTransactionRepository->updateTransaction($condition, $data);
    }

    public function updateFailTransaction($old_transaction, $find_condition, $message)
    {
        $dataInput = [
            'transaction_fail_reason' => $old_transaction->transaction_fail_reason . $message,
            'transaction_fail_count'  => $old_transaction->transaction_fail_count + 1,
        ];

        if ($old_transaction->transaction_status !== "Success") {
            $dataInput['transaction_status'] = 'Fail';
        }

        return $this->gatewayTransactionRepository->updateTransaction($find_condition, $dataInput);
    }

    public function createGatewayTransaction($data, $reference_id)
    {
        $findCondition = [
            'transaction_site_id'  => $data['site_id'],
            'transaction_order_id' => $data['order_id'],
            'transaction_type'     => $data['type_payment'],
        ];

        $checkExistTransaction = $this->gatewayTransactionRepository->findFirstTransaction($findCondition);

        if (!$checkExistTransaction) {
            $input = [
                'transaction_site_id'              => $data['site_id'],
                'transaction_order_id'             => $data['order_id'],
                'transaction_reference'            => $reference_id,
                'transaction_amount'               => $data['total'],
                'transaction_currency'             => config('gateway.currency.default'),
                'transaction_payment_gateway_id'   => $data['payment_gateway_id'],
                'transaction_payment_gateway_name' => $data['payment_gateway_name'],
                'transaction_type'                 => $data['type_payment'],
                'transaction_insert_date'          => time(),
                'transaction_pay_date'             => existAndNotEmpty($data,'transaction_pay_date') ? $data['transaction_pay_date'] : null,
                'transaction_ipaddress'            => $data['ip'],
                'transaction_response'             => existAndNotEmpty($data,'transaction_response') ? $data['transaction_response'] : null,
                'transaction_fail_reason'          => null,
                'transaction_fail_count'           => 0,
                'transaction_status'               => existAndNotEmpty($data,'transaction_status') ? $data['transaction_status'] : "Pending",
            ];

            return $this->gatewayTransactionRepository->createTransaction($input);
        }

        $input = [
            'transaction_reference'            => $reference_id,
            'transaction_amount'               => $data['total'],
            'transaction_currency'             => config('gateway.currency.default'),
            'transaction_payment_gateway_id'   => $data['payment_gateway_id'],
            'transaction_payment_gateway_name' => $data['payment_gateway_name'],
            'transaction_status'               => existAndNotEmpty($data,'transaction_status') ? $data['transaction_status'] : "Pending",
        ];

        return $this->gatewayTransactionRepository->updateTransaction($findCondition, $input);
    }

    public function updateGatewayTransactionReferenceID($old_reference_id, $new_reference_id)
    {
        $findCondition = [
            'transaction_reference'  => $old_reference_id
        ];

        $input = [
            'transaction_reference'   => $new_reference_id,
        ];

        return $this->gatewayTransactionRepository->updateTransaction($findCondition, $input);
    }
}
