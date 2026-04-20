<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\VisaCorp\User;
use App\Models\VisaCorp\UserSiteInfo;
use App\Repositories\EmailUnsubscribe;
use App\Repositories\UserSiteInfoCorp;
use App\Services\GvpCorporation\PageService;
use App\Utils\Curl;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Redirect;

class UnsubscribeController extends Controller
{
    protected $pageService;

    public function __construct(PageService $pageService) {
        $this->init();
        $this->pageService = $pageService;
    }

    public function index(Request $request){
        $array_page_meta     = $this->pageService->AutoGenMetaPage("unsubscribe");
        $token = $request->input('datatoken');
        if(!$token){
            return redirect('/pagenotfound.html');
        }
        $checkValue = true;
        $user_email = callFuncDecryptPhalcon($token);
        if (!$user_email) {
            $checkValue = false;
        } else {
            $user_email = rawurldecode($user_email);
        }
        $message = [];
        if (!$checkValue) {
            $message['type'] = "error";
            $message['message'] = "Invalid data no !";
        }else{
            $user_id = User::where('user_email', $user_email)->value('user_id');
            if(!$user_id){
                $message['type'] = "error";
                $message['message'] = "User not exists!";
            }
            $user_site_info = UserSiteInfoCorp::findFirstByUserSite($user_id, config('generate.site_id'));
            if ($user_site_info) {
                if ($user_site_info->user_is_subscribe === 'N') {
                    $message['type'] = "success";
                    $message['message'] = "Your account has already UNSUBSCRIBED!";
                }else{
                    if ($request->isMethod('post')) {
                        /* Recaptcha */
                        $checkRecaptcha = true;
                        if (!empty('g-recaptcha-response') && !empty($_POST['g-recaptcha-response'])) {
                            $api_key = config('generate.recaptcha_site_key');
                            $project_id = config('generate.captcha_project_id');
                            $site_key = config('generate.recaptcha_sitekey_enterprise');;
                            $request = array('event' => array('token' => $_POST['g-recaptcha-response'], 'siteKey' => $site_key, 'expectedAction' => 'validate_captcha'));
                            $verifyResponse = Curl::curl_get_Recaptcha($request, 'https://recaptchaenterprise.googleapis.com/v1/projects/'.$project_id.'/assessments?key=' . $api_key);
                            $responseData = json_decode($verifyResponse);
                            if ($responseData->tokenProperties->valid == false) {
                                $checkRecaptcha = false;
                                $message['type'] = "error";
                                $message['captcha'] = 'Robot verify fail';
                            }
                        } else {
                            $checkRecaptcha = false;
                            $message['type'] = "error";
                            $message['captcha'] = 'Please click on the reCAPTCHA box.';
                        }
                        if($checkRecaptcha) {
                            $unsubscribeInfoCorp = UserSiteInfoCorp::updateUnsubscribe($user_id, config('generate.site_id'), "N");
                            if ($unsubscribeInfoCorp) {
                                $message['type'] = "success";
                                $message['message'] = "Your email is UNSUBSCRIBED!";
                            }
                            $unsubInstance = EmailUnsubscribe::checkExist($user_email);
                            if ($unsubInstance) {
                                $array_site_id = explode(",", $unsubInstance->site_ids);
                                array_push($array_site_id, config('generate.site_id'));
                                $array_site_id = implode(',', array_unique($array_site_id));
                                $updateSiteIds = EmailUnsubscribe::updateSiteIds($user_email, $array_site_id);
                                if ($updateSiteIds) {
                                    $message['type'] = "success";
                                    $message['message'] = "Your email is UNSUBSCRIBED!";
                                }
                            } else {
                                $addEmailUnsubscribe = EmailUnsubscribe::insertEmailUnsubscribe($user_email, config('generate.site_id'));
                                if ($addEmailUnsubscribe) {
                                    $message['type'] = "success";
                                    $message['message'] = "Your email is UNSUBSCRIBED!";
                                } else {
                                    $message['type'] = "error";
                                    $message['message'] = "An error occurred and cannot unsubscribe from this email!";
                                }
                            }
                        }
                    }
                }
            }else{
                $message['type'] = "error";
                $message['message'] = "User not exists in GVP Corporation!";
            }
        }

        $data = [
            "url" => "unsubscribe",
            "title" => "Unsubscribe from our promotions",
            "selected" => true,
            'token' => $token
        ];
        if(!empty($message['message']))
        {
            $data['message'] = $message;
        }

        return view('unsubscribe.index', array_merge($data, $array_page_meta));
    }
}
