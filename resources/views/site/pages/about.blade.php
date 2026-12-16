@extends('layouts.site')
@section('title', $meta['title'])
@section('description', $meta['description'])

@section('content')
<section class="page-hero">
    <div class="wrap">
        <p class="label">{{ __('About') }}</p>
        <h1>{{ __('We build software that answers the customer first') }}</h1>
        <p class="lede">{{ __('HizFlow helps service businesses reply to every new enquiry quickly, with a named owner and a clear deadline, so good work is not lost to slow replies.') }}</p>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <div class="split">
            <div>
                <p class="label">{{ __('Why HizFlow exists') }}</p>
                <h2 style="margin-top:0.875rem">{{ __('Most enquiries are lost in the gap between “someone will reply” and a reply') }}</h2>
            </div>
            <div class="stack-lg">
                <p class="lede">{{ __('Plumbers, clinics, salons and letting agents get enquiries from forms, ads and WhatsApp all day. When nobody owns an enquiry, everybody assumes somebody else answered it. By then the customer has booked someone else.') }}</p>
                <p>{{ __('HizFlow gives every enquiry one owner and a time to reply the moment it arrives. If the time runs out, it moves to the next person and a manager hears about it. Every step is kept on the record, so a team can see how fast it really answers and fix what slows it down.') }}</p>
            </div>
        </div>
    </div>
</section>

<section class="section on-tint">
    <div class="wrap">
        <div class="sec-intro">
            <p class="label">{{ __('How we work') }}</p>
            <h2>{{ __('Five principles behind the product') }}</h2>
        </div>
        <ul class="values">
            <li><b>{{ __('Explain every decision') }}</b><p>{{ __('A score, a route or a held enquiry always comes with its reason, so a person can disagree with it and change the rule.') }}</p></li>
            <li><b>{{ __('People reply, not robots') }}</b><p>{{ __('HizFlow can suggest wording, but a person always sends the reply, and only a real human contact stops the clock.') }}</p></li>
            <li><b>{{ __('Your data stays yours') }}</b><p>{{ __('Hosted in Frankfurt, Germany, kept apart from every other customer, and exportable whenever you want it.') }}</p></li>
            <li><b>{{ __('Simple to start') }}</b><p>{{ __('Connect a form, set your reply times and invite the team in an afternoon. No consultants needed.') }}</p></li>
            <li><b>{{ __('Clear prices') }}</b><p>{{ __('One published price per workspace. Nothing is charged before you choose a plan and confirm it.') }}</p></li>
        </ul>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <div class="founder">
            <img src="{{ asset('images/founder/hanzalah-400.webp') }}" srcset="{{ asset('images/founder/hanzalah-400.webp') }} 400w, {{ asset('images/founder/hanzalah-800.webp') }} 800w" sizes="(min-width: 800px) 352px, 70vw" width="400" height="500" alt="Hanzalah Sohail, founder of HizFlow" loading="lazy">
            <div>
                <p class="label">{{ __('Who builds it') }}</p>
                <h2 style="margin:0.875rem 0 1.25rem">Hanzalah Sohail, {{ __('founder') }}</h2>
                <p class="lede">{{ __('I am a software developer with about five years of experience. I design, build and run HizFlow.') }}</p>
                <p>{{ __('HizFlow exists so small businesses stop losing good jobs simply because nobody replied in time. If you write to us, you reach the people who build the product, and we read every message.') }}</p>
                <div class="cta-row" style="margin-top:1.75rem"><a class="btn btn-primary" href="{{ route('site.contact') }}">{{ __('Talk to us') }}</a>@if (config('site.public_email'))<a class="hz-link" href="mailto:{{ config('site.public_email') }}">{{ config('site.public_email') }}</a>@endif</div>
            </div>
        </div>
    </div>
</section>
@include('site.partials.closing')
@endsection
