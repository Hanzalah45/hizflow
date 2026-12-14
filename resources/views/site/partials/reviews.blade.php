{{-- Review ratings (config site.reviews). Like Close's "4.7 rating across 2,000+ G2 reviews": the section shows only platforms with
     real reviews, using the rating and count copied from the live profile, with a link to check them. Until then it is not shown at all;
     a profile link alone appears only in the footer as "Review us on ...". --}}
@php($rated = collect(config('site.reviews', []))->filter(fn ($r) => filled($r['rating']) && filled($r['count']))->values())
@if($rated->isNotEmpty())
<section class="section reviews-band" id="reviews" aria-label="{{ __('Reviews') }}">
    <div class="wrap">
        <ul class="rev-stats pv-reveal">
            @foreach($rated as $r)
                <li>
                    <b class="rev-num">{{ $r['rating'] }}</b>
                    <span class="rev-stars" aria-hidden="true" style="--r:{{ min(5, max(0, (float) $r['rating'])) }}"></span>
                    <span class="rev-score">{{ __('Rating across :count reviews on :site', ['count' => $r['count'], 'site' => $r['name']]) }}</span>
                    <a class="hz-link" href="{{ $r['url'] }}" rel="noopener" target="_blank">{{ __('Read them') }}</a>
                </li>
            @endforeach
        </ul>
    </div>
</section>
@endif
