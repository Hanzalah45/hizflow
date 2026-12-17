@extends('layouts.site')
@section('title', $meta['title'])
@section('description', $meta['description'])

@php
    $product = config('app.name');
    $L = fn (string $k) => \App\Site\LegalFacts::html($k);
    $extra = (array) config('site.subprocessors', []);
@endphp

@section('content')
@include('site.partials.draft-banner')
<header class="article-head">
    <div class="wrap">
        <div class="inner">
            <p class="label">{{ __('Legal') }}</p>
            <h1>{{ __('Sub-processors') }}</h1>
        </div>
    </div>
</header>
<div class="wrap">
    <div class="legal-wrap" style="grid-template-columns:minmax(0,1fr)">
        
        <section class="legal-text"><div class="wrap prose">
        <p>{!! __('These are the companies that handle businesses\' data on behalf of :product. They are bound to terms no weaker than our', ['product' => $product]) !!} <a href="{{ route('site.dpa') }}">{{ __('data processing terms') }}</a>{{ __('. We tell customers by email at least 30 days before adding or replacing one.') }}</p>

        <div class="table-wrap" tabindex="0">
            <table class="tbl">
                <thead><tr><th>{{ __('Company') }}</th><th>{{ __('What it does for us') }}</th><th>{{ __('Data it can see') }}</th><th>{{ __('Where') }}</th></tr></thead>
                <tbody>
                    <tr>
                        <td>{!! $L('hosting') !!}</td>
                        <td>{{ __('Runs the application and stores the data') }}</td>
                        <td>{{ __('Everything a workspace stores, encrypted in transit') }}</td>
                        <td>{!! __('Company in the USA; data stored in :hosting_country', ['hosting_country' => $L('hosting_country')]) !!}</td>
                    </tr>
                    <tr>
                        <td>{!! $L('mail_provider') !!}</td>
                        <td>{{ __('Sends sign-in, alert and booking emails') }}</td>
                        <td>{{ __('Recipient address and the text of the email') }}</td>
                        <td>{{ __('France (EU)') }}</td>
                    </tr>
                    <tr>
                        <td>Cloudflare, Inc.</td>
                        <td>{{ __('Domain name, secure connection and protection against attacks') }}</td>
                        <td>{{ __('IP addresses, request details and the traffic that passes through') }}</td>
                        <td>{{ __('Company in the USA; global network') }}</td>
                    </tr>
                    <tr>
                        <td>OpenAI or Anthropic</td>
                        <td>{{ __('Suggests a category or a reply draft (optional AI features)') }}</td>
                        <td>{{ __('The text of an enquiry') }}</td>
                        <td>{{ __('USA. Only for a workspace that uses our AI account, after we tell you') }}</td>
                    </tr>
                    @foreach ($extra as $p)
                        <tr>
                            <td>{{ $p['name'] ?? '' }}</td><td>{{ $p['purpose'] ?? '' }}</td><td>{{ $p['data'] ?? '' }}</td><td>{{ $p['location'] ?? '' }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <p>{{ __('Services a customer connects themselves (WhatsApp, Zoom, Slack, a CRM, a calendar, their own AI key) are the customer\'s own providers, not ours, and are not listed here. Stripe will be added here before paid plans are switched on.') }}</p>
        <p>{{ __('List last updated') }}: {{ config('site.legal_updated') }}. <a href="{{ route('site.dpa.download') }}">{{ __('Download the data processing terms') }}</a>.</p>
    
        </div></section>
    </div>
</div>
@endsection
