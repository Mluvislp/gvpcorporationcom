<?php

namespace App\Traits;

use Illuminate\Mail\Message;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;

trait MailTrait
{
    public static function sendEmail($to, $subject, $content, $send_from = [], $attachment = '')
    {
        $content = str_replace('|||DATA_TOKEN|||', callFuncEncryptPhalcon($to), $content);
        if(config('generate.site_environment') == 'local') {
            $to = env('EMAIL_TEST_EMAIL', '');
        }
        /*$to = str_replace('@gvpcorporation.com', '@globalvisacorp.com', $to);
        $send_from['from_email'] = str_replace('@gvpcorporation.com', '@globalvisacorp.com', $send_from['from_email']);
        $send_from['reply_email'] = str_replace('@gvpcorporation.com', '@globalvisacorp.com', $send_from['reply_email']);*/
        try {
            if (!empty($send_from)) {
                $fromEmail = $send_from['from_email'];
                $fromName  = $send_from['from_brand_name'];
                $replyEmail = $send_from['reply_email'];
                $replyName  = $send_from['reply_name'];
                $toName     = $send_from['to_name'];
                Mail::send([], [], function (Message $message) use ($fromEmail, $fromName, $replyEmail, $replyName, $to, $toName, $subject, $content, $attachment){
                    $message->from($fromEmail, $fromName)
                            ->to($to, $toName)
                            ->replyTo($replyEmail, $replyName)
                            ->subject('=?utf-8?B?' . base64_encode(env('EMAIL_SUBJECT_PREFIX', '') .  htmlspecialchars_decode($subject, ENT_QUOTES)) . '?=')
                            ->setBody($content, 'text/html');

                    if (!empty($attachment)) $message->attach($attachment);
                });
            } else {
                Mail::send([], [], function (Message $message) use ($to, $subject, $content, $attachment){
                    $message->to($to)
                            ->subject('=?utf-8?B?' . base64_encode(env('EMAIL_SUBJECT_PREFIX', '') .  htmlspecialchars_decode($subject, ENT_QUOTES)) . '?=')
                            ->setBody($content, 'text/html');

                    if (!empty($attachment)) $message->attach($attachment);
                });
            }

            return [
                'status'  => true,
                'message' => 'Success'
            ];
        } catch (\Exception $e) {
            Log::error('Error sending email: ' . $e->getMessage());

            return [
                'status'  => false,
                'message' => $e->getMessage()
            ];
        }
    }
}
