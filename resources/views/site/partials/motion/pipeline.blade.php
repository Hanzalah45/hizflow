{{-- Animated pipeline (resources/js/mini-demos.js). Server renders the last state (data-m="3"). Sample deals only. --}}
<div class="md md-pipe" data-mini data-steps="4" data-m="3" role="img" aria-label="{{ __('Animated example of the HizFlow pipeline: the deal for Tom Becker moves from New to Qualified to Proposal, and each column total updates.') }}">
    <div class="frame" aria-hidden="true">
        <div class="frame-bar"><i></i><i></i><i></i><span>{{ __('Pipeline') }}</span></div>
        <div class="md-body">
            <div class="md-cols">
                <div class="md-col"><h5>{{ __('New') }} <span class="c" data-v="3,2,2,2">2</span></h5>
                    <div class="hd-card md-tom at0"><b>Tom Becker</b><span>£180</span><small><span class="hd-av sm a4">RP</span>Ryan</small></div>
                    <div class="hd-card"><b>Mark Doyle</b><span>£420</span><small><span class="hd-av sm">JH</span>Jo</small></div>
                    <div class="hd-card"><b>Priya Shah</b><span>£640</span><small><span class="hd-av sm a2">MC</span>Mia</small></div>
                </div>
                <div class="md-col"><h5>{{ __('Qualified') }} <span class="c" data-v="2,3,2,2">2</span></h5>
                    <div class="hd-card md-tom at1"><b>Tom Becker</b><span>£180</span><small><span class="hd-av sm a4">RP</span>Ryan</small></div>
                    <div class="hd-card"><b>Rachel Lewis</b><span>£2,400</span><small><span class="hd-av sm a2">MC</span>Mia</small></div>
                    <div class="hd-card"><b>Owen Hart</b><span>£500</span><small><span class="hd-av sm">JH</span>Jo</small></div>
                </div>
                <div class="md-col"><h5>{{ __('Proposal') }} <span class="c" data-v="1,1,2,2">2</span></h5>
                    <div class="hd-card md-tom at2"><b>Tom Becker</b><span>£180</span><small><span class="hd-av sm a4">RP</span>Ryan</small></div>
                    <div class="hd-card"><b>Jack Reed</b><span>£3,100</span><small><span class="hd-av sm a4">RP</span>Ryan</small></div>
                </div>
                <div class="md-col"><h5>{{ __('Won') }} <span class="c">2</span></h5>
                    <div class="hd-card won"><b>Sara Ali</b><span>£850</span><small><span class="hd-av sm">JH</span>Jo</small></div>
                    <div class="hd-card won"><b>Ben Ford</b><span>£500</span><small><span class="hd-av sm a2">MC</span>Mia</small></div>
                </div>
            </div>
        </div>
    </div>
</div>
