<?php
namespace App\Libraries\Airwallex;
use App\Libraries\Airwallex\RestApi;

/**
 * @property RestApi airwallexApi
 */
class AirwallexApi
{
    public function __construct($siteId, $connectedAccountId = null)
    {
        $this->airwallexApi = new RestApi($siteId, $connectedAccountId);
    }

    /* https://www.airwallex.com/docs/api?v=2022-12-13#/Payment_Acceptance/Payment_Intents/_api_v1_pa_payment_intents_create/post */
    public function createPaymentIntent($params = null){
        return $this->airwallexApi->post('/pa/payment_intents/create', $params);
    }

    /* https://www.airwallex.com/docs/api?v=2022-12-13#/Payment_Acceptance/Payment_Intents/_api_v1_pa_payment_intents__id_/get */
    public function retrievePaymentIntent($id){
        return $this->airwallexApi->get('/pa/payment_intents/'.$id);
    }

}
