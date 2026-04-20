<?php

    namespace App\Services;

    use App\Repositories\CountryRepository;

    class CountryService{
        protected $countryRepository;

        public function __construct (CountryRepository $countryRepository){
            $this->countryRepository = $countryRepository;
        }

        public function getAllCountryGeneral (){
            return $this->countryRepository->getAllCountryGeneral();
        }

        function getComboCountryOrState($model, $key, $name, $selected = '')
        {
            $output = '';

            foreach ($model as $val) {
                $choose = '';

                if (!empty($selected) && $selected == $val->$key) {
                    $choose = 'selected';
                }

                $output .= "<option " . $choose . " value='" . $val->$key . "'>" . $val->$name . "</option>";
            }
            return $output;
        }

        public function getStateListByCountryCode($country_code){
            return $this->countryRepository->getStateListByCountryCode($country_code);
        }
    }
