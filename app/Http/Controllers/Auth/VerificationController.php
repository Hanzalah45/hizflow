<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use Illuminate\Foundation\Auth\EmailVerificationRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class VerificationController extends Controller
{
    public function notice(Request $request): View|RedirectResponse
    {
        return $request->user()->hasVerifiedEmail() ? redirect()->route('today') : view('auth.verify-email');
    }

    /** The emailed link is signed and tied to this user and email: Laravel checks both before this runs. */
    public function verify(EmailVerificationRequest $request): RedirectResponse
    {
        if (! $request->user()->hasVerifiedEmail()) {
            $request->fulfill();
            AuditLog::record('auth.email_verified', $request->user());
        }

        // Nobody to work with yet: go straight to the next step instead of an empty app.
        if (! $request->user()->currentWorkspace() && ! str_contains((string) $request->session()->get('url.intended'), '/invitations/')) {
            return redirect()->route('onboarding.create')->with('status', __('Your email address is verified. Next, create your workspace.'));
        }

        return redirect()->intended(route('today'))->with('status', __('Your email address is verified.'));
    }

    public function resend(Request $request): RedirectResponse
    {
        if ($request->user()->hasVerifiedEmail()) {
            return redirect()->route('today')->with('status', __('Your email address is already verified.'));
        }
        $request->user()->sendEmailVerificationNotification();

        return back()->with('status', __('We sent a new verification link. It can take a minute to arrive.'));
    }
}
