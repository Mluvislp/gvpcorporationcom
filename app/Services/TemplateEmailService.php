<?php

namespace App\Services;

use App\Repositories\TemplateEmailRepository;
use App\Traits\SiteTrait;

class TemplateEmailService
{
    use SiteTrait;

    protected $templateEmailRepository;

    public function __construct(TemplateEmailRepository $templateEmailRepository)
    {
        $this->templateEmailRepository = $templateEmailRepository;
    }

    public function getEmailPartials($site_id)
    {
        return $this->templateEmailRepository->getEmailPartials($site_id);
    }

    public function findFirstEmailNewTemplateEmailByType($type)
    {
        return $this->templateEmailRepository->findFirstEmailNewTemplateEmailByType($type);
    }

}
