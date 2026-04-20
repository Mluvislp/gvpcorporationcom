<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\GvpCorporation\GvpActivity;
use App\Models\GvpCorporation\GvpContactus;
use App\Services\GvpCorporation\ActivityService;
use App\Services\GvpCorporation\CommunicationChannelService;
use App\Services\GvpCorporation\CountryService;
use App\Services\GvpCorporation\OfficeService;
use App\Services\GvpCorporation\PageService;
use App\Services\GvpCorporation\TemplateEmailService;
use App\Services\GvpCorporation\TypeService;
use App\Utils\Curl;
use App\Utils\NumVerify;
use App\Traits\MailTrait;
use App\Utils\UserAgent;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

class ContactusController extends Controller
{
    use MailTrait;
    protected $officeService;
    protected $pageService;
    protected $countryService;
    protected $communicationChannelService;
    protected $typeService;
    protected $templateEmailService;
    protected $activityService;

    public function __construct(OfficeService $officeService, CommunicationChannelService $communicationChannelService,
                                TypeService $typeService, CountryService $countryService, PageService $pageService,
                                TemplateEmailService $templateEmailService, ActivityService $activityService)
    {
        $this->init();
        $this->officeService = $officeService;
        $this->pageService = $pageService;
        $this->countryService = $countryService;
        $this->communicationChannelService = $communicationChannelService;
        $this->typeService = $typeService;
        $this->templateEmailService = $templateEmailService;
        $this->activityService = $activityService;
    }

