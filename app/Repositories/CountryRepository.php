<?php

    namespace App\Repositories;

    use App\Models\General\Country;
    use App\Models\General\State;

    class CountryRepository{

        public function getCountryNameGeneralByCode ($country_code){
            $country_name = Country::select('country_name')->where('country_iso_alpha2', $country_code)->first();
            if($country_name){
                return $country_name->country_name;
            }
            return '';
        }

        public function getAllCountryGeneral (){
            $allCountries = [];
            $listCountry = Country::where('country_active', '=', 'Y')->whereNotIn('country_iso_alpha2', config('generate.hidden_country'))->get();

            if(sizeof($listCountry->toArray())>0){
                $allCountries = $listCountry;
            }

            return $allCountries;
        }

        public function getStateListByCountryCode($country_code){
            $listStates = [];

            $getState =  State::where('state_country_code', $country_code)->orderBy('state_name')->get();

            if($getState){
                $listStates = $getState;
            }

            return $listStates;
        }
    }
