<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\GvpCorporation\GvpFaq;
use App\Services\GvpCorporation\FaqService;
use App\Services\GvpCorporation\PageService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Redirect;

class FaqController extends Controller
{
    protected $faqService;
    protected $pageService;

    public function __construct(FaqService $faqService, PageService $pageService) {
        $this->init();
        $this->faqService = $faqService;
        $this->pageService = $pageService;
    }

    public function index(Request $request){
        $currentPage = (int) $request->get('page');
        if($currentPage == 0) {
            $currentPage = 1;
        }
        $keyword = 'faq';
        $array_page_meta = $this->pageService->AutoGenMetaPage($keyword);
        $page            = $this->pageService->getPageByKeyword($keyword);
        if(!$page) {
            return Redirect::to('notfound');
        }

        /* Pagination */
        $itemPerPage     = 10;
        $faqs            = GvpFaq::where('faq_active', '=', "Y")->paginate($itemPerPage, ['*'], 'page', $currentPage);
        if(count($faqs) == 0) {
            $faqs = GvpFaq::where('faq_active', '=', "Y")->paginate($itemPerPage, ['*'], 'page', 1);
        }

        $faq_type        = $this->faqService->getAllType();
        $total = $faqs->toArray()['total'];
        return view('faq.index',
            array_merge([
                'faq_type'   => $faq_type,
                'faqs' => $faqs->onEachSide(in_array($currentPage, [1,2,3,4,$total,$total-1,$total-2,$total-3]) ? 0.5 : (in_array($currentPage, [5,6,$total-4,$total-5]) ? 1 : 2))->toArray(),
                'page' => $page,
                'keyword' => $keyword,
                'faqService' => $this->faqService,
                'breadcrumb' => array(
                    ['keyword' => asset($keyword), 'name' => 'FAQs'],
                )
            ], $array_page_meta)
        );
    }
    public function type($faq_keyword, Request $request){
        $currentPage = (int) $request->get('page');
        if($currentPage == 0) {
            $currentPage = 1;
        }
        $keyword = 'faq';
        $type = $this->faqService->getTypeByKeyword($faq_keyword);
        $faq_type = $this->faqService->getAllType();
        if(!$type) {
            return Redirect::to('notfound');
        }
        $array_type_meta = $this->faqService->AutoGenMetaType($faq_keyword);
        /* Pagination */
        $itemPerPage = 10;
        $faqs = GvpFaq::where('faq_active', '=', "Y")->where('faq_is_published', '=', 'Y')->where('faq_type_id', '=', $type->type_id)->paginate($itemPerPage, ['*'], 'page', $currentPage);
        if(count($faqs) == 0) {
            $faqs = GvpFaq::where('faq_active', '=', "Y")->where('faq_is_published', '=', 'Y')->where('faq_type_id', '=', $type->type_id)->paginate($itemPerPage, ['*'], 'page', 1);
        }
        $total = $faqs->toArray()['total'];
        return view('faq.type',
            array_merge([
                'type'   => $type,
                'faq_type'   => $faq_type,
                'faqs' => $faqs->onEachSide(in_array($currentPage, [1,2,3,4,$total,$total-1,$total-2,$total-3]) ? 0.5 : (in_array($currentPage, [5,6,$total-4,$total-5]) ? 1 : 2))->toArray(),
                'faqService' => $this->faqService,
                'keyword' => $keyword,
                'breadcrumb' => array(
                    ['keyword' => asset($keyword), 'name' => 'FAQs'],
                    ['keyword' => asset($keyword.'/'.$type->type_keyword), 'name' => $type->type_name],
                )
            ], $array_type_meta)
        );
    }
    public function detail($faq_keyword, $article_keyword){
        $keyword = 'faq';
        $type = $this->faqService->getTypeByKeyword($faq_keyword);
        $faq_type = $this->faqService->getAllType();
        if($type) {
            $article = $this->faqService->getFaqArticleByKeyword($article_keyword);
            if(!$article) {
                return Redirect::to('notfound');
            }
            $typeOfArticle = $this->faqService->getTypeByID($article->faq_type_id);
            if(!$typeOfArticle || $typeOfArticle->type_id != $type->type_id) {
                return Redirect::to('notfound');
            }
            $array_article_meta = $this->faqService->AutoGenMetaArticle($article_keyword);
            $related_faq = $this->faqService->getFaqByTypeAndExceptionId($article->faq_type_id, $article->faq_id,'faq_insert_time', 'DESC', 10);
            return view('faq.detail',
                array_merge([
                    'article'  => $article,
                    'faq_type' => $faq_type,
                    'typeOfArticle' => $typeOfArticle,
                    'related_faq' => $related_faq,
                    'faqService' => $this->faqService,
                    'keyword'  => $keyword,
                    'breadcrumb' => array(
                        ['keyword' => asset($keyword), 'name' => 'FAQs'],
                        ['keyword' => asset($keyword.'/'.$typeOfArticle->type_keyword), 'name' => $typeOfArticle->type_name],
                        ['keyword' => asset($keyword.'/'.$type->type_keyword.'/'.$article->faq_keyword), 'name' => $article->faq_name],
                    )
                ], $array_article_meta)
            );
        } else {
            return Redirect::to('notfound');
        }
    }
    public function search(Request $request) {
        $key_search = $request->get('q');
        $keyword = 'faq';
        $array_page_meta = $this->pageService->AutoGenMetaPage('search');
        return view('faq.search',
            array_merge([
                'key_search' => $key_search,
                'keyword' => $keyword,
                'breadcrumb' => array(
                    ['keyword' => asset($keyword), 'name' => 'FAQs'],
                    ['keyword' => asset($keyword.'/'.'search?q='.$key_search), 'name' => 'FAQs for “'.$key_search.'”'],
                )
            ], $array_page_meta)
        );
    }
}
