<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * One home for the site: a page opened on an old domain (SITE_REDIRECT_HOSTS, for example hizflow.com) answers one permanent
 * redirect to the same path on the APP_URL host. Only GET and HEAD move. Form posts, webhooks and the API keep working on the
 * old domain, so an integration that still points there is never broken.
 */
class PrimaryHost
{
    public function handle(Request $request, Closure $next): Response
    {
        $from = config('site.redirect_hosts', []);
        $to = parse_url((string) config('app.url'), PHP_URL_HOST);

        if ($from && $to && in_array(strtolower($request->getHost()), $from, true) && strtolower($request->getHost()) !== strtolower($to)
            && in_array($request->getMethod(), ['GET', 'HEAD'], true)) {
            return redirect()->away('https://'.$to.$request->getRequestUri(), 301);
        }

        return $next($request);
    }
}
