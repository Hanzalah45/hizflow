{{-- Animated pipeline report (resources/js/mini-demos.js). Server renders the last state (data-m="3"). Sample figures only. --}}
<div class="md md-dash md-fcast" data-mini data-steps="4" data-m="3" role="img" aria-label="{{ __('Animated example of the HizFlow pipeline report with sample figures: open and weighted value, win rate, the value expected to close each month, and the stages where deals wait longest.') }}">
    <div class="frame" aria-hidden="true">
        <div class="frame-bar"><i></i><i></i><i></i><span>{{ __('Pipeline report') }}</span></div>
        <div class="md-body">
            <div class="md-head"><b>{{ __('Pipeline report') }}</b><span class="md-filter"><em class="is-on">{{ __('90 days') }}</em></span></div>
            <div class="md-kpis">
                <div><small>{{ __('Open value') }}</small><b>£<span data-v="0,9.1,15.6,18.4">18.4</span>k</b></div>
                <div><small>{{ __('Weighted value') }}</small><b>£<span data-v="0,3.8,6.6,7.9">7.9</span>k</b></div>
                <div><small>{{ __('Win rate') }}</small><b><span data-v="0,21,34,38">38</span>%</b></div>
            </div>
            <div class="md-sla-grid">
                <div class="md-bars">
                    <b class="md-title">{{ __('Expected to close, by month') }}</b>
                    <p><span>{{ __('December') }}</span><span class="md-bar"><i style="--w:100%"></i></span>£4.2k</p>
                    <p><span>{{ __('January') }}</span><span class="md-bar"><i style="--w:62%"></i></span>£2.6k</p>
                    <p><span>{{ __('February') }}</span><span class="md-bar"><i style="--w:26%"></i></span>£1.1k</p>
                </div>
                <div class="md-preview">
                    <b class="md-title">{{ __('Where deals wait longest') }}</b>
                    <ol>
                        <li data-at="1" class="late"><span class="tt">9d</span><span><b>{{ __('Proposal') }}</b></span></li>
                        <li data-at="2"><span class="tt">6d</span><span><b>{{ __('Negotiation') }}</b></span></li>
                        <li data-at="3"><span class="tt">3d</span><span><b>{{ __('Qualified') }}</b></span></li>
                    </ol>
                </div>
            </div>
        </div>
    </div>
</div>
