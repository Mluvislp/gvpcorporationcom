<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\BaseController;
use App\Services\CountryService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class CountryController extends BaseController
{
    private $countryService;

    public function __construct(CountryService $countryService)
    {
        $this->countryService    = $countryService;
    }

    public function getState(Request $request){
        $validator = Validator::make($request->all(), [
            'country_code'                 => 'required',
        ]);

        if ($validator->fails()) {
            return $this->sendError('Country code can not be empty');
        }

        $country_code = $request->input('country_code');
        $state = $this->countryService->getStateListByCountryCode($country_code);
        $stateCombo = $this->countryService->getComboCountryOrState($state , 'state_code', 'state_name');

        return $this->sendResponse($stateCombo);
    }
}
