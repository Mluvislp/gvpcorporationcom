<?php

namespace App\Repositories\GvpCorporation;

use App\Models\GvpCorporation\GvpPage;

class PageRepository
{
    public function AutoGenMetaPage($page_keyword)
    {
        $array_page_meta = [];
        $page = GvpPage::query()->where('page_keyword', '=', $page_keyword)->first();
        if($page) {
            $array_page_meta['meta_title']        = $page->page_title;
            $array_page_meta['meta_keyword']      = $page->page_meta_keyword;
            $array_page_meta['meta_description']  = $page->page_meta_description;
            $array_page_meta['meta_social_image'] = $page->page_meta_image;
        }
        return $array_page_meta;
    }
    public function getPageByKeyword($page_keyword)
    {
        return GvpPage::query()->where('page_keyword', '=', $page_keyword)->where('page_active', '=', 'Y')->first();
    }

    public function replaceContentByVariable($page) {
        $content = $page->page_content;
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
        $page->page_content = $content;
        return $page;
    }
}
