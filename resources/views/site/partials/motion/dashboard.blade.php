{{-- Animated dashboard (resources/js/mini-demos.js). Server renders the last state (data-m="3"). Sample figures only. --}}
<div class="md md-dash" data-mini data-steps="4" data-m="3" role="img" aria-label="{{ __('Animated example of the HizFlow dashboard with sample figures: new leads, median first reply and missed deadlines, leads by source, and the leads that need attention now.') }}">
    <div class="frame" aria-hidden="true">
        <div class="frame-bar"><i></i><i></i><i></i><span>{{ __('Dashboard') }}</span></div>
        <div class="md-body">
            <div class="md-head"><b>{{ __('Dashboard') }}</b><span class="md-filter"><em class="is-on">{{ __('7 days') }}</em><em>{{ __('14 days') }}</em></span></div>
            <div class="md-kpis">
                <div><small>{{ __('New leads') }}</small><b data-v="0,18,31,37">37</b></div>
                <div><small>{{ __('Median first contact') }}</small><b><span data-v="0,6,4,4">4</span> min</b></div>
                <div class="late"><small>{{ __('Missed deadlines') }}</small><b data-v="0,1,2,2">2</b></div>
            </div>
            <div class="md-sla-grid">
                <div class="md-bars">
                    <b class="md-title">{{ __('Leads by source') }}</b>
                    <p><span>{{ __('Website form') }}</span><span class="md-bar"><i style="--w:100%"></i></span>21</p>
                    <p><span>{{ __('Meta lead ads') }}</span><span class="md-bar"><i style="--w:38%"></i></span>8</p>
                    <p><span>{{ __('Phone call') }}</span><span class="md-bar"><i style="--w:24%"></i></span>5</p>
                    <p><span>n8n</span><span class="md-bar"><i style="--w:14%"></i></span>3</p>
                </div>
                <div class="md-preview">
                    <b class="md-title">{{ __('Needs attention') }}</b>
                    <ol>
                        <li data-at="1" class="late"><span class="tt">TB</span><span><b>Tom Becker</b>{{ __('Missed deadline') }}</span></li>
                        <li data-at="2"><span class="tt">PS</span><span><b>Priya Shah</b>{{ __('Reply due in 18 min') }}</span></li>
                        <li data-at="3"><span class="tt">RL</span><span><b>Rachel Lewis</b>{{ __('Follow-up today') }}</span></li>
                    </ol>
                </div>
            </div>
        </div>
    </div>
</div>
