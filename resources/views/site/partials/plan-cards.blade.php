{{-- Plan cards for the home and pricing pages. Prices and limits come from config/plans.php, the same file the app enforces.
     Monthly/yearly and pound/euro switch with plain radio buttons and CSS (:has), so the cards work without JavaScript. --}}
@php
    $signup = config('hizflow.signup_enabled') && ! config('hizflow.public_demo');
    $cfg = config('plans.plans');
    $cur = config('plans.currency');
    $uid = $uid ?? 'pc';
    $cards = [
        'starter' => ['for' => __('For a small team that wants every enquiry answered on time.'), 'lead' => null, 'points' => [
            __('Enquiries from website forms, lead ads, WhatsApp and web requests'),
            __('Scoring, routing and a reply deadline on every enquiry'),
            __('Escalation and manager alerts when a deadline is missed'),
            __('Built-in CRM: contacts, companies, deals, pipeline and tasks'),
            __('Response reports and CSV export'),
            __('Standard roles and a full audit log'),
        ]],
        'growth' => ['for' => __('For busier teams with more people, sources and enquiries.'), 'lead' => __('Everything in Starter, plus:'), 'points' => [
            __('Custom roles with your own permissions'),
            __('WhatsApp alerts to your team'),
            __('More people, sources, enquiries and contacts'),
            __('More automations'),
        ]],
    ];
    $limitRows = ['members' => __('people'), 'leads_per_month' => __('enquiries a month'), 'sources' => __('enquiry sources'), 'contacts' => __('contacts')];
@endphp
<div class="pc" id="{{ $uid }}">
    <div class="pc-switch" role="group" aria-label="{{ __('Billing options') }}">
        <fieldset class="seg"><legend class="visually-hidden">{{ __('Billing period') }}</legend>
            <input type="radio" name="{{ $uid }}-cycle" id="{{ $uid }}-m" value="month" checked><label for="{{ $uid }}-m">{{ __('Monthly') }}</label>
            <input type="radio" name="{{ $uid }}-cycle" id="{{ $uid }}-y" value="year"><label for="{{ $uid }}-y">{{ __('Yearly') }} <em>{{ __('2 months free') }}</em></label>
        </fieldset>
        <fieldset class="seg"><legend class="visually-hidden">{{ __('Currency') }}</legend>
            <input type="radio" name="{{ $uid }}-cur" id="{{ $uid }}-gbp" value="gbp" checked><label for="{{ $uid }}-gbp">£ GBP</label>
            <input type="radio" name="{{ $uid }}-cur" id="{{ $uid }}-eur" value="eur"><label for="{{ $uid }}-eur">€ EUR</label>
        </fieldset>
    </div>

    <div class="plans pc-grid">
        @foreach ($cards as $key => $card)
            @php($p = $cfg[$key])
            <div class="plan{{ $key === 'growth' ? ' is-featured' : '' }}">
                <h3>{{ __($p['name']) }}</h3>
                <p class="fine pc-for">{{ $card['for'] }}</p>
                <div class="price pc-price">
                    <span class="v gbp m">{{ $cur['symbol'] }}{{ number_format($p['price']['month']) }}<small>{{ __('/ month') }}</small></span>
                    <span class="v gbp y">{{ $cur['symbol'] }}{{ number_format($p['price']['year']) }}<small>{{ __('/ year') }}</small></span>
                    <span class="v eur m">{{ $cur['eur_symbol'] }}{{ number_format($p['price_eur']['month']) }}<small>{{ __('/ month') }}</small></span>
                    <span class="v eur y">{{ $cur['eur_symbol'] }}{{ number_format($p['price_eur']['year']) }}<small>{{ __('/ year') }}</small></span>
                </div>
                <p class="fine">{{ __('Per workspace, excluding VAT.') }}</p>
                @if ($signup)
                    <a class="btn btn-primary btn-lg" href="{{ route('register') }}">{{ __('Start free trial') }}</a>
                @else
                    <a class="btn btn-primary btn-lg" href="{{ route('site.contact', ['interest' => 'demo']) }}">{{ __('Book a walkthrough') }}</a>
                @endif
                <ul class="pc-limits">
                    @foreach ($limitRows as $lk => $label)
                        <li><b>{{ number_format($p['limits'][$lk]) }}</b> {{ $label }}</li>
                    @endforeach
                </ul>
                @if ($card['lead'])<p class="pc-lead">{{ $card['lead'] }}</p>@endif
                <ul class="checks">
                    @foreach ($card['points'] as $point)<li>{{ $point }}</li>@endforeach
                </ul>
            </div>
        @endforeach
        <div class="plan pc-custom">
            <h3>{{ __('Larger teams') }}</h3>
            <p class="fine pc-for">{{ __('For several branches or more than 25 people.') }}</p>
            <div class="price is-text">{{ __('Priced for you') }}</div>
            <p class="fine">{{ __('Limits and terms agreed in writing.') }}</p>
            <a class="btn btn-line btn-lg" href="{{ route('site.contact', ['interest' => 'demo']) }}">{{ __('Talk to us') }}</a>
            <ul class="checks">
                <li>{{ __('Everything in Growth') }}</li>
                <li>{{ __('Limits set to your volume') }}</li>
                <li>{{ __('Help moving your enquiries and contacts across') }}</li>
                <li>{{ __('Invoice billing') }}</li>
            </ul>
        </div>
    </div>
    <p class="pc-note">{{ __('Every plan starts with a 14-day free trial. No card needed.') }}</p>
</div>
