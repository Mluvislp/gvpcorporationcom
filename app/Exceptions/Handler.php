<?php

namespace App\Exceptions;

use App\Mail\ExceptionOccured;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Foundation\Exceptions\Handler as ExceptionHandler;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Throwable;

class Handler extends ExceptionHandler
{
    /**
     * A list of the exception types that are not reported.
     *
     * @var array<int, class-string<Throwable>>
     */
    protected $dontReport = [
        //
    ];

    /**
     * A list of the inputs that are never flashed for validation exceptions.
     *
     * @var array<int, string>
     */
    protected $dontFlash = [
        'current_password',
        'password',
        'password_confirmation',
    ];

    /**
     * Register the exception handling callbacks for the application.
     *
     * @return void
     */
    public function register()
    {
        $this->reportable(function (Throwable $e) {
            $this->sendEmail($e);
        });
    }

    public function sendEmail(Throwable $exception)
    {
        try {
            $content['message'] = $exception->getMessage();
            $content['file']    = $exception->getFile();
            $content['line']    = $exception->getLine();
            $content['trace']   = $exception->getTrace();

            $content['url']        = request()->url();
            $content['body']       = request()->all();
            $content['ip']         = request()->ip();
            $content['user_agent'] = request()->userAgent();

            if (config('generate.site_environment') == 'sandbox') {
                $sendTo = config('generate.site_dev_email');
            } else {
                $sendTo = config('generate.site_error_group_email');
            }

            switch (config('generate.site_environment')){
                case 'live' :
                    $sendTo = config('generate.site_error_group_email');
                    break;
                case 'sandbox' :
                    $sendTo = config('generate.site_dev_email');
                    break;
                case 'local' :
                    $sendTo = config('generate.site_dev_email');
                    break;
            }

            Mail::to($sendTo)->send(new ExceptionOccured($content));

        } catch (Throwable $exception) {
            Log::error($exception);
        }
    }

    public function render($request, Throwable $exception)
    {
        if ($exception instanceof ModelNotFoundException || $exception instanceof NotFoundHttpException) {
            return redirect('/pagenotfound.html');
        }

        return parent::render($request, $exception);
    }
}
