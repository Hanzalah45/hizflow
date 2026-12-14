{{-- Review profiles (config site.reviews). With links set, each platform is a card; stars only when the real rating and count are
     copied from the profile. With no links yet, the section says plainly that reviews are not in yet. No logos, no stars, no numbers. --}}
@php($reviews = collect(config('site.reviews', [])))
<section class="section reviews-band" id="reviews" aria-label="{{ __('Reviews') }}">
    <div class="wrap">
        <div class="sec-intro center pv-reveal">
            <p class="label">{{ __('Reviews') }}</p>
            @if($reviews->isNotEmpty())
                <h2 class="h3">{{ __('Read reviews of HizFlow, or leave your own') }}</h2>
            @else
                <h2 class="h3">{{ __('Reviews from the first pilot users are on the way') }}</h2>
                <p class="lede">{{ __('HizFlow is new, so there are no public reviews yet. We will not show any until real users have written them.') }}</p>
            @endif
        </div>
        @if($reviews->isNotEmpty())
        <ul class="rev-list pv-reveal">
            @foreach($reviews as $r)
                <li>
                    <a href="{{ $r['url'] }}" rel="noopener" target="_blank">
                        <span class="rev-name">{{ $r['name'] }}</span>
                        @if(filled($r['rating']) && filled($r['count']))
                            <span class="rev-stars" aria-hidden="true" style="--r:{{ min(5, max(0, (float) $r['rating'])) }}"></span>
                            <span class="rev-score">{{ __(':rating out of 5 from :count reviews', ['rating' => $r['rating'], 'count' => $r['count']]) }}</span>
                        @else
                            <span class="rev-score">{{ __('Used HizFlow? Leave a review') }}</span>
                        @endif
                        <span class="rev-go" aria-hidden="true">→</span>
                    </a>
                </li>
            @endforeach
        </ul>
        @else
        <ul class="rev-list pv-reveal">
            @foreach(['Trustpilot', 'G2', 'Capterra', 'Google'] as $name)
                <li><div class="rev-soon"><span class="rev-name">{{ $name }}</span><span class="rev-score">{{ __('No reviews yet') }}</span></div></li>
            @endforeach
        </ul>
        <p class="hub-foot pv-reveal"><a class="hz-link" href="{{ route('site.contact', ['interest' => 'paid_plans']) }}">{{ __('Join the pilot and be one of the first to review') }}</a></p>
        @endif
    </div>
</section>
