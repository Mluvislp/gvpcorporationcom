<?php

namespace App\Repositories\GvpCorporation;

use App\Models\GvpCorporation\GvpArticle;

class ArticleRepository
{
    public function AutoGenMetaArticle($article_keyword)
    {
        $array_article_meta = [];
        $article = GvpArticle::query()->where('article_keyword', '=', $article_keyword)->first();
        if($article) {
            $array_article_meta['meta_title']        = $article->article_title;
            $array_article_meta['meta_keyword']      = $article->article_meta_keyword;
            $array_article_meta['meta_description']  = $article->article_meta_description;
            $array_article_meta['meta_social_image'] = $article->article_meta_image;
        }
        return $array_article_meta;
    }
    public function getByType($type, $orderColumn, $prefixOrder, $limit)
    {
        if($prefixOrder !== 'DESC') {
            $prefixOrder = 'ASC';
        }
        return GvpArticle::query()->where('article_type_id', '=', $type)->where('article_active', '=', 'Y')->orderBy($orderColumn, $prefixOrder)->limit($limit)->get();
    }
    public function getByKeyword($keyword)
    {
        return GvpArticle::query()->where('article_keyword', '=', $keyword)->first();
    }
    public function getById($id)
    {
        return GvpArticle::query()->where('article_id', '=', $id)->first();
    }
    public function getByKeywordAndType($keyword, $type){
        return GvpArticle::query()->where('article_keyword', '=', $keyword)->where('article_active', '=', 'Y')->where('article_type_id', '=', $type)->first();
    }
    public function getArticleByTypeAndExceptionId($type_id, $id, $orderColumn, $prefixOrder, $limit){
        if($prefixOrder !== 'DESC') {
            $prefixOrder = 'ASC';
        }
        return GvpArticle::query()->where('article_type_id', '=', $type_id)->where('article_id', '!=', $id)->where('article_active','=', 'Y')->orderBy($orderColumn, $prefixOrder)->limit($limit)->get();
    }
    public function replaceContentByVariable($article) {
        $content = $article->article_content;
        if(is_numeric(strpos($content, '|||CONFIG_'))) {
            $data_content_arr = explode('|||CONFIG_',$content);
            foreach ($data_content_arr as $data_content_key => $data_content_item) {
                if($data_content_key != 0){
                    $sub_arr = explode('|||',$data_content_item);
                    if(isset($sub_arr[0])){
                        $idArr[] = '|||CONFIG_'.$sub_arr[0].'|||';
                    }
                }
            }
            foreach ($idArr as $recordIdString) {
                if (is_string($content) && is_string($recordIdString)) {
                    $txtconfig = str_replace('|||CONFIG_','',$recordIdString);
                    $txtconfig = str_replace('|||','',$txtconfig);
                    $content = str_replace($recordIdString, getCache(strtolower($txtconfig)), $content);
                }
            }
        }
        if(is_numeric(strpos($content, '|||ARTICLE_'))) {
            $data_content_arr = explode('|||ARTICLE_',$content);
            foreach ($data_content_arr as $data_content_key => $data_content_item) {
                if($data_content_key != 0){
                    $sub_arr = explode('|||',$data_content_item);
                    if(isset($sub_arr[0])){
                        $idArr[] = '|||ARTICLE_'.$sub_arr[0].'|||';
                    }
                }
            }
            foreach ($idArr as $recordIdString) {
                if (is_string($content) && is_string($recordIdString)) {
                    $recordId = str_replace('|||ARTICLE_','',$recordIdString);
                    $recordId = str_replace('|||','',$recordId);
                    $recordId = (int) $recordId;
                    if(!empty($recordId)){
                        $endRecord = ArticleRepository::getById($recordId);
                        if($endRecord){
                            $content = str_replace($recordIdString, $endRecord->article_keyword, $content);
                        } else {
                            $content = str_replace($recordIdString, '', $content);
                        }
                    }
                }
            }
        }
        $article->article_content = $content;
        return $article;
    }
}
