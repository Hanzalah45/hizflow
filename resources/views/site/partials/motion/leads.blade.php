{{-- Animated leads list (resources/js/mini-demos.js). Server renders the last state (data-m="4"). Sample names only. --}}
<div class="md md-leads" data-mini data-steps="5" data-m="4" role="img" aria-label="{{ __('Animated example of the HizFlow leads list: a new enquiry from Tom Becker arrives, its reply deadline turns to due soon, then missed, it moves from Jo Harris to Ryan Patel, and Ryan answers it.') }}">
    <div class="frame" aria-hidden="true">
        <div class="frame-bar"><i></i><i></i><i></i><span>{{ __('Leads') }}</span></div>
        <div class="md-body">
            <div class="md-head"><b>{{ __('Leads') }}</b><span class="md-filter"><em class="is-on">{{ __('All') }}</em><em>{{ __('Hot') }}</em><em>{{ __('Overdue') }}</em></span></div>
            <div class="md-row md-new">
                <span class="hd-av">TB</span>
                <div><b>Tom Becker <em class="hd-pill p-new m1">{{ __('New') }}</em><em class="hd-pill p-due m2">{{ __('Reply due in 1 min') }}</em><em class="hd-pill p-late m3">{{ __('Missed deadline') }}</em><em class="hd-pill p-ok m4">{{ __('Answered') }}</em></b><span>{{ __('Water leaking under the sink, can someone come today?') }}</span><small>{{ __('Owner') }}: <span class="o-a">Jo Harris</span><span class="o-b">Ryan Patel <i class="md-moved">{{ __('after a missed deadline') }}</i></span></small></div>
                <span class="hd-temp"><i></i>{{ __('Hot') }}</span>
            </div>
            <div class="md-row"><span class="hd-av a2">RL</span><div><b>Rachel Lewis <em class="hd-pill p-ok">{{ __('Answered') }}</em></b><span>{{ __('Boiler service quote for a 3-bed semi') }}</span><small>{{ __('Owner') }}: Mia Clarke</small></div><span class="hd-temp w"><i></i>{{ __('Warm') }}</span></div>
            <div class="md-row"><span class="hd-av a3">MD</span><div><b>Mark Doyle <em class="hd-pill p-due">{{ __('Reply due in 9 min') }}</em></b><span>{{ __('Two outdoor lights fitted, how much?') }}</span><small>{{ __('Owner') }}: Jo Harris</small></div><span class="hd-temp w"><i></i>{{ __('Warm') }}</span></div>
            <div class="md-row"><span class="hd-av a4">JR</span><div><b>Jack Reed <em class="hd-pill p-late">{{ __('Missed deadline') }}</em></b><span>{{ __('Roof tile came off, can you look tomorrow?') }}</span><small>{{ __('Owner') }}: Ryan Patel</small></div><span class="hd-temp c"><i></i>{{ __('Cold') }}</span></div>
        </div>
    </div>
</div>
