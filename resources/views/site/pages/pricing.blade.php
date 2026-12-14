@extends('layouts.site')
@section('title', $meta['title'])
@section('description', $meta['description'])

@section('content')
@php
    $signup = config('hizflow.signup_enabled') && ! config('hizflow.public_demo');
    [$trial, $paid] = config('site.plans');
@endphp
<section class="page-hero center">
    <div class="wrap">
        <p class="label">{{ __('Pricing') }}</p>
        @if(config('site.pilot.enabled'))
        <h1>{{ __('Free to try, then a founding pilot') }}</h1>
        <p class="lede">{{ __('Start with 14 free days. If it fits, the first customers can join a founding pilot with setup help. Regular paid plans are not announced yet, and nothing is charged without your written agreement.') }}</p>
        @else
        <h1>{{ __('Free to try. Paid plans are not open yet') }}</h1>
        <p class="lede">{{ __('We would rather say that than print prices for something you cannot buy. When paid plans exist, their prices appear here first, and nothing is charged without your explicit consent.') }}</p>
        @endif
    </div>
</section>

<section class="section" style="padding-top:clamp(2.5rem,5vw,4rem)">
    <div class="wrap">
        <div class="plans">
            <div class="plan">
                <h3>{{ __($trial['name']) }}</h3>
                <div class="price">{{ __($trial['price']) }}</div>
                <p class="fine">{{ __($trial['note']) }}</p>
                <ul class="checks">
                    <li>{{ __('No card needed') }}</li>
                    <li>{{ __('Enquiry capture, scoring, routing and the response clock') }}</li>
                    <li>{{ __('Built-in CRM, pipeline, tasks and reports') }}</li>
                    <li>{{ __('Read-only afterwards, nothing is deleted') }}</li>
                </ul>
                @if($signup)
                    <a class="btn btn-primary btn-lg" href="{{ route('register') }}">{{ __($trial['cta']) }}</a>
                @else
                    <a class="btn btn-primary btn-lg" href="{{ route('site.contact', ['interest' => 'demo']) }}">{{ __('Book a demo') }}</a>
                @endif
                <p class="next">{{ __('Next: create your workspace and add your first enquiry source.') }}</p>
            </div>
            @if(config('site.pilot.enabled'))
            @php($pilot = config('site.pilot'))
            <div class="plan is-featured">
                <h3>{{ __($pilot['name']) }}</h3>
                <div class="price is-text">{{ filled($pilot['price']) ? __($pilot['price']) : __('Price agreed with you') }}</div>
                <p class="fine">{{ __('For :term.', ['term' => __($pilot['term'])]) }} {{ __($pilot['users']) }} {{ __('on the workspace.') }} {{ __('Agreed with you in writing before you pay.') }}</p>
                <ul class="checks">
                    @foreach($pilot['points'] as $point)<li>{{ __($point) }}</li>@endforeach
                </ul>
                <a class="btn btn-primary btn-lg" href="{{ route('site.contact', ['interest' => 'paid_plans']) }}">{{ __('Ask for a pilot place') }}</a>
                <p class="next">{{ __('Next: we reply by email and agree the setup call and terms with you.') }}</p>
            </div>
            @else
            <div class="plan-col is-future">
                <h3>{{ __($paid['name']) }}</h3>
                <div class="price">{{ __($paid['price'] ?? 'Not announced yet') }}</div>
                <p class="fine">{{ __($paid['note']) }}</p>
                <div class="mt-3"><a class="btn btn-line btn-lg" href="{{ route('site.contact', ['interest' => 'paid_plans']) }}">{{ __($paid['cta']) }}</a></div>
            </div>
            @endif
        </div>
    </div>
</section>

