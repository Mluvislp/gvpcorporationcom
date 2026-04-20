<?php

namespace App\Services\GvpCorporation;

use App\Repositories\GvpCorporation\TemplateEmailRepository;

class TemplateEmailService
{
    private $templateEmailRepository;

    public function __construct(TemplateEmailRepository $templateEmailRepository)
    {
        $this->templateEmailRepository = $templateEmailRepository;
    }

    public function getEmailByType($type){
        return $this->templateEmailRepository->getEmailByType($type);
    }
}
