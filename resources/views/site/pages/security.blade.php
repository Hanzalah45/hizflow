@extends('layouts.site')
@section('title', $meta['title'])
@section('description', $meta['description'])

@section('content')
@include('site.partials.page-hero', [
    'label' => __('Security'),
    'title' => __('Security built into every layer'),
    'lede' => __('Your enquiries hold your customers’ details, so HizFlow is built to keep them safe: separate workspaces, signed requests, two-factor sign-in and a full audit log. Everything listed here is covered by an automated test or a setting you can inspect.'),
    'ctas' => false,
])

<nav class="subnav" aria-label="{{ __('On this page') }}"><div class="wrap"><ul><li><a href="#in-place">{{ __('Protection') }}</a></li><li><a href="#hosting">{{ __('Hosting and data') }}</a></li><li><a href="#report">{{ __('Found a vulnerability?') }}</a></li></ul></div></nav>

<section class="section">
    <div class="wrap">
        <div class="sec-intro fsec pv-reveal" id="in-place">
            <p class="label">01</p>
            <h2>{{ __('How HizFlow protects your data') }}</h2>
        </div>
        <ul class="cards pv-reveal">
            <li><span class="ic"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="4" width="8" height="16" rx="2"/><rect x="13" y="4" width="8" height="16" rx="2"/></svg></span><h3>{{ __('Customer separation') }}</h3><p>{{ __('Every query is limited to the signed-in person\'s workspace, and returns nothing when no workspace is known. Another customer\'s record answers “not found”. Tested across enquiries, owners, sources, settings, webhooks, the audit log and every CRM record: contacts, companies, deals, tasks and automations.') }}</p></li>
            <li><span class="ic"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 3 4 6v6c0 5 3.5 8 8 9 4.5-1 8-4 8-9V6Z"/><path d="m9 12 2 2 4-4"/></svg></span><h3>{{ __('Signed intake') }}</h3><p>{{ __('Webhooks need an HMAC-SHA256 signature and a timestamp within five minutes. Signatures are compared in constant time.') }}</p></li>
            <li><span class="ic"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="5" y="11" width="14" height="10" rx="2"/><path d="M8 11V8a4 4 0 0 1 8 0v3"/></svg></span><h3>{{ __('Secrets at rest') }}</h3><p>{{ __('Webhook secrets, CRM credentials and WhatsApp tokens are encrypted. Passwords are hashed. Invitation and reset links store only a hash.') }}</p></li>
            <li><span class="ic"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M15 3h4a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-4M10 17l5-5-5-5M15 12H3"/></svg></span><h3>{{ __('Sign-in protection') }}</h3><p>{{ __('Rate limits on sign-in, signup, password reset and invitations. One identical message for an unknown address and a wrong password, and a reset form that never reveals whether an address has an account.') }}</p></li>
            <li><span class="ic"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="7" y="2" width="10" height="20" rx="2"/><path d="M11 18h2"/></svg></span><h3>{{ __('Two-factor sign-in') }}</h3><p>{{ __('Optional. Turn it on under Account, Security with an authenticator app. Recovery codes are given for a lost phone.') }}</p></li>
            <li><span class="ic"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 6h16v12H4zM4 7l8 6 8-6"/></svg></span><h3>{{ __('Verified email') }}</h3><p>{{ __('Required before the app can be used. Invitations work only for the invited, verified address.') }}</p></li>
            <li><span class="ic"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="9" cy="8" r="3.5"/><path d="M3 20a6 6 0 0 1 12 0M16 4.5a3.5 3.5 0 0 1 0 7M21 20a6 6 0 0 0-4-5.7"/></svg></span><h3>{{ __('Roles') }}</h3><p>{{ __('Viewers read, members work enquiries, admins and owners manage settings and people. A workspace always keeps one owner.') }}</p></li>
            <li><span class="ic"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 20V10M10 20V4M16 20v-7M22 20H2"/></svg></span><h3>{{ __('Plan limits') }}</h3><p>{{ __('Members, sources, contacts, automations and monthly enquiries are limited by plan in the backend, so a limit holds whichever screen or API call tried to pass it.') }}</p></li>
            <li><span class="ic"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M14 3H6a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V9Z"/><path d="M14 3v6h6M8 13h8M8 17h5"/></svg></span><h3>{{ __('Safe CSV') }}</h3><p>{{ __('Contact exports neutralise spreadsheet formulas, and imports validate every row and save nothing from a refused file.') }}</p></li>
            <li><span class="ic"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M8 6h12M8 12h12M8 18h12M4 6h.01M4 12h.01M4 18h.01"/></svg></span><h3>{{ __('Audit log') }}</h3><p>{{ __('Sign-ins, invitations, role changes and removals, plus CRM changes, imports and exports, automations and plan changes, with who and when.') }}</p></li>
            <li><span class="ic"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="4" width="18" height="16" rx="2"/><path d="M3 9h18M7 6.5h.01M10 6.5h.01"/></svg></span><h3>{{ __('Browser protections') }}</h3><p>{{ __('Content-type sniffing off, framing denied, strict referrer and permissions policies, HTTPS-only transport on the hosted site.') }}</p></li>
            <li><span class="ic"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m21 16-9 5-9-5V8l9-5 9 5Z"/><path d="m3 8 9 5 9-5M12 13v8"/></svg></span><h3>{{ __('Dependencies') }}</h3><p>{{ __('Checked with') }} <span class="mono">{{ __('composer audit') }}</span> {{ __('and') }} <span class="mono">{{ __('npm audit') }}</span>{{ __(' on every change, before it is released.') }}</p></li>
            <li><span class="ic"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m8 9-4 3 4 3M16 9l4 3-4 3M14 5l-4 14"/></svg></span><h3>{{ __('Content-Security-Policy') }}</h3><p>{{ __('Set on every page. Only the app\'s own script files, and inline scripts that carry the page\'s random nonce, can run.') }}</p></li>
            <li><span class="ic"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 3v12M7 10l5 5 5-5M5 21h14"/></svg></span><h3>{{ __('Privacy requests') }}</h3><p>{{ __('Admins can look up one person by email or phone, download everything held about them, or erase it, under Settings, Privacy requests.') }}</p></li>
            <li><span class="ic"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="4" y="11" width="16" height="10" rx="2"/><path d="M8 11V7a4 4 0 0 1 8 0v4"/></svg></span><h3>{{ __('Secure sessions') }}</h3><p>{{ __('Session cookies are HTTPS-only and hidden from page scripts, and a new session starts at every sign-in.') }}</p></li>
        </ul>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <div class="band on-dark fsec" id="hosting">
            <div class="sec-intro">
                <p class="label">02</p>
                <h2>{{ __('Hosting and data') }}</h2>
            </div>
            <ul class="ruled">
                <li><span>{{ __('Region') }}</span><p>{{ __('The app and its database run in Frankfurt, Germany, inside the EU.') }}</p></li>
                <li><span>{{ __('In transit') }}</span><p>{{ __('HTTPS only, enforced with HSTS for a year, a strict content security policy and no third-party scripts.') }}</p></li>
                <li><span>{{ __('Backups') }}</span><p>{{ __('Continuous encrypted database backups with point-in-time recovery for the last 3 days. Health checks alert us when something fails.') }}</p></li>
                <li><span>{{ __('Secrets') }}</span><p>{{ __('Connection tokens, such as a WhatsApp token, belong to one workspace and are stored encrypted.') }}</p></li>
                <li><span>{{ __('Your data') }}</span><p>{{ __('Export enquiries and contacts any time. Admins can download or erase everything held about one person under Settings, Privacy requests.') }}</p></li>
            </ul>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <div class="feature-article fsec pv-reveal" id="report">
            <div><p class="label">{{ __('Disclosure') }}</p><h2 style="margin-top:0.875rem">{{ __('Found a vulnerability?') }}</h2></div>
            <div><p class="muted">{{ __('Tell us through the') }} <a href="{{ route('site.contact', ['interest' => 'question']) }}">contact form</a> {{ __('and give us reasonable time to fix it before you publish. We will not take legal action against good-faith research.') }}</p></div>
        </div>
    </div>
</section>
@include('site.partials.closing')
@endsection