    public function index(Request $request){
        $office_id = $request->query('office');
        $country = '';
        $regionName = '';
        $ipInfo = unserialize(Session::get('ssIpInfo'));
        if($ipInfo) {
            $country = $ipInfo->country;
            $regionName = $ipInfo->regionName;
        }

        $keyword = 'contact-us';
        $offices = $this->officeService->getAllOffice();
        $office_order = NULL;
        foreach ($offices as $key => $item) {
            if($item->office_id == $office_id) {
                $office_order = $key;
            }
        }
        $list_country = $this->countryService->getAll('country_name', 'ASC', null);
        $array_page_meta = $this->pageService->AutoGenMetaPage("contactus");

        $htmlCommunicationChannel = '';
        $list_communication_channel = $this->communicationChannelService->getAll();
        foreach ($list_communication_channel as  $value) {
            $selected = '';
            $htmlCommunicationChannel.= "<option data-communication-channel-type='".$value->communication_channel_type."' data-img-src='".$value->communication_channel_icon."' ".$selected." value='".$value->communication_channel_id."'>".$value->communication_channel_name."</option>";
        }
        $message = array();
        if ($request->isMethod('post')) {
            $data = [
              'contact_name' => $request->input('txtName'),
              'contact_name_title' => $request->input('txtNameTitle'),
              'contact_email' => $request->input('txtEmail'),
              'contact_phone' => $request->input('txt_phone_number'),
              'contact_country_code' => $request->input('txt_iso2'),
              'contact_communication_channel' => $request->input('communication_chanel'),
              'contact_communication_channel_type' => $request->input('txtCommunicationChannelType'),
              'contact_communication_channel_other' => $request->input('txtCommunicationChannelOther'),
              'contact_communication_channel_id' => $request->input('txtCommunicationChannelID'),
              'contact_communication_channel_number' => $request->input('txtCommunicationChannelNumber'),
              'contact_communication_channel_telapi_number' => $request->input('txtPhoneNumberCommunicationChannel'),
              'contact_communication_channel_country_code' => $request->input('txtPhoneIso2CommunicationChannel'),
              'contact_country' => $request->input('txtCountry'),
              'contact_inquiries' => $request->input('txtInquiries'),
              'contact_message' => $request->input('txtMessage')
            ];
            $screenSize = $request->input('screen-size');
            $browserSize = $request->input('browser-size');

            /* Recaptcha */
            if (!empty('g-recaptcha-response') && !empty($_POST['g-recaptcha-response'])) {
                $api_key = config('generate.recaptcha_site_key');
                $project_id = config('generate.captcha_project_id');
                $site_key = config('generate.recaptcha_sitekey_enterprise');;
                $request = array('event' => array('token' => $_POST['g-recaptcha-response'], 'siteKey' => $site_key, 'expectedAction' => 'validate_captcha'));
                $verifyResponse = Curl::curl_get_Recaptcha($request, 'https://recaptchaenterprise.googleapis.com/v1/projects/'.$project_id.'/assessments?key=' . $api_key);
                $responseData = json_decode($verifyResponse);
                if ($responseData->tokenProperties->valid == false) {
                    $message['captcha'] = 'Robot verify fail';
                }
            } else {
                $message['captcha'] = 'Please click on the reCAPTCHA box.';
            }

            /* Name And Title */
            if (empty($data['contact_name'])) {
                $message['name'] = getCache('txt_please_enter_full_name');
            } else if (strlen($data['contact_name']) > 255) {
                $message['name'] = 'Maximum 255 characters';
            } else {
                if (empty($data['contact_name_title'])) {
                    $message['name'] = getCache('txt_please_select_your_title');
                } else if (!in_array($data['contact_name_title'], ['Mr','Mrs','Ms'])) {
                    $message['name'] = 'Title not valid';
                }
            }

            /* Email */
            if (empty($data['contact_email'])) {
                $message['email'] = getCache('txt_please_enter_your_email');
            } else if (!filter_var($data['contact_email'], FILTER_VALIDATE_EMAIL)) {
                $message['email'] = getCache('txt_email_not_valid');
            }

            /* Phone Number */
            if (empty($data['contact_phone'])) {
                $message['phone'] = getCache('txt_enter_phone_number');
            }
            $inter_phone_format = '';
            $inter_phone_prefix = '';
            $inter_phone_country_code = '';
            $user_tel_info = NumVerify::info($data['contact_phone']);
            if ($user_tel_info->valid) {
                $inter_phone_format = $user_tel_info->international_format;
                $inter_phone_prefix = $user_tel_info->country_prefix;
                $inter_phone_country_code = $user_tel_info->country_code;
            } else {
                $message['phone'] = getCache('txt_enter_valid_phone_number');
            }

            /* Communication Channel */
            if ($data['contact_communication_channel'] == 0) {
                $message['communicationChannel'] = getCache('txt_please_select_your_communication');
            }
            $contact_tel_communication_format = '';
            if (!empty($data['contact_communication_channel_type']) && $data['contact_communication_channel_type'] == config('generate.visa_communication_channel.TYPE_PHONE')) {
                if (empty($data['contact_communication_channel_number'])) {
                    $message['communicationChannelNumber'] = getCache('txt_please_enter_phone_number');
                }
                /* Check same phone call API only one */
                if($data['contact_communication_channel_telapi_number'] == $data['contact_phone']) {
                    $contact_tel_communication = $user_tel_info;
                } else {
                    $contact_tel_communication = NumVerify::info($data['contact_communication_channel_telapi_number']);
                }
                if ($contact_tel_communication->valid) {
                    $contact_tel_communication_format = $contact_tel_communication->international_format;
                } else {
                    $message['communicationChannelNumber'] = getCache('txt_please_enter_valid_number');
                }
            }
            if (!empty($data['contact_communication_channel_type']) && $data['contact_communication_channel_type'] == config('generate.visa_communication_channel.TYPE_TEXT')) {
                if (empty($data['contact_communication_channel_id'])) {
                    $message['communicationChannelId'] = getCache('txt_please_enter_id');
                }
            }
            if (!empty($data['contact_communication_channel_type']) && $data['contact_communication_channel_type'] == config('generate.visa_communication_channel.TYPE_OTHER')) {
                if (empty($data['contact_communication_channel_id'])) {
                    $message['communicationChannelId'] = getCache('txt_please_enter_id');
                }
                if (empty($data['contact_communication_channel_other'])) {
                    $message['communicationChannelOther'] = getCache('txt_please_enter_channel_other');
                }
            }

            /* Country */
            if(!$this->countryService->getByCountryCode($data['contact_country'])) {
                $message['country'] = getCache('txt_please_select_your_country');
            }

            /* Inquiries */

            $inquiry = $this->typeService->getByIDAndParentTypeID($data['contact_inquiries'], config('generate.type_id.services'));
            if(!$inquiry) {
                $message['inquiries'] = getCache('txt_please_select_your_inquiries');
            }

            /* Message */
            if (empty($data['contact_message'])) {
                $message['message'] = getCache('txt_please_enter_your_message');
            }
            if (empty($message)) {
                $input = [
                    'contact_name'                         => $data['contact_name'],
                    'contact_title'                        => $data['contact_name_title'],
                    'contact_number'                       => $inter_phone_format,
                    'contact_number_prefix'                => $inter_phone_prefix,
                    'contact_number_country_code'          => $inter_phone_country_code,
                    'contact_phone_code'                   => $data['contact_country_code'],
                    'contact_email'                        => $data['contact_email'],
                    'contact_country_code'                 => $data['contact_country'],
                    'contact_inquiries'                    => $inquiry->type_name,
                    'contact_content'                      => $data['contact_message'],
                    'contact_communication_channel_id'     => $data['contact_communication_channel'],
                    'contact_communication_channel_name'   => ($data['contact_communication_channel_type'] == config('generate.visa_communication_channel.TYPE_OTHER')) ? $data['contact_communication_channel_other'] : $this->communicationChannelService->getCommunicationNameByID($data['contact_communication_channel']),
                    'contact_communication_channel_number' => ($data['contact_communication_channel_type'] == config('generate.visa_communication_channel.TYPE_PHONE')) ? $contact_tel_communication_format : $data['contact_communication_channel_id'],
                    'contact_insert_time'                  => time()
                ];
                $new_contact = GvpContactus::create($input);
                if($new_contact) {
                    $new_contact->update([
                        'contact_format_id' => newFormatContactId($new_contact->contact_insert_time, $new_contact->contact_id, config('generate.site_id'))
                    ]);
                    $message['success'] = 'Your contact has been submit successfully';
                    $email_template = $this->templateEmailService->getEmailByType('EMAIL_CONTACT_US');
                    if ($email_template['success'] == true) {
                        $userAgent = UserAgent::info($_SERVER['HTTP_USER_AGENT']);
                        if (isset($userAgent)) {
                            $act = [
                                'act_controller'          => 'contactus',
                                'act_action'              => 'index',
                                'act_create_date'         => $new_contact->contact_insert_time,
                                'act_action_id'           => $new_contact->contact_id,
                                'act_user_id'             => '',
                                'act_ip'                  => $_SERVER['REMOTE_ADDR'],
                                'act_location'            => $country . ' - ' . $regionName,
                                'act_computer_screen'     => $screenSize . ' pixels',
                                'act_browser_window_size' => $browserSize . ' pixels',
                            ];
                            $act = $this->activityService->setWithAgentInfo($userAgent, $act);
                            GvpActivity::create($act);
                        }
                        // send user
                        $template = $this->completeContentContactUs($email_template, $new_contact);
                        $to_email = $new_contact->contact_email;
                        $send_from = [
                            'from_email' => config('generate.system_email.noreply'),
                            'from_brand_name' => config('generate.system_email.branch_name'),
                            'reply_email' => config('generate.system_email.visa'),
                            'reply_name' => config('generate.system_email.branch_name'),
                            'to_name' => $new_contact->contact_name
                        ];
                        MailTrait::sendEmail($to_email, $template['subject'], $template['content'], $send_from);

                        // send admin
                        $to_email = config('generate.system_email.contact');
                        $send_from = [
                            'from_email' => config('generate.system_email.noreply'),
                            'from_brand_name' => $new_contact->contact_name,
                            'reply_email' => $new_contact->contact_email,
                            'reply_name' => $new_contact->contact_name,
                            'to_name' => config('generate.system_email.branch_name')
                        ];
                        MailTrait::sendEmail($to_email, $template['subject_admin'], $template['content'], $send_from);
                    }
                } else {
                    $message['error'] = "Your contact can't submit";
                }
            }
        }
        return view('contactus.index',
            array_merge([
                'offices'      => $offices,
                'office_order' => $office_order,
                'list_country' => $list_country,
                'htmlCommunicationChannel' => $htmlCommunicationChannel,
                'message' => $message,
                'breadcrumb'   => array(
                    ['keyword' => asset($keyword), 'name' => 'Contact Us']
                )
            ], $array_page_meta)
        );
    }
    public function bookappointment(Request $request){
        $office_id = $request->query('office');
        $keyword = 'book-appointment';
        $offices = $this->officeService->getAllOffice();
        $office_order = NULL;
        foreach ($offices as $key => $item) {
            if($item->office_id == $office_id) {
                $office_order = $key;
            }
        }
        $array_page_meta = $this->pageService->AutoGenMetaPage("bookappointment");
        return view('contactus.bookappointment',
            array_merge([
                'offices'      => $offices,
                'office_order' => $office_order,
                'breadcrumb'   => array(
                    ['keyword' => asset($keyword), 'name' => 'Book Appointment']
                )
            ], $array_page_meta)
        );
    }
    private function completeContentContactUs ($template, $contact) {
        $subject = str_replace('|||CONTACT_F_ID|||', $contact->contact_format_id, $template['subject']);
        $subject_admin = str_replace('|||CONTACT_F_ID|||', $contact->contact_format_id, $template['subject_admin']);
        $subject_admin = str_replace('|||USER_EMAIL|||', $contact->contact_email, $subject_admin);
        $subject_admin = str_replace('|||USER_PHONE|||', $contact->contact_number, $subject_admin);
        $subject_admin = str_replace('|||CONTACT_REASON|||', $contact->contact_inquiries, $subject_admin);

        $content = str_replace('|||CONTACT_F_ID|||', $contact->contact_format_id, $template['content']);
        $content = str_replace('|||CONTACT_NAME|||', $contact->contact_title .' '. $contact->contact_name, $content);
        $content = str_replace('|||CONTACT_EMAIL|||', $contact->contact_email, $content);
        $content = str_replace('|||CONTACT_PHONE|||', $contact->contact_number, $content);
        $content = str_replace('|||CONTACT_MESSAGE|||', $contact->contact_content, $content);
        $content = str_replace('|||CONTACT_COUNTRY|||', $this->countryService->getByCountryCode($contact->contact_country_code)->country_name, $content);
        $content = str_replace('|||CONTACT_INQUIRIES|||', $contact->contact_inquiries, $content);
        $content = str_replace('|||CONTACT_COMMUNICATION_CHANNEL|||', $contact->contact_communication_channel_name ? $contact->contact_communication_channel_name .': ['. $contact->contact_communication_channel_number . ']' : '', $content);
        return [
            'subject' => $subject,
            'subject_admin' => $subject_admin,
            'content' => $content
        ];
    }
}
