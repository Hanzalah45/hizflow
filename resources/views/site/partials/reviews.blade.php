{{-- Review profiles (config site.reviews). The home section shows only platforms with real reviews (rating and count copied from the profile).
     A link alone shows only in the footer as "Review us on ...", so an empty profile is never shown as proof. --}}
@php($reviews = collect(config('site.reviews', []))->filter(fn ($r) => filled($r['rating']) && filled($r['count']))->values())
@if($reviews->isNotEmpty())
<section class="section reviews-band" id="reviews" aria-label="{{ __('Reviews') }}">
    <div class="wrap">
        <div class="sec-intro center pv-reveal">
            <p class="label">{{ __('Reviews') }}</p>
            <h2 class="h3">{{ __('What users say about HizFlow') }}</h2>
        </div>
        <ul class="rev-list pv-reveal">
            @foreach($reviews as $r)
                <li>
                    <a href="{{ $r['url'] }}" rel="noopener" target="_blank">
                        <span class="rev-name">{{ $r['name'] }}</span>
                        <span class="rev-stars" aria-hidden="true" style="--r:{{ min(5, max(0, (float) $r['rating'])) }}"></span>
                        <span class="rev-score">{{ __(':rating out of 5 from :count reviews', ['rating' => $r['rating'], 'count' => $r['count']]) }}</span>
                        <span class="rev-go" aria-hidden="true">→</span>
                    </a>
                </li>
            @endforeach
        </ul>
    </div>
</section>
@endif
