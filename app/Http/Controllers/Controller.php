<?php

namespace App\Http\Controllers;

use App\Models\VisaCorp\ContactInformation;
use App\Models\VisaCorp\SiteContactInformation;
use App\Services\GvpCorporation\ActivityService;
use App\Services\GvpCorporation\ArticleService;
use App\Services\GvpCorporation\BannerService;
use App\Services\GvpCorporation\CommunicationChannelService;
use App\Services\GvpCorporation\CountryService;
use App\Services\GvpCorporation\FaqService;
use App\Services\GvpCorporation\OfficeService;
use App\Services\GvpCorporation\PageService;
use App\Services\GvpCorporation\TemplateEmailService;
use App\Services\GvpCorporation\TypeService;
use App\Utils\IpApi;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Routing\Controller as BaseController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

class Controller extends BaseController
{
    use AuthorizesRequests, ValidatesRequests;
    protected $articleService;
    protected $typeService;
    public $list_site_contact_information;
    public $services_type_child;
    public $list_article_our_framework;
    public $ipCountryCode;
    public function init()
    {
        $request = request();
        $userAgent = $request->userAgent();
        $articleService = app(ArticleService::class);
        $typeService    = app(TypeService::class);
        if(!Session::has('ssIpInfo')) {
            $ipInfo = IpApi::info_ip($_SERVER['REMOTE_ADDR']);
            if($ipInfo->status == 'success'){
                Session::put('ssIpInfo', serialize($ipInfo));
                Session::save();
            }
        }
        if (Session::has('ssIpInfo')) {
            $ipInfo = unserialize(Session::get('ssIpInfo'));
            $this->ipCountryCode = $ipInfo->countryCode;
        } else {
            $this->ipCountryCode = '';
        }
        $this->services_type_child = $typeService->getByParentType(config('generate.type_id.services'), 'type_order', 'ASC', null);
        $this->list_article_our_framework = $articleService->getByType(config('generate.type_id.our_framework'), 'article_order', 'ASC', null);
        $list_info_footer = $articleService->getByType(config('generate.type_id.information'), 'article_insert_time', 'ASC', 3);
        $list_site_contact_information = SiteContactInformation::where('site_id', '=', config('generate.site_id'))->orderBy('site_contact_order', 'asc')->get();
        $result = [];
        foreach ($list_site_contact_information as $item) {
            $contact_information = ContactInformation::where('contact_id', '=', $item->contact_id)->where('contact_active', '=', 'Y')->first();
            if($contact_information) {
                $temp = [];
                $temp['contact_id']          = $item->contact_id;
                $temp['contact_type']        = $contact_information->contact_type;
                $temp['contact_name']        = $contact_information->contact_name;
                $temp['contact_value']       = $contact_information->contact_value;
                $temp['contact_href']        = str_replace('|||URL_SITE|||', config('app.url'), $contact_information->contact_href);
                $temp['contact_title']       = $contact_information->contact_title;
                $temp['contact_image']       = $contact_information->contact_image;
                $temp['contact_address']     = $contact_information->contact_address;
                $temp['contact_gtm_chat_id'] = $contact_information->contact_gtm_chat_id;
                $temp['site_contact_order']  = $item->site_contact_order;
                $result[$item->site_contact_position ][] = $temp;
            }
        }
        $this->list_site_contact_information = $result;
        if(!isset($canonical)){
            $array_canonical = explode('?', str_replace('/?','?', rtrim(url()->current(), '/')));
            $canonical = isset($array_canonical[0]) ? $array_canonical[0] : '';
        }

        \Illuminate\Support\Facades\View::share('list_site_contact_information', $result);
        \Illuminate\Support\Facades\View::share('action_name', $request->route()->getActionMethod());
        \Illuminate\Support\Facades\View::share('controller_name', isset($request->route()->getAction()['as']) ? $request->route()->getAction()['as'] : '');
        \Illuminate\Support\Facades\View::share('services_type_child', $this->services_type_child);
        \Illuminate\Support\Facades\View::share('list_article_our_framework', $this->list_article_our_framework);
        \Illuminate\Support\Facades\View::share('list_info_footer', $list_info_footer);
        \Illuminate\Support\Facades\View::share('current_url', url()->current());
        \Illuminate\Support\Facades\View::share('canonical', $canonical);
        \Illuminate\Support\Facades\View::share('ipCountryCode', $this->ipCountryCode);
        \Illuminate\Support\Facades\View::share('isMobile', preg_match("/(android|avantgo|blackberry|bolt|boost|cricket|docomo|fone|hiptop|mini|mobi|palm|phone|pie|tablet|up\.browser|up\.link|webos|wos)/i", $userAgent));
    }
}
