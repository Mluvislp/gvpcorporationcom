<?php

namespace App\Repositories;

use App\Models\GlobalVisaCorp\NewTemplateEmail;
use App\Models\VisaTemplateEmail;
use Illuminate\Support\Facades\DB;

class TemplateEmailRepository
{
    public function getEmailPartials($site_id)
    {
        $email_header = VisaTemplateEmail::on(ReturnConnect($site_id));

        if ($site_id == 6) $email_header = DB::connection(ReturnConnect($site_id))->table('new_template_email');

        $email_header = $email_header->where('email_type', 'EMAIL_HEADER')->where('email_status', "Y")->first();
        $email_footer = VisaTemplateEmail::on(ReturnConnect($site_id));

        if ($site_id == 6) $email_footer = DB::connection(ReturnConnect($site_id))->table('new_template_email');

        $email_footer = $email_footer->where('email_type', 'EMAIL_FOOTER')->where('email_status', "Y")->first();

        if (!$email_header || !$email_footer) {
            return [
                'status'  => false,
                'message' => 'Header or footer notfound !'
            ];
        }
        return [
            'status' => true,
            'data'   => [
                'header_content' => $email_header->email_content,
                'footer_content' => $email_footer->email_content,
            ]
        ];
    }

    public function findFirstEmailNewTemplateEmailByType($type)
    {
        $template = NewTemplateEmail::query()->where([ 'email_type' => $type ])->first();
        if ($template) {
            return $template;
        }
        return false;
    }

    public function findByType($site_id, $emailType)
    {
        return VisaTemplateEmail::on(ReturnConnect($site_id))->where('email_type', $emailType)->first();
    }
}
