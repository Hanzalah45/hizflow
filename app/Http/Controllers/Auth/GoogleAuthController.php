<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Laravel\Socialite\Facades\Socialite;
use Throwable;

/**
 * Sign in or sign up with Google. Google proves the person owns the address, so a new account starts verified.
 * An existing account with the same address is linked to the Google account on first use. Two-step sign-in still applies.
 */
class GoogleAuthController extends Controller
{
    public static function enabled(): bool
    {
        return filled(config('services.google.client_id')) && filled(config('services.google.client_secret')) && ! config('hizflow.public_demo');
    }

    public function redirect(Request $request): RedirectResponse
    {
        abort_unless(self::enabled(), 404);
        $request->session()->put('google_intent', $request->query('intent') === 'signup' ? 'signup' : 'login');

        return Socialite::driver('google')->scopes(['openid', 'email', 'profile'])->with(['prompt' => 'select_account'])->redirect();
    }

    public function callback(Request $request): RedirectResponse
    {
        abort_unless(self::enabled(), 404);
        $back = $request->session()->pull('google_intent') === 'signup' && $this->signupOpen() ? 'register' : 'login';

        if ($request->filled('error')) {
            return redirect()->route($back)->with('error', __('Google sign-in was cancelled. Try again, or use your email and password.'));
        }

        try {
            $google = Socialite::driver('google')->user();
        } catch (Throwable $e) {
            report($e);

            return redirect()->route($back)->with('error', __('We could not sign you in with Google. Please try again.'));
        }

        $email = mb_strtolower(trim((string) $google->getEmail()));
        $verified = filter_var($google->user['email_verified'] ?? $google->user['verified_email'] ?? false, FILTER_VALIDATE_BOOLEAN);
        if ($email === '' || ! $verified) {
            return redirect()->route($back)->with('error', __('Your Google account has no confirmed email address, so it cannot be used here.'));
        }

        $user = User::where('google_id', (string) $google->getId())->first() ?? User::whereRaw('lower(email) = ?', [$email])->first();

        if (! $user) {
            if (! $this->signupOpen()) {
                return redirect()->route('login')->with('error', __('No account uses this Google address. Ask your admin for an invitation.'));
            }
            $name = trim((string) ($google->getName() ?: Str::before($email, '@')));
            $user = User::create(['name' => Str::limit($name, 120, ''), 'email' => $email, 'password' => Str::password(40)]);
            $user->forceFill(['google_id' => (string) $google->getId(), 'email_verified_at' => now()])->save();
            AuditLog::record('auth.registered', $user, null, ['via' => 'google']);
        } else {
            $user->forceFill([
                'google_id' => $user->google_id ?: (string) $google->getId(),
                'email_verified_at' => $user->email_verified_at ?? now(),
            ])->save();
        }

        if ($user->hasTwoFactor()) {
            $request->session()->regenerate();
            $request->session()->put('two_factor', ['user' => $user->getKey(), 'remember' => false, 'until' => now()->addMinutes(10)->timestamp, 'failed' => 0]);

            return redirect()->route('two-factor.challenge');
        }

        Auth::login($user);
        $request->session()->regenerate();
        AuditLog::record('auth.login', $user, null, ['via' => 'google'], $user->currentWorkspace());

        return redirect()->intended(route('today'));
    }

    private function signupOpen(): bool
    {
        return (bool) config('hizflow.signup_enabled');
    }
}
