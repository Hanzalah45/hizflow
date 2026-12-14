{{-- Animated response report (resources/js/mini-demos.js). Server renders the last state (data-m="3"). Sample figures only. --}}
<div class="md md-rep" data-mini data-steps="4" data-m="3" role="img" aria-label="{{ __('Animated example of the HizFlow reports with sample figures: median time to first contact, share answered within the deadline, enquiries overdue now, and a table per source with leads received, answered on time and median reply time.') }}">
    <div class="frame" aria-hidden="true">
        <div class="frame-bar"><i></i><i></i><i></i><span>{{ __('Reports') }}</span></div>
        <div class="md-body">
            <div class="md-head"><b>{{ __('Response report') }}</b><span class="md-filter"><em>{{ __('7 days') }}</em><em class="is-on">{{ __('14 days') }}</em></span></div>
            <div class="md-kpis">
                <div><small>{{ __('Median first contact') }}</small><b><span data-v="0,4,6,6">6</span> min</b></div>
                <div><small>{{ __('Within deadline') }}</small><b><span data-v="0,52,79,84">84</span>%</b></div>
                <div class="late"><small>{{ __('Overdue now') }}</small><b data-v="0,1,2,2">2</b></div>
            </div>
            <table class="md-tbl">
                <thead><tr><th>{{ __('Source') }}</th><th>{{ __('Leads') }}</th><th>{{ __('On time') }}</th><th>{{ __('Median reply') }}</th></tr></thead>
                <tbody>
                    <tr data-on="3" class="is-on"><td>{{ __('Website form') }}</td><td data-v="0,9,18,22">22</td><td><span class="md-bar"><i style="--w:91%"></i></span>91%</td><td>4 min</td></tr>
                    <tr><td>WhatsApp</td><td data-v="0,4,9,11">11</td><td><span class="md-bar"><i style="--w:82%"></i></span>82%</td><td>7 min</td></tr>
                    <tr><td>{{ __('Meta lead ads') }}</td><td data-v="0,3,6,8">8</td><td><span class="md-bar"><i class="w" style="--w:63%"></i></span>63%</td><td>18 min</td></tr>
                </tbody>
            </table>
            <p class="md-foot">{{ __('Sample figures. Every miss stays on the record, so the numbers can be trusted.') }}</p>
        </div>
    </div>
</div>
