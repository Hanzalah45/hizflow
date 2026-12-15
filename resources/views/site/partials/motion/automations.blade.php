{{-- Animated automations (resources/js/mini-demos.js). Server renders the last state (data-m="3"). Sample names only. --}}
<div class="md md-auto" data-mini data-steps="4" data-m="3" role="img" aria-label="{{ __('Animated example of HizFlow automations: a rule creates a call task for every hot lead, a hot lead arrives, and the run is recorded with the task created for its owner.') }}">
    <div class="frame" aria-hidden="true">
        <div class="frame-bar"><i></i><i></i><i></i><span>{{ __('Automations') }}</span></div>
        <div class="md-body">
            <div class="md-head"><b>{{ __('Automations') }}</b></div>
            <div class="md-form">
                <label data-on="1,2,3"><span><b>{{ __('When a lead is saved and it is hot') }}</b>{{ __('Create a task: call within 1 hour') }}</span><i class="md-tog is-on"></i></label>
                <label><span><b>{{ __('When a deal moves to Won') }}</b>{{ __('Add a note') }}</span><i class="md-tog is-on"></i></label>
                <label><span><b>{{ __('When a lead misses its first-response deadline') }}</b>{{ __('Assign an owner') }}</span><i class="md-tog"></i></label>
            </div>
            <div class="md-preview md-runs">
                <b class="md-title">{{ __('Last runs') }}</b>
                <ol>
                    <li data-at="2"><span class="tt">09:12</span><span><b>Tom Becker</b>{{ __('Hot lead saved') }}</span></li>
                    <li data-at="3" class="ok"><span class="tt">09:12</span><span><b>{{ __('Task created for Ryan Patel') }}</b>{{ __('Call within 1 hour') }}</span></li>
                </ol>
            </div>
        </div>
    </div>
</div>
