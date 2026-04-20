<?php

namespace App\Repositories;

use App\Libraries\Salesforce\ApiIntegration;

require_once __DIR__ . '/../Libraries/Salesforce/loader.php';

class ApiIntegrationRepo
{
    protected $apiIntegration;

    public function __construct()
    {
        $this->apiIntegration = new ApiIntegration();
    }

    /* Handling Account Event */
    public function insertAccountOrder($params = null){
        return $this->apiIntegration->post('/create-account-order', $params);
    }

    /* Handling Opp Event */
    public function insertOpportunity($params = null){
        return $this->apiIntegration->post('/opportunity/create-or-update/order', $params);
    }

    /* Handling Payment Event */
    public function insertPayment($params = null){
        return $this->apiIntegration->post('/event/payment/insert', $params);
    }

    /* Handling Case Event */
    public function insertCasePayment($params = null){
        return $this->apiIntegration->post('/event/case/payment', $params);
    }
    public function createCaseContactUs($params = null){
        return $this->apiIntegration->post('/event/case/contact-us', $params);
    }
    public function createCaseCheckStatus($params = null){
        return $this->apiIntegration->post('/event/case/check-status', $params);
    }

    /* Handling Check Salesforce Token */
    public function checkSalesforceToken($params = null){
        return $this->apiIntegration->post('/sftoken', $params);
    }

}
