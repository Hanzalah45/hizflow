@extends('layouts.site')
@section('title', $meta['title'])
@section('description', $meta['description'])

@section('content')
<section class="page-hero">
    <div class="wrap">
        <p class="label">{{ __('About') }}</p>
        <h1>{{ __('Small software, honest about itself') }}</h1>
        <p class="lede">HizFlow is built by {{ config('site.company') }}. It does one job well: get each new enquiry to the right person quickly, and make the speed visible.</p>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <div class="sec-intro">
            <p class="label">{{ __('What we believe') }}</p>
            <h2>{{ __('Five rules the product and this site follow') }}</h2>
        </div>
        <ul class="values">
            <li><b>{{ __('Explain every decision') }}</b><p>{{ __('A score, a route or a held enquiry always comes with its reason, so a person can disagree with it.') }}</p></li>
            <li><b>{{ __('Label what is simulated') }}</b><p>{{ __('If something has only been tested with fake responses, the product and this site say so.') }}</p></li>
            <li><b>{{ __('No invented proof') }}</b><p>{{ __('There are no logos, testimonials, ratings or statistics here, because we have none we could stand behind.') }}</p></li>
            <li><b>{{ __('Keep customers apart') }}</b><p>{{ __('Isolation is a tested rule of the data layer, not a sentence in a policy.') }}</p></li>
            <li><b>{{ __('Ask before charging') }}</b><p>{{ __('Nothing is billed without explicit consent.') }}</p></li>
        </ul>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <div class="band on-dark">
            <div class="split">
                <div>
                    <p class="label">{{ __('Where it stands') }}</p>
                    <p class="statement" style="margin-top:1rem">{{ __('Early, working, and not yet proven by paying customers.') }}</p>
                </div>
                <div class="stack-lg">
                    <p>{{ __('HizFlow has a free trial, a public demo and an automated test suite. It does not yet have a roster of customers, a third-party security audit or a live-verified WhatsApp connection, and we would rather you heard that from us.') }}</p>
                    <p>{{ __('HizFlow now includes a built-in CRM in an early form. Where it goes next (better forecasting, a visual workflow builder, email sync) is a plan, listed as such on the') }} <a href="{{ route('site.availability') }}" style="color:#9fe0bf">{{ __('availability page') }}</a>{{ __(', not a feature.') }}</p>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <div class="founder">
            <img src="{{ asset('images/founder/hanzalah-400.webp') }}" srcset="{{ asset('images/founder/hanzalah-400.webp') }} 400w, {{ asset('images/founder/hanzalah-800.webp') }} 800w" sizes="(min-width: 800px) 352px, 70vw" width="400" height="500" alt="Hanzalah Sohail, founder of HizFlow" loading="lazy">
            <div>
                <p class="label">{{ __('Who builds it') }}</p>
                <h2 style="margin:0.875rem 0 1.25rem">Hanzalah Sohail, {{ __('founder') }}</h2>
                <p class="lede">I am a software developer with about five years of experience, mostly in Laravel and PHP. I build and run HizFlow myself.</p>
                <p>If you write to us, you reach the person who wrote the code.</p>
                <div class="cta-row" style="margin-top:1.75rem"><a class="btn btn-primary" href="{{ route('site.contact') }}">{{ __('Talk to us') }}</a></div>
            </div>
        </div>
    </div>
</section>
@endsection
