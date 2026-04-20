<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Services\GvpCorporation\ArticleService;
use App\Services\GvpCorporation\BannerService;
use Illuminate\Support\Facades\Redirect;

class AboutusController extends Controller
{
    protected $articleService;
    protected $bannerService;
    public function __construct(ArticleService $articleService, BannerService $bannerService)
    {
        $this->init();
        $this->articleService = $articleService;
        $this->bannerService = $bannerService;
    }


    public function index(){
        $keyword         = 'about-us';
        $banner          = $this->bannerService->getByController('aboutus');
        $aboutus_article = $this->articleService->getByKeyword($keyword);
        if(!$aboutus_article) {
            return Redirect::to('notfound');
        }
        $array_article_meta = $this->articleService->AutoGenMetaArticle($keyword);
        return view('aboutus.index',
            array_merge([
                'banner'          => $banner,
                'aboutus_article' => $aboutus_article,
                'breadcrumb'      => array(
                    ['keyword' => asset($keyword), 'name' => $aboutus_article->article_name],
                )
            ], $array_article_meta)
        );
    }
}
