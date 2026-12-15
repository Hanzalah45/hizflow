{{-- Animated lead sources (resources/js/mini-demos.js). Server renders the last state (data-m="3"). Sample figures only. --}}
<div class="md md-src" data-mini data-steps="4" data-m="3" role="img" aria-label="{{ __('Animated example of the HizFlow lead sources page: each source has its own signed address, the address is copied, a test lead is sent and accepted, and the lead count goes up.') }}">
    <div class="frame" aria-hidden="true">
        <div class="frame-bar"><i></i><i></i><i></i><span>{{ __('Lead sources') }}</span></div>
        <div class="md-body md-sla-grid">
            <div class="md-src-list">
                <div class="md-src-card is-on"><b>{{ __('Website form') }} <em class="hd-pill p-ok">{{ __('Accepting leads') }}</em></b><small><span data-v="24,24,24,25">25</span> {{ __('leads') }}</small></div>
                <div class="md-src-card"><b>{{ __('Meta lead ads') }} <em class="hd-pill p-ok">{{ __('Accepting leads') }}</em></b><small>8 {{ __('leads') }}</small></div>
                <div class="md-src-card"><b>n8n <em class="hd-pill p-ok">{{ __('Accepting leads') }}</em></b><small>3 {{ __('leads') }}</small></div>
            </div>
            <div class="md-preview">
                <b class="md-title">{{ __('Address to send leads to') }}</b>
                <code class="md-code">POST {{ config('site.app_domain') }}/api/v1/webhooks/website-form</code>
                <span class="md-copy" data-on="1,2,3"><span class="c-idle">{{ __('Copy') }}</span><span class="c-done">{{ __('Copied') }}</span></span>
                <div class="md-ok" data-at="2"><b>201</b> {{ __('Accepted. A lead was created.') }}</div>
                <div class="md-note" data-at="3">{{ __('It is scored, given an owner and a reply deadline like any other.') }}</div>
            </div>
        </div>
    </div>
</div>
