@extends('layouts.shell')
@section('title', __('Follow-ups'))

@section('content')
<div class="flex min-h-0 flex-1 flex-col">
    <header class="px-5 pt-6 pb-4 md:px-8">
        <h1 class="text-[22px] font-semibold leading-[34px] tracking-[-0.015em]">{{ __('Follow-ups') }}</h1>
        <p class="mt-1 text-[14px] text-ink-2">{{ __('What people promised to do next, and what slipped. Only leads you may read are listed.') }}</p>
    </header>

    <nav class="flex gap-1 overflow-x-auto px-5 pb-3 md:px-8" aria-label="{{ __('Follow-up lists') }}">
        @foreach ($tabs as $key => $label)
            <a href="{{ route('followups.index', ['tab' => $key]) }}" class="inline-flex h-9 shrink-0 items-center gap-2 rounded-full px-3.5 text-[13.5px] font-medium transition {{ $tab === $key ? 'bg-accent-soft text-accent' : 'text-ink-2 hover:bg-surface-3' }}">{{ __($label) }}<span class="text-[12px] {{ $tab === $key ? 'opacity-70' : 'text-ink-3' }}">{{ $counts[$key] }}</span></a>
        @endforeach
    </nav>

    <div class="min-h-0 flex-1 overflow-y-auto border-t border-line">
        @if ($tab === 'none')
            <p class="px-5 py-4 text-[13.5px] text-ink-2 md:px-8">{{ __('Leads someone has already contacted that have nothing planned next. A lead with no next step is how a promise gets lost.') }}</p>
            <ul role="list">
                @forelse ($rows as $lead)
                    <li><a href="{{ route('leads.focus', $lead->uuid) }}" class="flex flex-wrap items-center gap-x-4 gap-y-1 border-t border-line px-5 py-3.5 transition-colors hover:bg-surface-2 md:px-8">
                        <span class="min-w-0 flex-1 basis-56"><span class="block truncate text-[14px] font-semibold">{{ $lead->fullName() }}</span><span class="block truncate text-[13px] text-ink-3">{{ $lead->company ?: __('No company') }}</span></span>
                        <span class="hidden w-36 shrink-0 truncate text-[13px] text-ink-2 md:block">{{ $lead->owner?->name ?? __('Unassigned') }}</span>
                        <span class="w-44 shrink-0 text-[13px] text-ink-3">{{ __('Contacted :time', ['time' => $time->show($lead->first_response_at)]) }}</span>
                        <span class="shrink-0 text-[13px] font-medium text-accent">{{ __('Plan the next step') }}</span>
                    </a></li>
                @empty
                    <li class="px-6 py-20 text-center"><p class="text-[15px] font-medium">{{ __('Every contacted lead has a next step.') }}</p></li>
                @endforelse
            </ul>
        @else
            <ul role="list">
                @forelse ($rows as $f)
                    <li class="flex flex-wrap items-center border-b border-line hover:bg-surface-2"><a href="{{ route('leads.focus', $f->lead->uuid) }}" class="flex min-w-0 flex-1 flex-wrap items-center gap-x-4 gap-y-1 px-5 py-3.5 transition-colors md:px-8">
                        <span class="min-w-0 flex-1 basis-56">
                            <span class="block truncate text-[14px] font-semibold">{{ $f->lead->fullName() }}</span>
                            <span class="block truncate text-[13px] text-ink-3">{{ __(\App\Models\FollowUp::KINDS[$f->kind] ?? ucfirst(str_replace('_', ' ', (string) $f->kind))) }}@if ($f->reschedules) · {{ trans_choice('moved :count time|moved :count times', $f->reschedules) }}@endif @if ($tab === 'done' ? $f->outcome : $f->note) · {{ $tab === 'done' ? $f->outcome : $f->note }}@endif</span>
                        </span>
                        <span class="hidden w-36 shrink-0 truncate text-[13px] text-ink-2 md:block">{{ $f->owner?->name ?? __('Unassigned') }}</span>
                        <span class="w-44 shrink-0 text-[13px] {{ $tab === 'overdue' ? 'text-late' : 'text-ink-2' }}">
                            {{ $tab === 'done' ? $time->show($f->completed_at) : $time->show($f->due_at) }}
                            @if ($tab === 'overdue')<span class="block text-[12px]">{{ $f->due_at->diffForHumans() }}@if ($f->escalated_at) · {{ __('manager notified') }}@endif</span>@endif
                        </span>
                    </a>
                    @if ($tab !== 'done')
                        @can('act')
                            @php($what = __(\App\Models\FollowUp::KINDS[$f->kind] ?? ucfirst(str_replace('_', ' ', (string) $f->kind))))
                            <div class="flex shrink-0 flex-wrap items-center gap-2 px-5 pb-3 sm:pb-0 md:pe-8">
                                <form data-quiet method="post" action="{{ route('followups.complete', $f) }}" x-data="busyForm" @submit="start" data-busy="{{ __('Saving…') }}">@csrf
                                    <button type="submit" class="h-10 rounded-lg border border-line-strong px-3 text-[13px] font-medium text-ink-2 transition hover:bg-surface-3" aria-label="{{ __('Mark done: :what for :name', ['what' => $what, 'name' => $f->lead->fullName()]) }}">{{ __('Done') }}</button>
                                </form>
                                <details class="relative" x-data="closer" @keydown.escape="close"><summary class="inline-flex h-10 cursor-pointer list-none items-center rounded-lg border border-line-strong px-3 text-[13px] font-medium text-ink-2 transition hover:bg-surface-3" aria-label="{{ __('Move :what for :name', ['what' => $what, 'name' => $f->lead->fullName()]) }}">{{ __('Move') }}</summary>
                                    <form data-quiet method="post" action="{{ route('followups.reschedule', $f) }}" class="absolute end-0 z-20 mt-2 grid w-64 gap-2 rounded-popover border border-line bg-surface p-3 shadow-pop">@csrf
                                        <label class="text-[12.5px] font-medium text-ink-2" for="lm-{{ $f->id }}">{{ __('New time') }}</label><input id="lm-{{ $f->id }}" class="h-10 rounded-lg border border-line bg-surface px-3 text-[13.5px] outline-none focus:border-accent" type="datetime-local" name="due_at" value="{{ $time->input($f->due_at->isPast() ? now()->addDay() : $f->due_at) }}" required>
                                        <label class="text-[12.5px] font-medium text-ink-2" for="lr-{{ $f->id }}">{{ __('Reason (optional)') }}</label><input id="lr-{{ $f->id }}" class="h-10 rounded-lg border border-line bg-surface px-3 text-[13.5px] outline-none focus:border-accent" name="reason" maxlength="300">
                                        <button type="submit" class="h-10 rounded-lg bg-accent text-[13px] font-medium text-accent-ink">{{ __('Move it') }}</button>
                                    </form>
                                </details>
                                <x-ui.confirm-delete :action="route('followups.cancel', $f)" method="POST" message="{{ __('This follow-up will be cancelled.') }}" label="{{ __('Cancel follow-up') }}" confirm="{{ __('Yes, cancel it') }}"/>
                            </div>
                        @endcan
                    @endif
                    </li>
                @empty
                    <li class="px-6 py-20 text-center"><p class="text-[15px] font-medium">@if ($tab === 'overdue'){{ __('Nothing is overdue.') }}@elseif ($tab === 'done'){{ __('Nothing was completed in the last 30 days.') }}@else{{ __('Nothing here.') }}@endif</p><p class="mx-auto mt-2 max-w-md text-[13.5px] text-ink-3">{{ __('A follow-up is a next step with a date. Open a lead and use “Add follow-up”. Calls and meetings you log are history; they do not appear here.') }}</p></li>
                @endforelse
            </ul>
        @endif
        <x-ui.pager :page="$rows" noun="follow-ups"/>
        <p class="px-5 py-4 text-[12.5px] text-ink-3 md:px-8">{{ __('HizFlow reminds the owner when a follow-up falls due, and tells the manager if it is still open :grace minutes later. Reminders appear in the app and in the Outbox; they are sent by email or Slack once those are connected.', ['grace' => $grace]) }}</p>
    </div>
</div>
@endsection
