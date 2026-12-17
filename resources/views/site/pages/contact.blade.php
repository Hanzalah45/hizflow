@extends('layouts.site')
@section('title', __('Contact and demo'))
@section('description', __('Book a 15-minute HizFlow walkthrough, ask a question or ask about plans. Tell us about your team and a person replies by email. No mailing lists.'))

@section('content')
@php($sent = (bool) session('sent'))
<section class="pg-hero solo">
    <div class="wrap">
        <div class="grid">
            <div class="copy">
                <p class="label">{{ __('Contact') }}</p>
                <h1>{{ __('Book a demo, or ask us anything') }}</h1>
                <p class="lede">{{ __('Tell us a little about your team and we will reply by email. A person reads every message.') }}</p>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:clamp(2.5rem,5vw,3.5rem)">
    <div class="wrap">
        <div class="contact-grid">
            <div class="form-card">
                @if(session('error'))<div class="form-alert" role="alert">{{ session('error') }}</div>@endif
                <form method="post" action="{{ route('site.contact.send') }}" novalidate data-loading>
                        @csrf
                        <input type="hidden" name="rendered_at" value="{{ $renderedAt }}">
                        <div class="hp" aria-hidden="true"><label>{{ __('Leave this empty') }} <input type="text" name="hp_website" tabindex="-1" autocomplete="new-password"></label></div>

                        <div class="mb-3">
                            <label class="form-label" for="interest">{{ __('What would you like?') }} <span class="text-error" aria-hidden="true">*</span><span class="visually-hidden"> {{ __('(required)') }}</span></label>
                            <select class="form-select @error('interest') is-invalid @enderror" id="interest" name="interest" required @error('interest') aria-invalid="true" aria-describedby="interest-err" @enderror>
                                @unless ($interest)<option value="" @selected(! old('interest'))>{{ __('Choose…') }}</option>@endunless
                                @foreach(\App\Models\ContactRequest::INTERESTS as $key => $label)
                                    <option value="{{ $key }}" @selected(old('interest', $interest) === $key)>{{ __($label) }}</option>
                                @endforeach
                            </select>
                            @error('interest')<div class="invalid-feedback" id="interest-err">{{ $message }}</div>@enderror
                        </div>
                        <div class="row g-3 mb-3">
                            <div class="col-md-6">
                                <label class="form-label" for="name">{{ __('Your name') }} <span class="text-error" aria-hidden="true">*</span><span class="visually-hidden"> {{ __('(required)') }}</span></label>
                                <input class="form-control @error('name') is-invalid @enderror" id="name" name="name" value="{{ old('name') }}" autocomplete="name" required maxlength="120" @error('name') aria-invalid="true" aria-describedby="name-err" @enderror>
                                @error('name')<div class="invalid-feedback" id="name-err">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-6">
                                <label class="form-label" for="email">{{ __('Work email') }} <span class="text-error" aria-hidden="true">*</span><span class="visually-hidden"> {{ __('(required)') }}</span></label>
                                <input class="form-control @error('email') is-invalid @enderror" id="email" type="email" name="email" value="{{ old('email') }}" autocomplete="email" required maxlength="190" @error('email') aria-invalid="true" aria-describedby="email-err" @enderror>
                                @error('email')<div class="invalid-feedback" id="email-err">{{ $message }}</div>@enderror
                            </div>
                        </div>
                        <div class="row g-3 mb-3">
                            <div class="col-md-6">
                                <label class="form-label" for="company">{{ __('Company') }} <span class="muted">{{ __('(optional)') }}</span></label>
                                <input class="form-control" id="company" name="company" value="{{ old('company') }}" autocomplete="organization" maxlength="160">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label" for="team_size">{{ __('Team size') }} <span class="muted">{{ __('(optional)') }}</span></label>
                                <select class="form-select" id="team_size" name="team_size">
                                    <option value="">{{ __('Prefer not to say') }}</option>
                                    @foreach(\App\Models\Workspace::TEAM_SIZES as $key => $label)<option value="{{ $key }}" @selected((string) old('team_size') === (string) $key)>{{ __($label) }}</option>@endforeach
                                </select>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label" for="message">{{ __('How can we help?') }} <span class="muted">{{ __('(at least 10 characters)') }}</span> <span class="text-error" aria-hidden="true">*</span><span class="visually-hidden"> {{ __('(required)') }}</span></label>
                            <textarea class="form-control @error('message') is-invalid @enderror" id="message" name="message" rows="5" required maxlength="2000" @error('message') aria-invalid="true" aria-describedby="message-err" @enderror>{{ old('message', in_array(request('plan'), ['starter', 'growth'], true) ? __('I would like to move my workspace to the :plan plan.', ['plan' => config('plans.plans.'.request('plan').'.name')]) : '') }}</textarea>
                            @error('message')<div class="invalid-feedback" id="message-err">{{ $message }}</div>@enderror
                        </div>
                        <div class="form-check mb-4">
                            <input class="form-check-input @error('consent') is-invalid @enderror" type="checkbox" id="consent" name="consent" value="1" @checked(old('consent')) @error('consent') aria-invalid="true" aria-describedby="consent-err" @enderror>
                            <label class="form-check-label" for="consent">{{ __('I agree that :company may use these details to reply to me, as described in the', ['company' => config('site.company')]) }} <a href="{{ route('site.privacy') }}">{{ __('privacy policy') }}</a>. <span class="text-error" aria-hidden="true">*</span><span class="visually-hidden">{{ __('(required)') }}</span></label>
                            @error('consent')<div class="invalid-feedback d-block" id="consent-err">{{ $message }}</div>@enderror
                        </div>
                        <button class="btn btn-primary btn-lg" type="submit" data-loading-text="Sending"><span class="spinner" aria-hidden="true"></span><span class="label-text">{{ __('Send message') }}</span></button>
                    </form>
            </div>
            <aside class="contact-side">
                <div class="cards" style="grid-template-columns:1fr">
                    <div class="card">
                        <h2 class="h4" style="margin-bottom:1rem">{{ __('What happens next') }}</h2>
                        <ul class="checks" style="margin:0">
                            <li>{{ __('Your message is stored and sent to our inbox.') }}</li>
                            <li>{{ __('We reply by email. We do not call unless you ask.') }}</li>
                            <li>{{ __('We never add you to a mailing list from this form.') }}</li>
                        </ul>
                    </div>
                    @if (config('site.public_email'))
                    <div class="card">
                        <h2 class="h4" style="margin-bottom:0.5rem">{{ __('Prefer email?') }}</h2>
                        <p>{{ __('Write to us at :email. A person reads every message.', ['email' => config('site.public_email')]) }}</p>
                        <p style="margin-top:0.5rem"><a class="hz-link" href="mailto:{{ config('site.public_email') }}">{{ config('site.public_email') }}</a></p>
                    </div>
                    @endif
                    <div class="card">
                        <h2 class="h4" style="margin-bottom:0.5rem">{{ __('A walkthrough') }}</h2>
                        <p>{{ __('15 minutes on a video call, using your kind of enquiry. We show the real product, set up for your kind of business.') }}</p>
                    </div>
                    <div class="card">
                        <h2 class="h4" style="margin-bottom:0.5rem">{{ __('Security questions') }}</h2>
                        <p>{{ __('See how HizFlow protects your data before you ask.') }}</p>
                        <a class="hz-link" href="{{ route('site.security') }}">{{ __('Security') }}</a>
                    </div>
                </div>
            </aside>
        </div>
    </div>
</section>

{{-- Success: a modal over the page, so the person sees clearly that the message went. The form behind it is empty again. --}}
@if($sent)
<div class="hz-modal" role="dialog" aria-modal="true" aria-labelledby="sent-title" data-modal>
    <div class="box" tabindex="-1">
        <span class="ok" aria-hidden="true"><svg viewBox="0 0 24 24" width="26" height="26" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><path d="m5 12.5 4.5 4.5L19 7.5"/></svg></span>
        <h2 id="sent-title" role="status">{{ __('Thank you.') }}</h2>
        <p>{{ __('If your details were valid we have your message and will reply to the email address you gave.') }}</p>
        <div class="cta-row" style="justify-content:center">
            <button type="button" class="btn btn-primary" data-modal-close>{{ __('Close') }}</button>
            <a class="btn btn-line" href="{{ route('site.home') }}">{{ __('Back to the home page') }}</a>
        </div>
    </div>
</div>
@endif
@endsection
