{{-- Inner page hero: label, one headline, lede, calls to action, and (when given) the real product on the right. --}}
@php($signup = config('hizflow.signup_enabled') && ! config('hizflow.public_demo'))
<section class="pg-hero {{ empty($image) && empty($motion) ? 'solo' : '' }}">
    <div class="wrap">
        <div class="grid">
            <div class="copy">
                <p class="label">{{ $label }}</p>
                <h1>{{ $title }}</h1>
                @if(!empty($lede))<p class="lede">{{ $lede }}</p>@endif
                @if($ctas ?? true)
                <div class="cta-row">
                    @if($signup)<a class="btn btn-primary btn-lg" href="{{ route('register') }}">{{ __('Start free trial') }}</a>@endif
                    <a class="btn {{ $signup ? 'btn-line' : 'btn-primary' }} btn-lg" href="{{ route('site.contact', ['interest' => 'demo']) }}">{{ __('Book a walkthrough') }}</a>
                </div>
                @endif
                @if(!empty($note))<p class="note">{{ $note }}</p>@endif
            </div>
            @if(!empty($motion))
            <div class="media">@include('site.partials.motion.'.$motion)<p class="example-note">{{ __('Example data') }}</p></div>
            @elseif(!empty($image))
            <div class="media"><x-site.frame :image="$image" :bar="$bar" :alt="$alt" :eager="true" sizes="(min-width: 992px) 760px, 100vw"/></div>
            @endif
        </div>
    </div>
</section>
