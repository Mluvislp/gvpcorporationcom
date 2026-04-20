<?php

namespace App\Services;
class EmailOrderService
{
    public function completeHtml($email, $site_info)
    {
        $html = $email['header_content'] . $email['content'] . $email['footer_content'];

        $html = str_replace([
            "|||URL_SITE|||",
            "|||URL_SITE_PAYMENT|||",
            "|||EMAIL_PRE_HEADER|||",
        ], [
            $site_info['url_site'],
            $site_info['url_site'] . '/make-payment',
            $email['pre_header']
        ], $html);

        $check_list_replace = config('globalvariable.txt_config_url');

        foreach ($check_list_replace as $key => $item) {
            $html = str_replace($key, $item, $html);
        }

        return $html;
    }
}
