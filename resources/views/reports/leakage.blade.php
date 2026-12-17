@extends('layouts.shell')
@section('title', __('Monday report'))

@php
    $h = 'text-[13px] font-semibold text-ink';
    $periods = [7 => __('Last 7 days'), 14 => __('Last 14 days'), 30 => __('Last 30 days')];
    $s = $r['states'];
    $t = $r['total'];
    $human = fn ($sec) => \App\Services\Engage\SlaMetrics::human($sec);
    $wait = fn ($lead) => \App\Services\Engage\SlaMetrics::human((int) abs($lead->received_at->diffInSeconds(now())));
    $parts = [
        ['in_time', 'Answered in time', 'bg-ok', 'A person made first contact before the deadline.'],
        ['late', 'Answered late', 'bg-warn', 'A person made first contact after the deadline.'],
        ['waiting_late', 'Waiting, past the deadline', 'bg-late', 'Nobody has made first contact and the deadline has passed.'],
        ['waiting_ok', 'Waiting, still in time', 'bg-accent', 'Nobody has made first contact yet; the deadline has not passed.'],
        ['closed_unanswered', 'Closed without a reply', 'bg-surface-3', 'Someone closed the lead before anyone made first contact. The reason is on the lead.'],
        ['untracked', 'No deadline running', 'bg-ink-3', 'For example a lead typed in by hand.'],
    ];
    $money = fn ($cents, $cur) => \App\Support\Money::format($cents, $cur);
    $n = fn ($v, $class = '') => '<b class="font-semibold '.$class.'">'.number_format($v).'</b>';
    $sentence = trans_choice(':count enquiry came in (duplicates not counted).|:count enquiries came in (duplicates not counted).', $t, ['count' => $n($t)]).' '
        .trans_choice(':count was answered in time|:count were answered in time', $s['in_time'], ['count' => $n($s['in_time'], 'text-ok')])
        .($s['late'] > 0 ? ', '.__(':count late', ['count' => $n($s['late'], 'text-warn')]) : '')
        .($s['waiting_late'] > 0 ? ', '.trans_choice('and :count is still waiting past the deadline.|and :count are still waiting past the deadline.', $s['waiting_late'], ['count' => $n($s['waiting_late'], 'text-late')]) : '. '.__('Nobody is waiting past a deadline.'));
@endphp

