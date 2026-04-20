<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Services\GvpCorporation\ArticleService;
use App\Services\GvpCorporation\FaqService;
use App\Services\GvpCorporation\PageService;
use App\Services\GvpCorporation\TypeService;
use Illuminate\Support\Facades\Redirect;

class ServiceController extends Controller
{
    protected $articleService;
    protected $pageService;
    protected $typeService;
    protected $faqService;

    public function __construct(ArticleService $articleService, PageService $pageService, TypeService $typeService, FaqService $faqService) {
        $this->init();
        $this->articleService = $articleService;
        $this->pageService = $pageService;
        $this->typeService = $typeService;
        $this->faqService = $faqService;
    }

    public function index(){
        $keyword = 'services';
        $array_page_meta = $this->pageService->AutoGenMetaPage($keyword);
        $page            = $this->pageService->getPageByKeyword($keyword);
        if(!$page) {
            return Redirect::to('notfound');
        }
        return view('service.index',
            array_merge([
            'keyword'    => $keyword,
            'page'       => $this->pageService->replaceContentByVariable($page),
            'breadcrumb' => array(
                ['keyword' => asset($keyword), 'name' => $page->page_name],
            )
        ], $array_page_meta));
    }

    public function detail($service_keyword) {
        $keyword = 'services';
        $type = $this->typeService->getByKeywordAndParentTypeID($service_keyword, config('generate.type_id.services'));
        $page = $this->pageService->getPageByKeyword($keyword);
        if(!$type || !$page) {
            return Redirect::to('notfound');
        }
        $article = $this->articleService->getByType($type->type_id,  'article_insert_time',  'ASC', 1);
        if(count($article) == 0) {
            return Redirect::to('notfound');
        }
        $article = $article[0];
        $array_article_meta = $this->articleService->AutoGenMetaArticle($article->article_keyword);

        $faqType = $this->faqService->getTypeByKeyword($service_keyword);
        $listFaq = [];
        if($faqType) {
            $listFaq = $this->faqService->getFaqByType($faqType->type_id,'faq_order', 'ASC', 10);
        }

        return view('service.detail',
            array_merge([
                'article'    => $article,
                'listFaq'    => $listFaq,
                'type'       => $type,
                'breadcrumb' => array(
                    ['keyword' => asset($keyword), 'name' => $page->page_name],
                    ['keyword' => asset($type->type_keyword), 'name' => $type->type_name],
                )
            ], $array_article_meta));
    }
}
