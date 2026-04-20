<?php

namespace App\Services\GvpCorporation;

use App\Repositories\GvpCorporation\FaqRepository;

class FaqService
{
    private $faqRepository;

    public function __construct(FaqRepository $faqRepository)
    {
        $this->faqRepository = $faqRepository;
    }

    public function getAllType(){
        return $this->faqRepository->getAllType();
    }

    public function getTypeByKeyword($keyword){
        return $this->faqRepository->getTypeByKeyword($keyword);
    }

    public function getTypeByID($id){
        return $this->faqRepository->getTypeByID($id);
    }

    public function getFaqArticleByKeyword($article){
        return $this->faqRepository->getFaqArticleByKeyword($article);
    }

    public function getFaqByTypeAndExceptionId($type_id, $id, $orderColumn = 'faq_order', $prefixOrder = 'ASC', $limit = null){
        return $this->faqRepository->getFaqByTypeAndExceptionId($type_id, $id, $orderColumn, $prefixOrder, $limit);
    }

    public function AutoGenMetaType($type_keyword){
        return $this->faqRepository->AutoGenMetaType($type_keyword);
    }

    public function AutoGenMetaArticle($article_keyword){
        return $this->faqRepository->AutoGenMetaArticle($article_keyword);
    }

    public function getFaqByType($type_id, $orderColumn = 'faq_order', $prefixOrder = 'ASC', $limit = null){
        return $this->faqRepository->getFaqByType($type_id, $orderColumn, $prefixOrder, $limit);
    }
}
