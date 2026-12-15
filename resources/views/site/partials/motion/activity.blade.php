{{-- Animated enquiry record (resources/js/mini-demos.js). Server renders the last state (data-m="5"). Sample names only. --}}
<div class="md md-act" data-mini data-steps="6" data-m="5" role="img" aria-label="{{ __('Animated example of one HizFlow enquiry record: Mia Jackson asks for a kitchen tap repair, Emma answers on WhatsApp and the first contact time is recorded, Mia replies, Emma mentions a teammate in a note and a visit is booked. Every step is added to the same timeline.') }}">
    <div class="frame" aria-hidden="true">
        <div class="frame-bar"><i></i><i></i><i></i><span>{{ __('Enquiry') }}</span></div>
        <div class="md-body">
            <div class="md-act-head">
                <span class="hd-av a2">MJ</span>
                <div><b>Mia Jackson</b><small>{{ __('Website form') }} · {{ __('Kitchen tap') }}</small></div>
                <span class="md-fc" data-at="2">{{ __('First contact in 19 min') }}</span>
            </div>
            <div class="md-act-btns"><span class="md-call">{{ __('Call') }}</span><span class="md-b">{{ __('Email') }}</span><span class="md-b md-wa" data-on="1">WhatsApp</span></div>
            <div class="md-act-grid">
                <div class="md-chat">
                    <p class="in">{{ __('Our kitchen tap keeps dripping. Could someone come this week?') }}</p>
                    <p class="out" data-at="2">{{ __('Hi Mia, yes. Can we come Thursday at 11?') }}</p>
                    <p class="in" data-at="3">{{ __('Thursday 11 works, thanks!') }}</p>
                    <p class="note" data-at="4"><b>@Daniel</b> {{ __('can you take the Thursday visit?') }}</p>
                </div>
                <ol class="md-tl">
                    <li><time>10:02</time>{{ __('Received, warm, given to Emma') }}</li>
                    <li data-at="2"><time>10:21</time>{{ __('Emma answered on WhatsApp') }}</li>
                    <li data-at="3"><time>10:34</time>{{ __('Mia replied on WhatsApp') }}</li>
                    <li data-at="4"><time>10:36</time>{{ __('Emma mentioned Daniel in a note') }}</li>
                    <li data-at="5" class="ok"><time>10:37</time>{{ __('Visit booked for Thu 11:00') }}</li>
                </ol>
            </div>
        </div>
    </div>
</div>
