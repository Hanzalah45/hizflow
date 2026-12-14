@extends('layouts.site')
@section('title', $meta['title'])
@section('description', $meta['description'])

@section('content')
@php($groups = collect(config('site.integrations'))->groupBy('group'))
@php($counts = collect(config('site.integrations'))->countBy('status'))
@include('site.partials.page-hero', [
    'label' => __('Integrations'),
    'title' => __('Every connection, with its real status'),
    'lede' => __('Three labels, used strictly.'),
    'image' => 'sources',
    'bar' => __('Lead sources'),
    'alt' => __('The HizFlow lead sources page: each source with its own address, secret and the time of its last enquiry'),
    'ctas' => false,
])

<section class="section">
    <div class="wrap">
        <ul class="cards pv-reveal" aria-label="{{ __('What the labels mean') }}">
            <li><span class="mark mark-available" style="position:static;margin-bottom:0.875rem">{{ __('Available') }}</span><p>{{ __('Works today. Covered by automated tests and checked on the running product.') }}</p></li>
            <li><span class="mark mark-built" style="position:static;margin-bottom:0.875rem">{{ __('Built') }}</span><p>{{ __('Written to the provider\'s documentation and tested with faked responses. Not yet run on a live account.') }}</p></li>
            <li><span class="mark mark-planned" style="position:static;margin-bottom:0.875rem">{{ __('Planned') }}</span><p>{{ __('Does not exist yet.') }}</p></li>
        </ul>

        @foreach($groups as $group => $items)
            <div class="pv-reveal" style="margin-top:clamp(3rem,6vw,4.5rem)">
                <div class="split-head"><h2 class="h3">{{ __($group) }}</h2></div>
                <ul class="integ">
                    @foreach($items as $item)
                        <li>
                            <div class="top"><b>{{ $item['name'] }}</b><span class="mark mark-{{ $item['status'] }}">{{ __(['available' => 'Available', 'built' => 'Built', 'planned' => 'Planned'][$item['status']]) }}</span></div>
                            <p>{{ $item['note'] }}</p>
                        </li>
                    @endforeach
                </ul>
            </div>
        @endforeach
    </div>
</section>

<section class="section on-tint">
    <div class="wrap">
        <div class="feature">
            <div class="copy pv-reveal">
                <p class="label">{{ __('Credentials') }}</p>
                <h2>{{ __('Your credentials are yours alone.') }}</h2>
                <p class="lede">{{ __('A WhatsApp token belongs to one workspace. It is stored encrypted and never reused for anyone else. Documentation for the webhook format is on the') }} <a href="{{ route('site.platform') }}#intake">{{ __('Platform page') }}</a> {{ __('and in the app\'s Sources screen.') }}</p>
                <a class="hz-link" href="{{ route('docs') }}">{{ __('Read the API documentation') }}</a>
            </div>
            <div class="media pv-reveal">
<pre class="spec"><span class="c"># a signed enquiry, from any tool</span>
POST  /api/v1/webhooks/<span class="k">your-source</span>
X-HizFlow-Signature  t=<span class="k">now</span>,v1=…
<span class="c"># HMAC-SHA256 of the time and the body, valid for five minutes</span>

<span class="c"># the answer</span>
201  created, scored, owner chosen
200  already received</pre>
            </div>
        </div>
    </div>
</section>
@include('site.partials.closing')
@endsection
