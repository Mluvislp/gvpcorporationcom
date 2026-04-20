<?php

namespace App\Traits;

use Illuminate\Mail\Message;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;

trait SendmailTrait
{
    public function sendEmail($to, $subject, $content, $send_from = [], $attachment = '' , $ccTo = [])
    {
        try {
            if (!empty($send_from)) {
                $fromEmail = $send_from['from_email'];
                $fromName  = $send_from['from_brand_name'];

                Mail::send([], [], function (Message $message) use ($fromEmail, $fromName, $to, $subject, $content, $attachment, $ccTo){
                    $message->from($fromEmail, $fromName)
                            ->to($to)
                            ->subject($subject)
                            ->setBody($content, 'text/html');

                    if (!empty($ccTo)) $message->cc($ccTo);

                    if (!empty($attachment)) $message->attach($attachment);
                });
            } else {
                Mail::send([], [], function (Message $message) use ($to, $subject, $content, $attachment){
                    $message->to($to)
                            ->subject($subject)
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
