<?php

namespace App\Repositories\GvpCorporation;

use App\Models\GvpCorporation\GvpTemplateEmail;

class TemplateEmailRepository
{
    const EMAIL = 'EMAIL';
    const PDF = 'PDF';
    const VIEW = 'VIEW';

    const logoUrl = 'frontend/images/logo.svg';
    const logoReceiptUrl = 'frontend/images/logo.png';

    public function getEmailByType($type){
        $templateEmail = GvpTemplateEmail::query()->where('email_type', '=', $type)->first();
        if (!$templateEmail) {
            return array('success' => false, 'content' => '');
        }
        $content = $templateEmail->email_content;
        $subject = $templateEmail->email_subject;
        $subject_admin = $templateEmail->email_subject_admin;
        $pre_header = $templateEmail->email_pre_header;
        $content = $this->completeContentTemplate($content, 'EMAIL', $pre_header);
        return array('success' => true, 'subject' => $subject, 'content' => $content, 'subject_admin' => $subject_admin);
    }

    public function findByTypeAndLanguage($emailType) {
        return GvpTemplateEmail::query()->where('email_type', '=', $emailType)->first();
    }

    private function completeContentTemplate($content, $type, $pre_header){
        $type = (!isset($type)
                 || !is_string($type)
                 || !in_array($type, array(self::EMAIL, self::PDF, self::VIEW))) ? self::EMAIL : strtoupper(trim($type));

        $headerMsg = '';
        $footerMsg = '';
        if ($type == self::PDF) {
            $headerAddress = self::findByTypeAndLanguage('PDF_HEADER_ADDRESS');
            if ($headerAddress) {
                $content = str_replace("|||PDF_HEADER_ADDRESS|||",
                    $headerAddress ? config('generate.style_pdf') . $headerAddress->email_content : ""
                    , $content);
            } else {
                $content = str_replace("|||PDF_HEADER_ADDRESS|||", "", $content);
            }

            $footerAddress = self::findByTypeAndLanguage('PDF_FOOTER_ADDRESS');
            if ($footerAddress) {
                $content = str_replace("|||PDF_FOOTER_ADDRESS|||", $footerAddress->email_content, $content);
            } else {
                $content = str_replace("|||PDF_FOOTER_ADDRESS|||", "", $content);
            }
        } else if ($type == self::EMAIL) {
            $headerMsg = '';
            $header = self::findByTypeAndLanguage('EMAIL_HEADER');
            if ($header) {
                $headerMsg = str_replace("|||EMAIL_PRE_HEADER|||", $pre_header, $header->email_content);
            }

            $footerMsg = '';
            $footer = self::findByTypeAndLanguage('EMAIL_FOOTER');
            if ($footer) {
                $footerMsg = $footer->email_content;
                $footerMsg = str_replace("|||YEAR|||", date("Y"), $footerMsg);
            }
            $headerMsg = str_replace("|||LOGO_URL|||", self::logoUrl, $headerMsg);
        }
        $content = $headerMsg . $content . $footerMsg;
        $content = str_replace("|||YEAR|||", date("Y"), $content);
        $content = str_replace("|||DOMAIN_SITE|||", config('app.url'), $content);
        return $content;
    }
}
