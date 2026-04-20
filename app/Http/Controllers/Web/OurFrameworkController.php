<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Services\GvpCorporation\ArticleService;
use App\Services\GvpCorporation\FaqService;
use App\Services\GvpCorporation\PageService;
use App\Services\GvpCorporation\TypeService;
use Illuminate\Support\Facades\Redirect;

class OurFrameworkController extends Controller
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
        return Redirect::to('our-framework/our-people');
        $keyword = 'our-framework';
        $array_page_meta = $this->pageService->AutoGenMetaPage($keyword);
        $page            = $this->pageService->getPageByKeyword($keyword);
        if(!$page) {
            return Redirect::to('notfound');
        }
        return view('ourframework.index',
            array_merge([
            'keyword'    => $keyword,
            'page'       => $this->pageService->replaceContentByVariable($page),
            'breadcrumb' => array(
                ['keyword' => asset($keyword), 'name' => $page->page_name],
            )
        ], $array_page_meta));
    }

    public function detail($our_framework_keyword) {
        $keyword = 'our-framework';
        $article = $this->articleService->getByKeywordAndType($our_framework_keyword, config('generate.type_id.our_framework'));
        if(!$article) {
            return Redirect::to('notfound');
        }
        $array_article_meta = $this->articleService->AutoGenMetaArticle($article->article_keyword);
        $list_related_article = $this->articleService->getArticleByTypeAndExceptionId(config('generate.type_id.our_framework'), $article->article_id, 'article_order', 'ASC', 3);
        return view('ourframework.detail',
            array_merge([
                'article'    => $this->articleService->replaceContentByVariable($article),
                'list_related_article' => $list_related_article,
                'breadcrumb' => array(
                    ['keyword' => asset($keyword.'/'.$article->article_keyword), 'name' => $article->article_name],
                )
            ], $array_article_meta));
    }
}
