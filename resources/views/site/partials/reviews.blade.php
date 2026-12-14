{{-- Review profiles (config site.reviews). Hidden until a link is set. Ratings show only when copied from the real profile. --}}
@php($reviews = config('site.reviews', []))
@if(count($reviews))
<section class="section reviews-band" id="reviews" aria-label="{{ __('Reviews') }}">
    <div class="wrap">
        <div class="sec-intro center pv-reveal">
            <p class="label">{{ __('Reviews') }}</p>
            <h2 class="h3">{{ __('Read what users say, or leave your own review') }}</h2>
        </div>
        <ul class="rev-list pv-reveal">
            @foreach($reviews as $r)
                <li>
                    <a href="{{ $r['url'] }}" rel="noopener" target="_blank">
                        <span class="rev-name">{{ $r['name'] }}</span>
                        @if(filled($r['rating']) && filled($r['count']))
                            <span class="rev-stars" aria-hidden="true" style="--r:{{ min(5, max(0, (float) $r['rating'])) }}"></span>
                            <span class="rev-score">{{ __(':rating out of 5 from :count reviews', ['rating' => $r['rating'], 'count' => $r['count']]) }}</span>
                        @else
                            <span class="rev-score">{{ __('Leave a review') }}</span>
                        @endif
                        <span class="rev-go" aria-hidden="true">→</span>
                    </a>
                </li>
            @endforeach
        </ul>
    </div>
</section>
@endif
