<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Services\GvpCorporation\CountryService;
use App\Services\GvpCorporation\ArticleService;
use App\Services\GvpCorporation\BannerService;
use App\Services\GvpCorporation\PageService;
use App\Services\GvpCorporation\TypeService;

class IndexController extends Controller
{
    protected $articleService;
    protected $bannerService;
    protected $countryService;
    protected $pageService;
    protected $typeService;
    public function __construct(ArticleService $articleService, BannerService $bannerService, TypeService $typeService, CountryService $countryService, PageService $pageService)
    {
        $this->init();
        $this->articleService = $articleService;
        $this->bannerService = $bannerService;
        $this->countryService = $countryService;
        $this->pageService = $pageService;
        $this->typeService = $typeService;
    }

    public function index(){
        $banner              = $this->bannerService->getByController('index');
        $insight_articles    = $this->articleService->getByType(config('generate.type_id.insights'), 'article_insert_time' , 'DESC' , 3);
        $list_country        = $this->countryService->getAll('country_name', 'ASC', null);
        $array_page_meta     = $this->pageService->AutoGenMetaPage("index");
        $services_index      = $this->typeService->getByParentTypeAllActive(config('generate.type_id.services'), 'type_order', 'ASC', null);
        foreach ($services_index as $key => $item) {
            switch($key) {
                case 0: $services_index[$key]->type_name_index = 'Visit Visas'; break;
                case 1: $services_index[$key]->type_name_index = 'Work Permit'; break;
                case 2: $services_index[$key]->type_name_index = 'Investor Visas'; break;
                case 3: $services_index[$key]->type_name_index = 'Other Visas'; break;
                default; break;
            }
        }
        return view('index.index',
            array_merge([
                'banner'                    => $banner,
                'insight_articles'          => $insight_articles,
                'list_country'              => $list_country,
                'services_index'            => $services_index
            ], $array_page_meta)
        );
    }
}
