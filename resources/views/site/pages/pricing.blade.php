@extends('layouts.site')
@section('title', $meta['title'])
@section('description', $meta['description'])

@section('content')
@php
    $cfg = config('plans.plans');
    $sym = config('plans.currency.symbol', '£');
    $n = fn ($v) => $v === null ? __('No limit') : number_format($v);
@endphp
<section class="page-hero center">
    <div class="wrap">
        <p class="label">{{ __('Pricing') }}</p>
        <h1>{{ __('Simple pricing for teams that answer fast') }}</h1>
        <p class="lede">{{ __('One price per workspace, not per seat. Start with 14 free days and no card. The trial includes every feature, also the Growth-only ones: WhatsApp alerts and custom roles.') }}</p>
    </div>
</section>

<section class="section" style="padding-top:clamp(2rem,4vw,3rem)">
    <div class="wrap">
        @include('site.partials.plan-cards', ['uid' => 'pricing'])
    </div>
</section>

<section class="section on-tint pricing-compare">
    <div class="wrap">
        <div class="sec-intro center"><p class="label">{{ __('Compare plans') }}</p><h2>{{ __('What each plan includes') }}</h2></div>
        <div class="table-wrap">
            <table class="tbl">
                <caption class="visually-hidden">{{ __('Comparison of the Starter, Growth and Larger teams plans') }}</caption>
                <thead><tr><th scope="col"></th><th scope="col">{{ __('Starter') }}</th><th scope="col">{{ __('Growth') }}</th><th scope="col">{{ __('Larger teams') }}</th></tr></thead>
                <tbody>
                    <tr class="grp"><th colspan="4">{{ __('Limits') }}</th></tr>
                    <tr><th scope="row">{{ __('Price per month') }}</th><td>{{ $sym }}{{ $cfg['starter']['price']['month'] }}</td><td>{{ $sym }}{{ $cfg['growth']['price']['month'] }}</td><td>{{ __('Agreed with you') }}</td></tr>
                    <tr><th scope="row">{{ __('Price per year') }}</th><td>{{ $sym }}{{ number_format($cfg['starter']['price']['year']) }}</td><td>{{ $sym }}{{ number_format($cfg['growth']['price']['year']) }}</td><td>{{ __('Agreed with you') }}</td></tr>
                    <tr><th scope="row">{{ __('People, including pending invitations') }}</th><td>{{ $n($cfg['starter']['limits']['members']) }}</td><td>{{ $n($cfg['growth']['limits']['members']) }}</td><td>{{ __('Agreed with you') }}</td></tr>
                    <tr><th scope="row">{{ __('Enquiries received per month') }}</th><td>{{ $n($cfg['starter']['limits']['leads_per_month']) }}</td><td>{{ $n($cfg['growth']['limits']['leads_per_month']) }}</td><td>{{ __('Agreed with you') }}</td></tr>
                    <tr><th scope="row">{{ __('Enquiry sources') }}</th><td>{{ $n($cfg['starter']['limits']['sources']) }}</td><td>{{ $n($cfg['growth']['limits']['sources']) }}</td><td>{{ __('Agreed with you') }}</td></tr>
                    <tr><th scope="row">{{ __('Contacts in the CRM') }}</th><td>{{ $n($cfg['starter']['limits']['contacts']) }}</td><td>{{ $n($cfg['growth']['limits']['contacts']) }}</td><td>{{ __('Agreed with you') }}</td></tr>
                    <tr><th scope="row">{{ __('Automations') }}</th><td>{{ $n($cfg['starter']['limits']['automations']) }}</td><td>{{ $n($cfg['growth']['limits']['automations']) }}</td><td>{{ __('Agreed with you') }}</td></tr>
                    <tr class="grp"><th colspan="4">{{ __('Response') }}</th></tr>
                    <tr><th scope="row">{{ __('Scoring with rules you can read and change') }}</th><td class="yes"><span class="visually-hidden">{{ __('Included') }}</span></td><td class="yes"><span class="visually-hidden">{{ __('Included') }}</span></td><td class="yes"><span class="visually-hidden">{{ __('Included') }}</span></td></tr>
                    <tr><th scope="row">{{ __('Routing by area, type of work and daily capacity') }}</th><td class="yes"><span class="visually-hidden">{{ __('Included') }}</span></td><td class="yes"><span class="visually-hidden">{{ __('Included') }}</span></td><td class="yes"><span class="visually-hidden">{{ __('Included') }}</span></td></tr>
                    <tr><th scope="row">{{ __('Reply deadlines, escalation and manager alerts') }}</th><td class="yes"><span class="visually-hidden">{{ __('Included') }}</span></td><td class="yes"><span class="visually-hidden">{{ __('Included') }}</span></td><td class="yes"><span class="visually-hidden">{{ __('Included') }}</span></td></tr>
                    <tr><th scope="row">{{ __('Duplicate linking and spam holding') }}</th><td class="yes"><span class="visually-hidden">{{ __('Included') }}</span></td><td class="yes"><span class="visually-hidden">{{ __('Included') }}</span></td><td class="yes"><span class="visually-hidden">{{ __('Included') }}</span></td></tr>
                    <tr><th scope="row">{{ __('WhatsApp alerts to your team') }}</th><td class="no"><span class="visually-hidden">{{ __('Not included') }}</span></td><td class="yes"><span class="visually-hidden">{{ __('Included') }}</span></td><td class="yes"><span class="visually-hidden">{{ __('Included') }}</span></td></tr>
                    <tr class="grp"><th colspan="4">{{ __('CRM and reports') }}</th></tr>
                    <tr><th scope="row">{{ __('Contacts, companies, deals, pipeline and tasks') }}</th><td class="yes"><span class="visually-hidden">{{ __('Included') }}</span></td><td class="yes"><span class="visually-hidden">{{ __('Included') }}</span></td><td class="yes"><span class="visually-hidden">{{ __('Included') }}</span></td></tr>
                    <tr><th scope="row">{{ __('Calls, email and WhatsApp on the enquiry record') }}</th><td class="yes"><span class="visually-hidden">{{ __('Included') }}</span></td><td class="yes"><span class="visually-hidden">{{ __('Included') }}</span></td><td class="yes"><span class="visually-hidden">{{ __('Included') }}</span></td></tr>
                    <tr><th scope="row">{{ __('Response, source and pipeline reports') }}</th><td class="yes"><span class="visually-hidden">{{ __('Included') }}</span></td><td class="yes"><span class="visually-hidden">{{ __('Included') }}</span></td><td class="yes"><span class="visually-hidden">{{ __('Included') }}</span></td></tr>
                    <tr><th scope="row">{{ __('CSV import and export') }}</th><td class="yes"><span class="visually-hidden">{{ __('Included') }}</span></td><td class="yes"><span class="visually-hidden">{{ __('Included') }}</span></td><td class="yes"><span class="visually-hidden">{{ __('Included') }}</span></td></tr>
                    <tr class="grp"><th colspan="4">{{ __('Team and security') }}</th></tr>
                    <tr><th scope="row">{{ __('Owner, Admin, Manager, Member and Viewer roles') }}</th><td class="yes"><span class="visually-hidden">{{ __('Included') }}</span></td><td class="yes"><span class="visually-hidden">{{ __('Included') }}</span></td><td class="yes"><span class="visually-hidden">{{ __('Included') }}</span></td></tr>
                    <tr><th scope="row">{{ __('Custom roles') }}</th><td class="no"><span class="visually-hidden">{{ __('Not included') }}</span></td><td class="yes"><span class="visually-hidden">{{ __('Included') }}</span></td><td class="yes"><span class="visually-hidden">{{ __('Included') }}</span></td></tr>
                    <tr><th scope="row">{{ __('Two-factor sign-in and a full audit log') }}</th><td class="yes"><span class="visually-hidden">{{ __('Included') }}</span></td><td class="yes"><span class="visually-hidden">{{ __('Included') }}</span></td><td class="yes"><span class="visually-hidden">{{ __('Included') }}</span></td></tr>
                    <tr><th scope="row">{{ __('Data hosted in Frankfurt, Germany') }}</th><td class="yes"><span class="visually-hidden">{{ __('Included') }}</span></td><td class="yes"><span class="visually-hidden">{{ __('Included') }}</span></td><td class="yes"><span class="visually-hidden">{{ __('Included') }}</span></td></tr>
                    <tr><th scope="row">{{ __('Support') }}</th><td>{{ __('Email') }}</td><td>{{ __('Email, with a setup call') }}</td><td>{{ __('Email, with a setup call') }}</td></tr>
                </tbody>
            </table>
        </div>
        <p class="fine mt-3">{{ __('Prices are per workspace and exclude VAT. The limits shown are the ones the product applies.') }}</p>
        <p class="fine mt-3"><b>{{ __('Card payment online is not switched on yet.') }}</b> {{ __('To move to a paid plan, choose it under Billing in the app. We confirm the plan, the price and how you pay by email before anything is charged.') }}</p>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <div class="sec-intro center"><p class="label">{{ __('Questions') }}</p><h2>{{ __('Pricing questions') }}</h2></div>
        <div class="faq">
            <details><summary>{{ __('Do I need a card for the trial?') }}</summary><p>{{ __('No. Create a workspace and use every feature for 14 days. You only choose a plan if you want to keep going. After the trial, WhatsApp alerts and custom roles are part of Growth.') }}</p></details>
            <details><summary>{{ __('What happens when the trial ends?') }}</summary><p>{{ __('If you have not chosen a plan, the workspace becomes read-only. You can still sign in, see your enquiries and export your data. Nothing is deleted straight away.') }}</p></details>
            <details><summary>{{ __('How do I upgrade or change plan?') }}</summary><p>{{ __('Open Billing inside the app and choose a plan. We confirm the plan, the price and how you pay by email before anything is charged. Moving between Starter and Growth works the same way.') }}</p></details>
            <details><summary>{{ __('What if we reach a monthly limit?') }}</summary><p>{{ __('You can see your usage on the Billing page at any time. Enquiries above the monthly limit are not accepted until the next month or a move to a bigger plan, and the form or tool that sent them gets a clear message, so nothing disappears silently.') }}</p></details>
            <details><summary>{{ __('Can I cancel?') }}</summary><p>{{ __('Yes. Monthly plans can be cancelled at any time and end at the close of the month you have paid for. Yearly plans end at the close of the paid year. You keep access to export your data.') }}</p></details>
            <details><summary>{{ __('Do prices include VAT?') }}</summary><p>{{ __('No. Prices are shown without VAT. VAT is added where the law requires it, based on where your business is.') }}</p></details>
            <details><summary>{{ __('Are WhatsApp and email messages included?') }}</summary><p>{{ __('Emails HizFlow sends for you are included. If you connect your own WhatsApp Business number, Meta charges you for messages under your own account.') }}</p></details>
            <details><summary>{{ __('Can I get my data out?') }}</summary><p>{{ __('Yes. Enquiries and contacts export as CSV files from inside the app, and admins can download or erase everything held about one person under Settings, Privacy requests.') }}</p></details>
        </div>
    </div>
</section>
@include('site.partials.closing')
@endsection
