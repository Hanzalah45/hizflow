@extends('layouts.site')
@section('title', $meta['title'])
@section('description', $meta['description'])

@section('content')
@php($groups = collect(config('site.integrations'))->groupBy('group'))
@include('site.partials.page-hero', [
    'label' => __('Integrations'),
    'title' => __('Connect the tools you already use'),
    'lede' => __('Enquiries come in from your forms, ads and WhatsApp. Alerts and records go out to email, Slack, your calendar and your phone.'),
    'motion' => 'sources',
    'bar' => __('Lead sources'),
    'alt' => __('The HizFlow lead sources page: each source with its own address, secret and the time of its last enquiry'),
    'ctas' => false,
])

<section class="section">
    <div class="wrap">


        @foreach($groups as $group => $items)
            <div class="pv-reveal integ-group">
                <div class="split-head"><h2 class="h3">{{ __($group) }}</h2></div>
                <ul class="integ">
                    @foreach($items as $item)
                        <li>
                            <div class="top"><b>{{ __($item['name']) }}</b>@if($item['status'] === 'planned')<span class="mark mark-planned">{{ __('Coming soon') }}</span>@else<span class="mark mark-available">{{ __('Available') }}</span>@endif</div>
                            <p>{{ __($item['note']) }}</p>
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
            <div class="copy pv-reveal" id="credentials">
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
