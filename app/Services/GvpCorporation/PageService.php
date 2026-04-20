<?php

namespace App\Services\GvpCorporation;

use App\Repositories\GvpCorporation\PageRepository;

class PageService
{
    private $pageRepository;

    public function __construct(PageRepository $pageRepository)
    {
        $this->pageRepository = $pageRepository;
    }

    public function AutoGenMetaPage($page_keyword){
        return $this->pageRepository->AutoGenMetaPage($page_keyword);
    }

    public function getPageByKeyword($page_keyword){
        return $this->pageRepository->getPageByKeyword($page_keyword);
    }

    public function replaceContentByVariable($page) {
        return $this->pageRepository->replaceContentByVariable($page);
    }
}
