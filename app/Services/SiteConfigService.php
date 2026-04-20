<?php

namespace App\Services;

use App\Models\VietNamVisaCorp\VisaContactInformation;
use App\Models\VietNamVisaCorp\VisaSiteContactInformation;
use App\Models\VisaCorp\ContactInformation;
use App\Models\VisaCorp\SiteContactInformation;
use App\Repositories\PaymentGateway\SiteConfigRepository;
use App\Traits\DateTimeTrait;
use Carbon\Carbon;

class SiteConfigService
{
    use DateTimeTrait;

    private $siteConfigRepository;

    public function __construct(SiteConfigRepository $siteConfigRepository)
    {
        $this->siteConfigRepository = $siteConfigRepository;
    }

    public function getTimeZoneConfig($site_id){
        $config = $this->siteConfigRepository->getConfigBySiteId($site_id);

        if(!$config) return false;

        return $config->config_local_gmt;
    }

    public function getSiteConfig($site_id, $type)
    {
        $conditions = [];
        $config = $this->siteConfigRepository->getConfigBySiteId($site_id, $conditions);

        if (!$config) {
            return [
                'status' => false
            ];
        }

        $dateTimeLocal = $this->formatTimeZone($config->config_local_gmt, $config->config_local_gmt_location);

        $imageDecode             = json_decode($config->config_image, true);
        $configInformationDecode = json_decode($config->config_information, true);
        $colorCodeDecode         = json_decode($config->config_color_code, true);

        if (empty($imageDecode) || empty($colorCodeDecode) || empty($configInformationDecode)) {
            return [
                'status' => false
            ];
        }

        switch ($type){
            case config('generate.type_payment.apply') :
                $titleBilling         = existAndNotEmpty($configInformationDecode['apply'], 'title_billing') ? $configInformationDecode['apply']['title_billing'] : '';
                $tagTitle             = existAndNotEmpty($configInformationDecode['apply'], 'tag_title') ? $configInformationDecode['apply']['tag_title'] : '';
                $tagMetaKeyWords      = existAndNotEmpty($configInformationDecode['apply'], 'tag_meta_keywords') ? $configInformationDecode['apply']['tag_meta_keywords'] : '';
                $tagTitleDescriptions = existAndNotEmpty($configInformationDecode['apply'], 'tag_meta_descriptions') ? $configInformationDecode['apply']['tag_meta_descriptions'] : '';
                $supportContent       = existAndNotEmpty($configInformationDecode['make_payment'], 'support_content') ? $configInformationDecode['make_payment']['support_content'] : '';
                $labelText            = [
                    'number_of_visa'          => existAndNotEmpty($configInformationDecode, 'label') && existAndNotEmpty($configInformationDecode['label'], 'number_of_visa') ? $configInformationDecode['label']['number_of_visa'] : '',
                    'type_of_visa'            => existAndNotEmpty($configInformationDecode, 'label') && existAndNotEmpty($configInformationDecode['label'], 'type_of_visa') ? $configInformationDecode['label']['type_of_visa'] : '',
                    'transportation_method'   => existAndNotEmpty($configInformationDecode, 'label') && existAndNotEmpty($configInformationDecode['label'], 'transportation_method') ? $configInformationDecode['label']['transportation_method'] : '',
                    'port_of_arrival'         => existAndNotEmpty($configInformationDecode, 'label') && existAndNotEmpty($configInformationDecode['label'], 'port_of_arrival') ? $configInformationDecode['label']['port_of_arrival'] : '',
                    'visa_service_fees'       => existAndNotEmpty($configInformationDecode, 'label') && existAndNotEmpty($configInformationDecode['label'], 'visa_service_fees') ? $configInformationDecode['label']['visa_service_fees'] : '',
                    'total_visa_services_fee' => existAndNotEmpty($configInformationDecode, 'label') && existAndNotEmpty($configInformationDecode['label'], 'total_visa_services_fee') ? $configInformationDecode['label']['total_visa_services_fee'] : '',
                    'total_service_fees'      => existAndNotEmpty($configInformationDecode, 'label') && existAndNotEmpty($configInformationDecode['label'], 'total_service_fees') ? $configInformationDecode['label']['total_service_fees'] : '',
                    'government_admin_fee'    => existAndNotEmpty($configInformationDecode, 'label') && existAndNotEmpty($configInformationDecode['label'], 'government_admin_fee') ? $configInformationDecode['label']['government_admin_fee'] : '',
                    'purpose_of_visit'        => existAndNotEmpty($configInformationDecode, 'label') && existAndNotEmpty($configInformationDecode['label'], 'purpose_of_visit') ? $configInformationDecode['label']['purpose_of_visit'] : ''
                ];
                $tooltipText            = [
                    'number_of_visa'        => existAndNotEmpty($configInformationDecode, 'tooltip') && existAndNotEmpty($configInformationDecode['tooltip'], 'number_of_visa') ? $configInformationDecode['tooltip']['number_of_visa'] : '',
                    'type_of_visa'          => existAndNotEmpty($configInformationDecode, 'tooltip') && existAndNotEmpty($configInformationDecode['tooltip'], 'type_of_visa') ? $configInformationDecode['tooltip']['type_of_visa'] : '',
                    'transportation_method' => existAndNotEmpty($configInformationDecode, 'tooltip') && existAndNotEmpty($configInformationDecode['tooltip'], 'transportation_method') ? $configInformationDecode['tooltip']['transportation_method'] : '',
                    'port_of_arrival'       => existAndNotEmpty($configInformationDecode, 'tooltip') && existAndNotEmpty($configInformationDecode['tooltip'], 'port_of_arrival') ? $configInformationDecode['tooltip']['port_of_arrival'] : '',
                    'processing_time'       => existAndNotEmpty($configInformationDecode, 'tooltip') && existAndNotEmpty($configInformationDecode['tooltip'], 'processing_time') ? $configInformationDecode['tooltip']['processing_time'] : '',
                    'government_admin_fee'  => existAndNotEmpty($configInformationDecode, 'tooltip') && existAndNotEmpty($configInformationDecode['tooltip'], 'government_admin_fee') ? $configInformationDecode['tooltip']['government_admin_fee'] : '',
                    'covid_insurance'       => existAndNotEmpty($configInformationDecode, 'tooltip') && existAndNotEmpty($configInformationDecode['tooltip'], 'covid_insurance') ? $configInformationDecode['tooltip']['covid_insurance'] : '',
                    'purpose_of_visit'      => existAndNotEmpty($configInformationDecode, 'tooltip') && existAndNotEmpty($configInformationDecode['tooltip'], 'purpose_of_visit') ? $configInformationDecode['tooltip']['purpose_of_visit'] : '',
                    'border_from_country'   => existAndNotEmpty($configInformationDecode, 'tooltip') && existAndNotEmpty($configInformationDecode['tooltip'], 'border_from_country') ? $configInformationDecode['tooltip']['border_from_country'] : '',
                    'visa_service_fee'      => existAndNotEmpty($configInformationDecode, 'tooltip') && existAndNotEmpty($configInformationDecode['tooltip'], 'visa_service_fee') ? $configInformationDecode['tooltip']['visa_service_fee'] : '',
                ];
                $progressBar = [
                    'step1' => existAndNotEmpty($configInformationDecode, 'progress_bar') && existAndNotEmpty($configInformationDecode['progress_bar'], 'step1') ? $configInformationDecode['progress_bar']['step1'] : 'Information for e-Visa',
                    'step2' => existAndNotEmpty($configInformationDecode, 'progress_bar') && existAndNotEmpty($configInformationDecode['progress_bar'], 'step2') ? $configInformationDecode['progress_bar']['step2'] : 'E-Visa Details',
                    'step3' => existAndNotEmpty($configInformationDecode, 'progress_bar') && existAndNotEmpty($configInformationDecode['progress_bar'], 'step3') ? $configInformationDecode['progress_bar']['step3'] : 'Payments',
                    'step4' => existAndNotEmpty($configInformationDecode, 'progress_bar') && existAndNotEmpty($configInformationDecode['progress_bar'], 'step4') ? $configInformationDecode['progress_bar']['step4'] : 'Confirmation',
                ];
                $contentBankTransfer = $config->config_content_banktransfer;
                break;
            case config('generate.type_payment.make_payment') :
                $titleBilling         = existAndNotEmpty($configInformationDecode['make_payment'], 'title_billing') ? $configInformationDecode['make_payment']['title_billing'] : '';
                $tagTitle             = existAndNotEmpty($configInformationDecode['make_payment'], 'tag_title') ? $configInformationDecode['make_payment']['tag_title'] : '';
                $tagMetaKeyWords      = existAndNotEmpty($configInformationDecode['make_payment'], 'tag_meta_keywords') ? $configInformationDecode['make_payment']['tag_meta_keywords'] : '';
                $tagTitleDescriptions = existAndNotEmpty($configInformationDecode['make_payment'], 'tag_meta_descriptions') ? $configInformationDecode['make_payment']['tag_meta_descriptions'] : '';
                $supportContent       = existAndNotEmpty($configInformationDecode['make_payment'], 'support_content') ? $configInformationDecode['make_payment']['support_content'] : '';
                break;
            default:
                return [
                    'status' => false
                ];
        }

        $datalayer_ga4_key = existAndNotEmpty($configInformationDecode, 'datalayer_ga4') ? $configInformationDecode['datalayer_ga4'] : '';
        if(CheckIsVietNamVisaCorp($site_id)) {
            $list_site_contact_information = VisaSiteContactInformation::where('site_id', '=', $site_id)->orderBy('site_contact_order', 'asc')->get();
        } else {
            $list_site_contact_information = SiteContactInformation::where('site_id', '=', $site_id)->orderBy('site_contact_order', 'asc')->get();
        }
        $result = [];
        foreach ($list_site_contact_information as $item) {
            if(CheckIsVietNamVisaCorp($site_id)) {
                $contact_information = VisaContactInformation::where('contact_id', '=', $item->contact_id)->where('contact_active', '=', 'Y')->first();
            } else {
                $contact_information = ContactInformation::where('contact_id', '=', $item->contact_id)->where('contact_active', '=', 'Y')->first();
            }
            if($contact_information) {
                $temp = [];
                $temp['contact_id']          = $item->contact_id;
                $temp['contact_type']        = $contact_information->contact_type;
                $temp['contact_name']        = $contact_information->contact_name;
                $temp['contact_value']       = $contact_information->contact_value;
                $temp['contact_href']        = str_replace('|||URL_SITE|||', $supportContent['url'], $contact_information->contact_href);
                $temp['contact_title']       = $contact_information->contact_title;
                $temp['contact_image']       = $contact_information->contact_image;
                $temp['contact_address']     = $contact_information->contact_address;
                $temp['contact_gtm_chat_id'] = $contact_information->contact_gtm_chat_id;
                $temp['site_contact_order']  = $item->site_contact_order;
                $result[$item->site_contact_position ][] = $temp;
            }
        }
        $supportContent['contact'] = $result;
        $site_name = ucfirst(ReturnSiteName($site_id));
        $site_code = ReturnSiteCode($site_id);

        if(in_array($site_id, [83,90])){
            $site_name =strtoupper(ReturnSiteName($site_id));
        }else if(in_array($site_id, [84])){
            $site_name = ucwords(str_replace('-',' ', $site_name));
        }

        return [
            'status' => true,
            'data'   => [
                'local_time'       => $dateTimeLocal,
                'site_name'        => $site_name,
                'site_code'        => $site_code,
                'iso3'             => $config->config_site_iso3,
                'note'             => $config->config_note,
                'footer_content'   => $config->config_footer_content,
                'logo'             => $config->config_logo,
                'background_image' => $imageDecode['background'],
                'fav_icon'         => $imageDecode['favicon'],
                'color_code'       => $colorCodeDecode,
                'title_billing'    => $titleBilling,
                'support_content'  => $supportContent,
                'tag'    => [
                    'tag_title' => $tagTitle,
                    'tag_meta_keywords' => $tagMetaKeyWords,
                    'tag_meta_descriptions' => $tagTitleDescriptions
                ],
                'label'    => isset($labelText) ? $labelText : '',
                'tooltip'  => isset($tooltipText) ? $tooltipText : '',
                'progressBar'  => isset($progressBar) ? $progressBar : '',
                'contentBankTransfer' => isset($contentBankTransfer) ? $contentBankTransfer : '',
                'datalayer_ga4_key' => $datalayer_ga4_key,
                'gtm'              => $config->config_gtm,
                'tag_id'           => $config->config_tag_id,
            ]
        ];
    }
}
