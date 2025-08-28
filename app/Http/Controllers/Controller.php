<?php

namespace App\Http\Controllers;

use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Routing\Controller as BaseController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\View;

class Controller extends BaseController
{
    use AuthorizesRequests, ValidatesRequests;

    public $pageUrl = '';
    public $pageTitle = '';
    public $pageSubtitle = '';
    public $leftMenuActive = '';
    public $pageBreadcrumb = [];

    public function __construct() {
        View::share('pageUrl', $this->pageUrl);
        View::share('pageTitle', $this->pageTitle);
        View::share('pageSubtitle', $this->pageSubtitle);
        View::share('leftMenuActive', $this->leftMenuActive);
        View::share('pageBreadcrumb', $this->pageBreadcrumb);
        $this->middleware(function($request, $next){
            View::share('user', Auth::user());

            return $next($request);
        });
    }
}
