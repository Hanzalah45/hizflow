{{-- Animated reply-time rules (resources/js/mini-demos.js). Server renders the last state (data-m="4"). --}}
<div class="md md-sla" data-mini data-steps="5" data-m="4" role="img" aria-label="{{ __('Animated example of the HizFlow response time settings: the reply time for hot leads is set to 5 minutes, and the preview shows the owner getting the enquiry, the deadline being missed, the manager being alerted and the next owner getting a 15-minute second window.') }}">
    <div class="frame" aria-hidden="true">
        <div class="frame-bar"><i></i><i></i><i></i><span>{{ __('Response time') }}</span></div>
        <div class="md-body md-sla-grid">
            <div class="md-form">
                <b class="md-title">{{ __('Minutes to first contact') }}</b>
                <label><span>{{ __('Hot leads') }}</span><span class="md-input is-focus"><span class="v-old">10</span><span class="v-new">5</span> {{ __('min') }}</span></label>
                <label><span>{{ __('Warm leads') }}</span><span class="md-input">15 {{ __('min') }}</span></label>
                <label><span>{{ __('Cold leads') }}</span><span class="md-input">60 {{ __('min') }}</span></label>
                <label><span>{{ __('Second window after a miss') }}</span><span class="md-input">15 {{ __('min') }}</span></label>
                <label class="md-check"><i></i>{{ __('Only count working hours') }}</label>
            </div>
            <div class="md-preview">
                <b class="md-title">{{ __('What happens to a hot lead') }}</b>
                <ol>
                    <li class="s1"><span class="tt">0:00</span><span><b>{{ __('Jo gets it') }}</b>{{ __('Owner, reason and a clock') }}</span></li>
                    <li class="s2 late"><span class="tt"><span class="v-old">10:00</span><span class="v-new">5:00</span></span><span><b>{{ __('No reply in time') }}</b>{{ __('The miss is recorded and the manager is alerted') }}</span></li>
                    <li class="s3"><span class="tt"><span class="v-old">10:00</span><span class="v-new">5:00</span></span><span><b>{{ __('Ryan gets it') }}</b>{{ __('A fresh 15-minute window starts') }}</span></li>
                </ol>
            </div>
        </div>
    </div>
</div>
