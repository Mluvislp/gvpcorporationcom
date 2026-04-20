<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Services\GvpCorporation\ArticleService;
use Illuminate\Support\Facades\Redirect;

class InfoController extends Controller
{
    protected $articleService;

    public function __construct(ArticleService $articleService) {
        $this->init();
        $this->articleService = $articleService;
    }

    public function index($info_article_keyword){
        $article = $this->articleService->getByKeywordAndType($info_article_keyword, config('generate.type_id.information'));
        if(!$article) {
            return Redirect::to('notfound');
        }
        $array_article_meta = $this->articleService->AutoGenMetaArticle($info_article_keyword);
        return view('info.index',
            array_merge([
                'article'    => $article,
                'breadcrumb' => array(
                    ['keyword' => asset($info_article_keyword), 'name' => $article->article_name],
                )
            ], $array_article_meta));
    }
}
