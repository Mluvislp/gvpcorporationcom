<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\VisaCorp\PaymentShortcut;
use App\Services\ShortenlinkService;

class ShortenlinkController extends Controller
{
    private $shortenlinkService;

    public function __construct(ShortenlinkService $shortenlinkService)
    {
        $this->shortenlinkService = $shortenlinkService;
    }

    public function index($shorten_key){
        $link = PaymentShortcut::where('shortcut', $shorten_key)->first();
        if($link) {
            $link = $link->redirect_url;
            foreach ($_GET as $key => $item) {
                $link = $this->shortenlinkService->addParamToUrl($link, $key, $item);
            }
            return redirect($link);
        } else {
            return redirect()->route('notfound');
        }
    }
}
