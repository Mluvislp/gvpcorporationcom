<?php

namespace App\Repositories\GvpCorporation;

use App\Models\GvpCorporation\GvpFaq;
use App\Models\GvpCorporation\GvpFaqType;

class FaqRepository
{
    public function getAllType(){
        return GvpFaqType::query()->where('type_active', '=', 'Y')->orderBy('type_order')->get();
    }
    public function getTypeByKeyword($keyword){
        return GvpFaqType::query()->where('type_active', '=', 'Y')->where('type_keyword', '=', $keyword)->first();
    }
    public function getTypeByID($id){
        return GvpFaqType::query()->where('type_active', '=', 'Y')->where('type_id', '=', $id)->first();
    }
    public function getFaqArticleByKeyword($keyword){
        return GvpFaq::query()->where('faq_active', '=', 'Y')->where('faq_is_published', '=', 'Y')->where('faq_keyword', '=', $keyword)->first();
    }
    public function getFaqByTypeAndExceptionId($type_id, $id, $orderColumn, $prefixOrder, $limit){
        if($prefixOrder !== 'DESC') {
            $prefixOrder = 'ASC';
        }
        return GvpFaq::query()->where('faq_type_id', '=', $type_id)->where('faq_active', '=', 'Y')->where('faq_id', '!=', $id)->orderBy($orderColumn, $prefixOrder)->limit($limit)->get();
    }
    public function getFaqByType($type_id, $orderColumn, $prefixOrder, $limit){
        if($prefixOrder !== 'DESC') {
            $prefixOrder = 'ASC';
        }
        return GvpFaq::query()->where('faq_type_id', '=', $type_id)->where('faq_active', '=', 'Y')->orderBy($orderColumn, $prefixOrder)->limit($limit)->get();
    }
    public function AutoGenMetaType($type_keyword){
        $array_type_meta = [];
        $type = GvpFaqType::query()->where('type_keyword', '=', $type_keyword)->first();
        if($type) {
            $array_type_meta['meta_title']        = $type->type_title;
            $array_type_meta['meta_keyword']      = $type->type_meta_keyword;
            $array_type_meta['meta_description']  = $type->type_meta_description;
            $array_type_meta['meta_social_image'] = $type->type_meta_image;
        }
        return $array_type_meta;
    }
    public function AutoGenMetaArticle($keyword){
        $array_article_meta = [];
        $article = GvpFaq::query()->where('faq_keyword', '=', $keyword)->first();
        if($article) {
            $array_article_meta['meta_title']        = $article->faq_title;
            $array_article_meta['meta_keyword']      = $article->faq_meta_keyword;
            $array_article_meta['meta_description']  = $article->faq_meta_description;
            $array_article_meta['meta_social_image'] = $article->faq_meta_image;
        }
        return $array_article_meta;
    }
}
