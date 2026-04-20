<?php

namespace App\Mail;

use Carbon\Carbon;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class ExceptionOccured extends Mailable
{
    use Queueable, SerializesModels;

    public $content;

    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct($content)
    {
        $this->content = $content;
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        $now = Carbon::now();
        $now->setTimezone('Asia/Bangkok');
        $subject = "gvpcorporation.com Exception Occurred ".$now;

        return $this->from('noreply@globalvisacorp.com', 'GVP')
                    ->subject($subject)
                    ->view('Emails.exception')
                    ->with('content', $this->content);
    }
}
