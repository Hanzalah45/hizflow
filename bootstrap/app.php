<?php

use App\Http\Api\ApiError;
use App\Http\Middleware\ApiAuthenticate;
use App\Http\Middleware\CleanQueryInput;
use App\Http\Middleware\EnsurePlatformAdmin;
use App\Http\Middleware\PrimaryHost;
use App\Http\Middleware\RequireWorkspace;
use App\Http\Middleware\ResolveWorkspace;
use App\Http\Middleware\SecurityHeaders;
use App\Http\Middleware\SetLocale;
use App\Http\Middleware\StripBidiControls;
use App\Http\Middleware\SweepDueRetries;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Exceptions\ThrottleRequestsException;
use Illuminate\Http\Request;
use Illuminate\Routing\Exceptions\InvalidSignatureException;
use Illuminate\Routing\Middleware\SubstituteBindings;
use Illuminate\Session\TokenMismatchException;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpKernel\Exception\AccessDeniedHttpException;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        // Hosted behind a TLS-terminating proxy (Render and similar): trust it so URLs and cookies use https.
        $middleware->trustProxies(at: '*');
        // Someone who is already signed in and opens a guest page (sign-in, sign-up) is sent to Today.
        $middleware->redirectUsersTo('/today');
        // The workspace must be known before route-model binding, so it joins the web group and is ordered ahead of SubstituteBindings.
        $middleware->appendToGroup('web', ResolveWorkspace::class);
        $middleware->prependToPriorityList(before: SubstituteBindings::class, prepend: ResolveWorkspace::class);
        $middleware->alias(['workspace.required' => RequireWorkspace::class, 'api.token' => ApiAuthenticate::class, 'superadmin' => EnsurePlatformAdmin::class]);
        // The token must be read (and the workspace set) before the request limit is counted and before a record is looked up.
        $middleware->prependToPriorityList(before: SubstituteBindings::class, prepend: ApiAuthenticate::class);
        $middleware->append(SecurityHeaders::class);
        $middleware->append(StripBidiControls::class);   // hidden direction characters never reach a saved name or note   // global, so a 404 for an unknown path is covered too
        $middleware->appendToGroup('web', SweepDueRetries::class);
        $middleware->appendToGroup('web', SetLocale::class);   // the page's language: own choice, cookie, browser, English
        $middleware->prependToGroup('web', CleanQueryInput::class);
        $middleware->prependToGroup('web', PrimaryHost::class);   // old domains (SITE_REDIRECT_HOSTS) move to the APP_URL host; web pages only, never the API
        $middleware->appendToGroup('api', SweepDueRetries::class);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        // A form that is sent back after a validation error carries what was typed, but never secrets: they would end up in the session store.
        $exceptions->dontFlash(['current_password', 'password', 'password_confirmation', 'token', 'access_token', 'secret']);
        // A page left open too long: send the person back to the form with what they typed (never passwords) instead of a dead-end page.
        $exceptions->render(function (TokenMismatchException $e, Request $request) {
            if ($request->expectsJson() || $request->is('api/*')) {
                return null;
            }
            if ($request->routeIs('logout')) {
                return redirect()->route('login')->with('status', __('You were signed out.'));
            }

            return redirect()->back(fallback: url('/'))->withInput($request->except('password', 'password_confirmation', 'current_password', '_token'))
                ->with('error', __('Your page was open for too long. Please try again.'));
        });
        // Too many attempts on a form: say how long to wait, on the form itself, instead of a dead-end page.
        $exceptions->render(function (ThrottleRequestsException $e, Request $request) {
            if ($request->expectsJson() || $request->is('api/*') || ! $request->isMethod('POST') || ! $request->headers->get('referer')) {
                return null;
            }
            $wait = (int) ($e->getHeaders()['Retry-After'] ?? 60);

            return redirect()->back()->withInput($request->except('password', 'password_confirmation', 'current_password', '_token'))
                ->with('error', $wait < 90 ? __('Too many attempts. Try again in :count seconds.', ['count' => $wait]) : __('Too many attempts. Try again in :count minutes.', ['count' => (int) ceil($wait / 60)]));
        });
        // An emailed verification link that expired or belongs to someone else: say so and offer a new one.
        $exceptions->render(function (InvalidSignatureException $e, Request $request) {
            if ($request->routeIs('verification.verify') && $request->user()) {
                return redirect()->route('verification.notice')->with('error', __('That link has expired or is not for this account. Ask for a new one below.'));
            }

            return null;
        });
        $exceptions->render(function (AccessDeniedHttpException $e, Request $request) {
            if ($request->routeIs('verification.verify') && $request->user()) {
                return redirect()->route('verification.notice')->with('error', __('That link has expired or is not for this account. Ask for a new one below.'));
            }

            return null;
        });
        // The REST API (/api/v1, token requests) answers every refusal in one shape.
        $exceptions->render(function (ValidationException $e, Request $request) {
            return $request->attributes->get('api') ? ApiError::response(422, 'validation_failed', 'Some fields are not valid.', $e->errors()) : null;
        });
        $exceptions->render(function (NotFoundHttpException $e, Request $request) {
            return $request->attributes->get('api') || $request->is('api/v1/*') ? ApiError::response(404, 'not_found', 'Nothing was found at this address.') : null;
        });
        $exceptions->render(function (AccessDeniedHttpException $e, Request $request) {
            return $request->attributes->get('api') ? ApiError::response(403, 'forbidden', 'Your role does not allow this.') : null;
        });
        $exceptions->render(function (ThrottleRequestsException $e, Request $request) {
            return $request->attributes->get('api') ? ApiError::response(429, 'too_many_requests', 'Too many requests. Wait and try again.', headers: $e->getHeaders()) : null;
        });
        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) => $request->is('api/*') || $request->expectsJson(),
        );
    })->create();
