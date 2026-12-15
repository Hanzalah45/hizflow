{{-- Animated scoring rules (resources/js/mini-demos.js). Server renders the last state (data-m="4"). Sample lead only. --}}
<div class="md md-score" data-mini data-steps="5" data-m="4" role="img" aria-label="{{ __('Animated example of the HizFlow scoring rules: a sample enquiry about a burst pipe is checked against each rule, the points add up and the lead becomes hot.') }}">
    <div class="frame" aria-hidden="true">
        <div class="frame-bar"><i></i><i></i><i></i><span>{{ __('Scoring rules') }}</span></div>
        <div class="md-body md-sla-grid">
            <div class="md-form">
                <b class="md-title">{{ __('Scoring rules') }}</b>
                <label data-on="1"><span>{{ __('Message says leak, burst or no heating') }}</span><span class="md-input">+40</span></label>
                <label data-on="2"><span>{{ __('Gave a phone number') }}</span><span class="md-input">+15</span></label>
                <label data-on="3"><span>{{ __('Came from the website form') }}</span><span class="md-input">+10</span></label>
                <label><span>{{ __('Message is shorter than 10 characters') }}</span><span class="md-input">−20</span></label>
            </div>
            <div class="md-preview">
                <b class="md-title">{{ __('Try a sample lead') }}</b>
                <p class="md-msg">{{ __('Burst pipe in the kitchen, please call') }}</p>
                <div class="md-score-n"><b data-v="0,40,55,65,65">65</b><span><em class="hd-pill p-hot" data-at="4">{{ __('Hot') }}</em></span></div>
                <ol>
                    <li data-at="1"><span class="tt">+40</span><span>{{ __('Urgent job') }}</span></li>
                    <li data-at="2"><span class="tt">+15</span><span>{{ __('Gave a phone number') }}</span></li>
                    <li data-at="3"><span class="tt">+10</span><span>{{ __('Website form') }}</span></li>
                </ol>
            </div>
        </div>
    </div>
</div>
