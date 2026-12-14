@php($signup = config('hizflow.signup_enabled') && ! config('hizflow.public_demo'))
<section class="closing">
    <div class="wrap">
        <div class="band">
            <svg class="rings" viewBox="0 0 400 400" aria-hidden="true" focusable="false"><circle cx="200" cy="200" r="60"/><circle cx="200" cy="200" r="110"/><circle cx="200" cy="200" r="160"/><circle cx="200" cy="200" r="195"/></svg>
            <p class="label">{{ __('Next step') }}</p>
            <h2>{{ __('See your own enquiries on the clock') }}</h2>
            <p class="lede">@if($signup){{ __('Start a free workspace in a few minutes, or ask for a 15-minute walkthrough using your kind of enquiry.') }}@else{{ __('Ask for a 15-minute walkthrough using your kind of enquiry.') }}@endif</p>
            <div class="cta-row on-dark" style="background:none">
                @if($signup)<a class="btn btn-primary btn-lg" href="{{ route('register') }}">{{ __('Start free trial') }}</a>@endif
                <a class="btn {{ $signup ? 'btn-line' : 'btn-primary' }} btn-lg" href="{{ route('site.contact', ['interest' => 'demo']) }}">{{ __('Book a walkthrough') }}</a>
            </div>
        </div>
    </div>
</section>
