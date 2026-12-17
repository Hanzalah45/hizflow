<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class HomeController extends Controller
{
    /** Visitors see the public site; people who are signed in go straight to their dashboard. */
    public function __invoke(Request $request): View|RedirectResponse
    {
        // Signed-in people land in the app, unless they followed the "Website" link in the app menu.
        return $request->user() && ! $request->boolean('site') ? redirect()->route('today') : view('site.home');
    }
}