@section('content')
<div class="flex min-h-0 flex-1 flex-col overflow-y-auto">
    <header class="flex shrink-0 flex-wrap items-end justify-between gap-x-6 gap-y-4 px-5 pt-6 pb-4 md:px-8">
        <div class="min-w-0">
            <h1 class="text-[22px] font-semibold leading-[34px] tracking-[-0.015em]">{{ __('Monday report') }}</h1>
            <p class="mt-1 max-w-2xl text-[14px] text-ink-2">{{ __('Where enquiries went missing, who is waiting, and what to open first.') }}</p>
        </div>
        <x-ui.period :options="$periods" :value="$r['days']"/>
    </header>

    @if ($t === 0)
        <div class="border-t border-line px-6 py-16 text-center">
            <p class="text-[15px] font-medium">{{ __('No enquiries came in during these :days days.', ['days' => $r['days']]) }}</p>
            <p class="mt-1 text-[13px] text-ink-3">{{ __('When they do, you will see here how fast each one was answered. Check') }} <a href="{{ route('sources.index') }}" class="font-medium text-accent underline">{{ __('your lead sources') }}</a> {{ __('if you expected some.') }}</p>
        </div>
    @else
        <section class="border-t border-line px-5 py-6 md:px-8" aria-label="{{ __('Summary') }}">
            <p class="max-w-3xl text-[18px] leading-[28px] md:text-[20px]">
                {!! $sentence !!}
            </p>

            <div class="mt-5 flex h-3 max-w-3xl overflow-hidden rounded-full bg-surface-3" role="img" aria-label="{{ collect($parts)->map(fn ($p) => __($p[1]).': '.$s[$p[0]])->implode(', ') }}">
                @foreach ($parts as [$key, $label, $color])
                    @if ($s[$key] > 0)<span class="{{ $color }} h-full" style="width: {{ round($s[$key] * 100 / $t, 2) }}%" title="{{ __($label) }}: {{ $s[$key] }}"></span>@endif
                @endforeach
            </div>
            <ul class="mt-4 grid max-w-3xl gap-x-6 gap-y-2 text-[13px] sm:grid-cols-2" role="list">
                @foreach ($parts as [$key, $label, $color, $help])
                    @if ($s[$key] > 0 || in_array($key, ['in_time', 'late', 'waiting_late'], true))
                        <li class="flex items-baseline gap-2"><span class="{{ $color }} size-2.5 shrink-0 translate-y-px rounded-full" aria-hidden="true"></span><span class="text-ink-2" title="{{ __($help) }}">{{ __($label) }}</span><span class="clock ms-auto font-medium">{{ number_format($s[$key]) }}</span></li>
                    @endif
                @endforeach
            </ul>
        </section>

        @php $o = $r['outcomes']; @endphp
        <section class="border-t border-line px-5 py-6 md:px-8" aria-label="{{ __('What happened next') }}">
            <h2 class="{{ $h }}">{{ __('What happened next') }}</h2>
            <p class="mt-1 max-w-2xl text-[12.5px] text-ink-3">{{ __('Each step is counted on its own, from what is on each enquiry. An automatic reply is never counted as contact, and the customer only counts as answered when they really did.') }}</p>
            <ol class="mt-4 grid gap-3 sm:grid-cols-5">
                @foreach (['received' => __('Enquiries'), 'auto' => __('Automatic reply sent'), 'person' => __('A person made contact'), 'answered' => __('Customer answered'), 'booked' => __('Visit or meeting booked')] as $k => $label)
                    @php
                        $v = $o['total'][$k];
                        $pct = $o['total']['received'] > 0 ? (int) round($v / $o['total']['received'] * 100) : 0;
                    @endphp
                    <li class="rounded-xl border border-line bg-surface px-4 py-3">
                        <p class="text-[12.5px] text-ink-3">{{ __($label) }}</p>
                        <p class="mt-1 flex items-baseline gap-2"><span class="clock text-[22px] font-semibold text-ink">{{ number_format($v) }}</span>@if ($k !== 'received')<span class="text-[12.5px] text-ink-3">{{ $pct }}%</span>@endif</p>
                    </li>
                @endforeach
            </ol>
            @if (count($o['sources']) > 1)
                <div class="mt-4 overflow-x-auto rounded-xl border border-line">
                    <table class="w-full min-w-[560px] text-[13px]">
                        <caption class="sr-only">{{ __('What happened next, by source') }}</caption>
                        <thead><tr class="border-b border-line bg-surface-2 text-[12px] text-ink-3"><th scope="col" class="px-3 py-2 text-start font-medium">{{ __('Source') }}</th><th scope="col" class="px-3 py-2 text-end font-medium">{{ __('Enquiries') }}</th><th scope="col" class="px-3 py-2 text-end font-medium">{{ __('Automatic reply') }}</th><th scope="col" class="px-3 py-2 text-end font-medium">{{ __('Person') }}</th><th scope="col" class="px-3 py-2 text-end font-medium">{{ __('Answered') }}</th><th scope="col" class="px-3 py-2 text-end font-medium">{{ __('Booked') }}</th></tr></thead>
                        <tbody>
                            @foreach ($o['sources'] as $row)
                                <tr class="border-b border-line last:border-0"><th scope="row" class="px-3 py-2 text-start font-medium">{{ $row['name'] }}</th>@foreach (['received', 'auto', 'person', 'answered', 'booked'] as $k)<td class="clock px-3 py-2 text-end">{{ number_format($row['counts'][$k]) }}</td>@endforeach</tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </section>

        <div class="grid shrink-0 gap-3 border-t border-line px-5 py-5 sm:grid-cols-2 xl:grid-cols-4 md:px-8">
            <x-ui.stat label="{{ __('Typical wait for a first contact') }}" time :note="$r['median_seconds'] === null ? __('No first contact recorded yet') : __('The middle value, from arrival to a person\'s first contact')">{{ $human($r['median_seconds']) }}</x-ui.stat>
            <x-ui.stat label="{{ __('Waiting past the deadline, right now') }}" :alert="$r['overdue_now'] > 0" note="{{ __('All time, not only this period') }}">{{ number_format($r['overdue_now']) }}</x-ui.stat>
            <x-ui.stat label="{{ __('Handed on, then answered') }}" :note="__('Of :count escalated to someone else', ['count' => number_format($r['escalated'])])">{{ number_format($r['recovered']) }}</x-ui.stat>
            <x-ui.stat label="{{ __('Contacted, then nothing') }}" :alert="$r['no_next_step_total'] > 0" :note="__('No next step for :days days or more', ['days' => \App\Services\Engage\LeakageReport::NO_NEXT_STEP_DAYS])">{{ number_format($r['no_next_step_total']) }}</x-ui.stat>
        </div>

        <section class="border-t border-line" aria-label="{{ __('Waiting past the deadline') }}">
            <h2 class="{{ $h }} px-5 pt-5 pb-2 md:px-8">{{ __('Open these first · :count waiting past the deadline', ['count' => number_format($r['overdue_now'])]) }}</h2>
            @forelse ($r['needs_attention'] as $lead)
                <a href="{{ route('leads.focus', $lead) }}" class="flex flex-wrap items-baseline gap-x-4 gap-y-0.5 border-t border-line px-5 py-3 transition hover:bg-surface-2 md:px-8">
                    <span class="min-w-0 flex-1 basis-40 truncate text-[14px] font-medium">{{ $lead->fullName() }}</span>
                    <span class="text-[13px] text-ink-3">{{ $lead->owner?->name ?? __('Unassigned') }} · {{ $lead->source?->name ?? __('Direct') }}</span>
                    <span class="clock text-[13px] font-medium text-late">{{ __('waiting :time', ['time' => $wait($lead)]) }}</span>
                </a>
            @empty
                <p class="border-t border-line px-5 py-4 text-[13.5px] text-ink-2 md:px-8">{{ __('Nobody is waiting past a deadline.') }} </p>
            @endforelse
            @if ($r['overdue_now'] > count($r['needs_attention']))<p class="border-t border-line px-5 py-3 text-[13px] text-ink-3 md:px-8">{{ __('Showing the :count who waited longest.', ['count' => count($r['needs_attention'])]) }} {!! __(':link for everyone.', ['link' => '<a href="'.e(route('today')).'" class="font-medium text-accent underline">'.e(__('Open Today')).'</a>']) !!}</p>@endif
        </section>

        <section class="border-t border-line" aria-label="{{ __('Contacted, then nothing') }}">
            <h2 class="{{ $h }} px-5 pt-5 pb-2 md:px-8">{{ __('Contacted, then nothing · :count', ['count' => number_format($r['no_next_step_total'])]) }}</h2>
            <p class="px-5 pb-2 text-[13px] text-ink-3 md:px-8">{{ __('Someone made first contact, but there is no follow-up planned, no meeting booked and nothing recorded for :value days or more. Leads whose deal is already won or lost are left out.', ['value' => \App\Services\Engage\LeakageReport::NO_NEXT_STEP_DAYS]) }}</p>
            @forelse ($r['no_next_step'] as $lead)
                <a href="{{ route('leads.focus', $lead) }}" class="flex flex-wrap items-baseline gap-x-4 gap-y-0.5 border-t border-line px-5 py-3 transition hover:bg-surface-2 md:px-8">
                    <span class="min-w-0 flex-1 basis-40 truncate text-[14px] font-medium">{{ $lead->fullName() }}</span>
                    <span class="text-[13px] text-ink-3">{{ $lead->owner?->name ?? __('Unassigned') }}</span>
                    <span class="clock text-[13px] text-ink-2">{{ __('contacted :ago', ['ago' => $lead->first_response_at->diffForHumans()]) }}</span>
                </a>
            @empty
                <p class="border-t border-line px-5 py-4 text-[13.5px] text-ink-2 md:px-8">{{ __('Every contacted lead has a next step.') }}</p>
            @endforelse
        </section>

        <section class="border-t border-line" aria-label="{{ __('By person') }}">
            <h2 class="{{ $h }} px-5 pt-5 pb-2 md:px-8">{{ __('By person') }}</h2>
            <ul role="list">
                @foreach ($r['owners'] as $o)
                    <li class="flex flex-wrap items-baseline gap-x-5 gap-y-1 border-t border-line px-5 py-3 md:px-8">
                        <span class="min-w-0 flex-1 basis-40 truncate text-[14px] font-medium">{{ $o['name'] }}</span>
                        <span class="text-[13px] text-ink-2">{!! trans_choice(':count lead|:count leads', $o['total'], ['count' => '<span class="clock font-medium">'.number_format($o['total']).'</span>']) !!}</span>
                        <span class="text-[13px] text-ink-2">@if ($o['in_time_pct'] !== null){!! __(':count in time (:percent% of those answered)', ['count' => '<span class="clock font-medium text-ok">'.(int) $o['in_time'].'</span>', 'percent' => $o['in_time_pct']]) !!}@else{!! __(':count in time', ['count' => '<span class="clock font-medium text-ok">'.(int) $o['in_time'].'</span>']) !!}@endif</span>
                        @if ($o['late'] > 0)<span class="text-[13px] text-ink-2">{!! __(':count late', ['count' => '<span class="clock font-medium text-warn">'.(int) $o['late'].'</span>']) !!}</span>@endif
                        @if ($o['waiting_late'] > 0)<span class="text-[13px] text-ink-2">{!! __(':count waiting past deadline', ['count' => '<span class="clock font-medium text-late">'.(int) $o['waiting_late'].'</span>']) !!}</span>@endif
                    </li>
                @endforeach
            </ul>
        </section>
    @endif

    @php $d = $r['stale_deals']; @endphp
    <section class="border-t border-line px-5 py-5 md:px-8" aria-label="{{ __('Deals nobody has touched') }}">
        <h2 class="{{ $h }}">{{ __('Open deals nobody has touched for :value days', ['value' => \App\Services\Engage\LeakageReport::STALE_DEAL_DAYS]) }}</h2>
        @if ($d['count'] === 0)
            <p class="mt-2 text-[13.5px] text-ink-2">{{ __('Every open deal has had recent activity.') }}</p>
        @else
            <p class="mt-2 text-[15px]">@php($dealsB = '<b class="font-semibold">'.number_format($d['count']).'</b>')@php($valB = collect($d['by_currency'])->map(fn ($cents, $cur) => '<b class="font-semibold">'.e($money($cents, $cur)).'</b>')->implode(' '.e(__('and')).' '))@if ($d['by_currency']){!! trans_choice(':count deal with an estimated value of :value.|:count deals with an estimated value of :value.', $d['count'], ['count' => $dealsB, 'value' => $valB]) !!}@else{!! trans_choice(':count deal.|:count deals.', $d['count'], ['count' => $dealsB]) !!}@endif @if ($d['without_value'] > 0) {{ trans_choice(':count has no value entered.|:count have no value entered.', $d['without_value']) }}@endif</p>
            <p class="mt-1 max-w-2xl text-[12.5px] text-ink-3">{{ __('This is the value written on the deals, per currency and never converted. It is not lost revenue: some of these may still be won.') }}</p>
            <ul class="mt-3 max-w-2xl divide-y divide-line text-[13.5px]" role="list">
                @foreach ($d['deals'] as $deal)
                    <li><a href="{{ route('deals.show', $deal) }}" class="flex flex-wrap items-baseline gap-x-4 gap-y-0.5 py-2.5 transition hover:text-accent"><span class="min-w-0 flex-1 basis-40 truncate font-medium">{{ $deal->name }}</span><span class="clock text-ink-2">{{ $deal->amount_cents !== null ? $money($deal->amount_cents, $deal->currency) : __('No value') }}</span></a></li>
                @endforeach
            </ul>
        @endif
    </section>

    <p class="shrink-0 border-t border-line px-5 py-5 text-[12.5px] text-ink-3 md:px-8">{{ __('First contact counts only when a person records it (a call, a message or an email they sent). The automatic first reply does not count. Only leads you are allowed to see are included. Spam, duplicates and leads without consent are left out.') }}</p>
</div>
@endsection
