<?php

namespace App\Services\GvpCorporation;

use App\Repositories\GvpCorporation\ArticleRepository;

class ArticleService
{
    private $articleRepository;

    public function __construct(ArticleRepository $articleRepository)
    {
        $this->articleRepository = $articleRepository;
    }

    public function AutoGenMetaArticle($article_keyword){
        return $this->articleRepository->AutoGenMetaArticle($article_keyword);
    }

    public function getByType($type, $orderColumn = 'article_insert_time', $prefixOrder = 'ASC', $limit = null){
        return $this->articleRepository->getByType($type, $orderColumn, $prefixOrder, $limit);
    }

    public function getByKeyword($keyword){
        return $this->articleRepository->getByKeyword($keyword);
    }

    public function getByKeywordAndType($keyword, $type){
        return $this->articleRepository->getByKeywordAndType($keyword, $type);
    }

    public function getArticleByTypeAndExceptionId($type_id, $id, $orderColumn = 'faq_order', $prefixOrder = 'ASC', $limit = null){
        return $this->articleRepository->getArticleByTypeAndExceptionId($type_id, $id, $orderColumn, $prefixOrder, $limit);
    }

    public function replaceContentByVariable($article) {
        return $this->articleRepository->replaceContentByVariable($article);
    }

}