<section class="section on-tint">
    <div class="wrap">
        <x-site.section-head no="01" title="{{ __('What each option includes today') }}" />
        <div class="table-wrap">
            <table class="tbl">
                <caption class="visually-hidden">{{ __('Comparison of the free trial and paid plans') }}</caption>
                <thead><tr><th scope="col">{{ __('Capability') }}</th><th scope="col">{{ __('Free trial') }}</th><th scope="col">{{ __('Paid plans') }}</th></tr></thead>
                <tbody>
                    <tr><th scope="row">{{ __('Length') }}</th><td>{{ __('14 days from workspace creation') }}</td><td class="no">{{ __('Not defined yet') }}</td></tr>
                    <tr><th scope="row">{{ __('Card required') }}</th><td>{{ __('No') }}</td><td class="no">{{ __('Not defined yet') }}</td></tr>
                    <tr><th scope="row">{{ __('After the period ends') }}</th><td>{{ __('Workspace becomes read-only; nothing is deleted') }}</td><td class="no">{{ __('Not defined yet') }}</td></tr>
                    <tr><th scope="row">{{ __('Secure enquiry capture, scoring, routing, response clock') }}</th><td class="yes">{{ __('Included') }}</td><td class="no">{{ __('Not defined yet') }}</td></tr>
                    <tr><th scope="row">{{ __('Roles, invitations, audit log') }}</th><td class="yes">{{ __('Included') }}</td><td class="no">{{ __('Not defined yet') }}</td></tr>
                    <tr><th scope="row">{{ __('Workspaces per person') }}</th><td>{{ __('Up to 5') }}</td><td class="no">{{ __('Not defined yet') }}</td></tr>
                    <tr><th scope="row">{{ __('Built-in CRM, pipeline, tasks, CSV, pipeline report') }}</th><td class="yes">{{ __('Included') }}</td><td class="no">{{ __('Not defined yet') }}</td></tr>
                    <tr><th scope="row">{{ __('Rule-based automations') }}</th><td>{{ __('Up to :n', ['n' => config('plans.plans.trial.limits.automations')]) }}</td><td class="no">{{ __('Not defined yet') }}</td></tr>
                    <tr><th scope="row">{{ __('Team members, including pending invitations') }}</th><td>{{ __('Up to :n', ['n' => config('plans.plans.trial.limits.members')]) }}</td><td class="no">{{ __('Not defined yet') }}</td></tr>
                    <tr><th scope="row">{{ __('Enquiries received per month') }}</th><td>{{ __('Up to :n', ['n' => number_format(config('plans.plans.trial.limits.leads_per_month'))]) }}</td><td class="no">{{ __('Not defined yet') }}</td></tr>
                    <tr><th scope="row">{{ __('Enquiry sources (places your enquiries arrive from)') }}</th><td>{{ __('Up to :n', ['n' => config('plans.plans.trial.limits.sources')]) }}</td><td class="no">{{ __('Not defined yet') }}</td></tr>
                    <tr><th scope="row">{{ __('Contacts in the CRM') }}</th><td>{{ __('Up to :n', ['n' => number_format(config('plans.plans.trial.limits.contacts'))]) }}</td><td class="no">{{ __('Not defined yet') }}</td></tr>
                    <tr><th scope="row">{{ __('Connecting your own WhatsApp number') }}</th><td>{{ __('Connect it yourself under Integrations') }}</td><td class="no">{{ __('Not defined yet') }}</td></tr>
                    <tr><th scope="row">{{ __('Support') }}</th><td>{{ __('By email through the contact form, best effort') }}</td><td class="no">{{ __('Not defined yet') }}</td></tr>
                </tbody>
            </table>
        </div>
        <p class="fine mt-3">{{ __('These limits are the ones the product enforces today, read from the same configuration the app uses. A row says "Included" only when the product does it today.') }}</p>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <div class="sec-intro center"><p class="label">{{ __('Questions') }}</p><h2>{{ __('Questions people ask') }}</h2></div>
        <div class="faq">
            <details><summary>{{ __('Do I need a card for the trial?') }}</summary><p>{{ __('No. We do not ask for one and have no way to charge you.') }}</p></details>
            <details><summary>{{ __('What happens after 14 days?') }}</summary><p>{{ __('The workspace becomes read-only. You can still see your enquiries and manage your account. Nothing is deleted.') }}</p></details>
            <details><summary>{{ __('Can I get my data out?') }}</summary><p>{{ __('Enquiries and contacts export as CSV files from inside the app (managers and above can do it), and every person can download the data held about them from the Security page. For deals and activity history, email us through the contact form and we will send it.') }}</p></details>
            <details><summary>{{ __('Is there a contract?') }}</summary><p>{{ __('Nothing to sign for the trial. For the pilot you see the price and the cancellation terms before you pay. Our') }} <a href="{{ route('site.terms') }}">{{ __('draft terms') }}</a> {{ __('cover the trial.') }}</p></details>
        </div>
    </div>
</section>
@include('site.partials.closing')
@endsection
