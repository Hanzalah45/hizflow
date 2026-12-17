@extends('layouts.shell')
@section('title', $lead->fullName())

@php
    $initials = strtoupper(mb_substr($lead->first_name ?: $lead->email, 0, 1).mb_substr($lead->last_name ?? '', 0, 1));
    $hue = crc32($lead->fullName()) % 6;
    $ic = [
        'phone' => 'M5 4h4l2 5-2.5 1.5a11 11 0 0 0 5 5L15 13l5 2v4a2 2 0 0 1-2 2A16 16 0 0 1 3 6a2 2 0 0 1 2-2Z',
        'mail' => 'M4 6h16a1 1 0 0 1 1 1v10a1 1 0 0 1-1 1H4a1 1 0 0 1-1-1V7a1 1 0 0 1 1-1ZM3 7l9 6 9-6',
        'building' => 'M4 21V5a1 1 0 0 1 1-1h8a1 1 0 0 1 1 1v16M14 9h5a1 1 0 0 1 1 1v11M3 21h18M8 8h2M8 12h2M8 16h2',
        'pin' => 'M12 21s7-6.2 7-11a7 7 0 1 0-14 0c0 4.8 7 11 7 11ZM12 12a2.5 2.5 0 1 0 0-5 2.5 2.5 0 0 0 0 5Z',
        'inbound' => 'M4 12h12m-5-5 5 5-5 5',
        'clock' => 'M12 7v5l3 2M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z',
        'user' => 'M12 12a4 4 0 1 0 0-8 4 4 0 0 0 0 8ZM5 20a7 7 0 0 1 14 0',
        'check' => 'm5 12 5 5 9-10',
        'alert' => 'M12 8v5M12 17h.01M10.3 4.5 2.8 17.5A2 2 0 0 0 4.5 20.5h15a2 2 0 0 0 1.7-3L13.7 4.5a2 2 0 0 0-3.4 0Z',
        'chat' => 'M21 12a8 8 0 0 1-11.5 7.2L4 20l1-4.5A8 8 0 1 1 21 12Z',
        'chev' => 'm9 6 6 6-6 6',
    ];
    $tierClass = ['hot' => 'bg-accent-soft text-accent', 'warm' => 'bg-surface-3 text-ink', 'cold' => 'bg-surface-3 text-ink-2'][$lead->tier] ?? 'bg-surface-3 text-ink-2';
@endphp

@php
    $canMail = auth()->user()->canAct() && ! $lead->erased_at && \App\Actions\Leads\SendLeadEmail::canEmail($lead);
    $canChat = auth()->user()->canAct() && ! $lead->erased_at && app(\App\Services\Messaging\ConversationService::class)->canMessage($lead);
@endphp

@section('content')
<div class="rec relative flex min-h-0 flex-1 flex-col overflow-y-auto">
    {{-- Where you are --}}
    <div class="flex h-[52px] shrink-0 items-center gap-2 px-5 text-[13px] md:px-8">
        <a href="{{ route('today') }}" class="text-ink-3 transition hover:text-ink">{{ __('Today') }}</a>
        <svg viewBox="0 0 24 24" class="size-3.5 text-ink-3" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="{{ $ic['chev'] }}"/></svg>
        <span class="truncate font-medium">{{ $lead->fullName() }}</span>
        <a href="{{ route('leads.show', $lead->uuid) }}" class="ms-auto shrink-0 text-ink-3 transition hover:text-ink">{{ __('Meetings, follow-ups and CRM') }}</a>
    </div>

    {{-- Header: the person, the one sentence, the clock, the actions on one line --}}
    <header class="border-t border-line px-5 pt-6 pb-5 md:px-8">
        <div class="flex flex-col gap-5 xl:flex-row xl:items-start xl:justify-between xl:gap-x-10">
            <div class="flex min-w-0 gap-5">
            <span class="av av-{{ $hue }} hidden size-12 shrink-0 place-items-center rounded-full text-[16px] font-semibold sm:grid">{{ $initials }}</span>
            <div class="min-w-0">
                <h1 class="text-[22px] font-semibold leading-7 tracking-[-0.015em]">{{ $lead->fullName() }}</h1>
                <p class="mt-1 text-[14px] text-ink-3">{{ collect([$lead->job_title, $lead->company])->filter()->implode(' · ') ?: __('No role or company on file') }}</p>
                <p class="mt-3 text-[15px] leading-relaxed text-ink">{{ $line }}</p>
                <div class="mt-4 flex flex-wrap items-center gap-2 text-[12.5px]">
                    @if ($lead->emergency)<span class="rounded-md bg-late-soft px-2 py-0.5 font-semibold text-late" title="{{ __('The message says “:word”', ['word' => $lead->emergency_reason]) }}">{{ __('Emergency') }} · “{{ $lead->emergency_reason }}”</span>@endif
                    <span class="rounded-md border border-line bg-surface px-2 py-0.5 text-ink-2">{{ __(':tier · score :score', ['tier' => ucfirst((string) $lead->tier), 'score' => $lead->score]) }}</span>
                    <span class="rounded-md border border-line bg-surface px-2 py-0.5 text-ink-2">{{ $lead->source?->name ?? __('Direct') }}</span>
                    <span class="rounded-md border border-line bg-surface px-2 py-0.5 text-ink-2">{{ $lead->owner?->name ?? __('Unassigned') }}</span>
                    @if ($lead->isClosed())<span class="rounded-full bg-surface-3 px-2.5 py-1 font-medium text-ink-2">{{ __('Closed · :closed_reason', ['closed_reason' => \App\Models\Lead::closeLabel($lead->closed_reason)]) }}</span>@endif
                    @if ($localTime)<span class="rounded-md border border-line bg-surface px-2 py-0.5 text-ink-2">{{ __(':time there · estimated', ['time' => $localTime]) }}</span>@endif
                </div>
                </div>
            </div>
            <div class="flex shrink-0 flex-col items-start gap-3 xl:items-end">
            @if ($waiting)
                <div x-data="focusClock" data-due="{{ $dueMs }}" class="xl:text-end">
                    <div :class="captionClass" x-text="caption"></div>
                    <div :class="clockClass" x-text="label"></div>
                </div>
            @endif
                <div class="flex w-full flex-wrap items-center gap-2 xl:w-auto xl:flex-nowrap">
                @if ($lead->isClosed())@if (! $lead->erased_at)@can('act')<form data-quiet method="post" action="{{ route('leads.reopen', $lead->uuid) }}" class="flex-1 sm:flex-none">@csrf<button type="submit" class="inline-flex h-10 w-full items-center justify-center rounded-xl bg-accent px-5 text-[14px] font-medium text-accent-ink transition hover:bg-accent-hover active:scale-[.98]">{{ __('Reopen this lead') }}</button></form>@endcan @endif @else
                <a href="{{ $href }}" class="inline-flex h-10 flex-1 items-center justify-center gap-2 sm:flex-none rounded-xl bg-accent px-5 text-[14px] font-medium text-accent-ink transition hover:bg-accent-hover">
                    <svg viewBox="0 0 24 24" class="size-[18px]" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><path d="{{ $action === 'Call' ? $ic['phone'] : $ic['mail'] }}"/></svg>
                    {{ __(':action now', ['action' => __($action)]) }}
                </a>
                @endif
                @if ($action === 'Call' && $lead->email)<a href="mailto:{{ $lead->email }}" class="btn2">{{ __('Email') }}</a>@endif
                @if ($waLink)<a href="{{ $waLink }}" target="_blank" rel="noopener" class="btn2">{{ __('WhatsApp') }}</a>@endif
                    @can('act')
                    @if ($waiting)<label for="tab-contact" class="btn2 cursor-pointer">{{ __('Record contact') }}</label>@endif
                    @unless ($lead->erased_at)
                    <details class="rec-more" data-menu id="lead-more">
                        <summary class="btn2 cursor-pointer list-none" aria-label="{{ __('More actions') }}">{{ __('More') }}<svg viewBox="0 0 24 24" class="size-4" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m6 9 6 6 6-6"/></svg></summary>
                        <div class="rec-pop">
                            @include('leads.partials.merge-another', ['part' => 'menu'])
                            @include('leads.partials.do-not-contact', ['part' => 'menu'])
                            @unless ($lead->isClosed())
            <details id="close-lead" class="rec-item">
                <summary>{{ __('Close this lead') }}</summary>
                <form data-quiet method="post" action="{{ route('leads.close', $lead->uuid) }}" class="grid gap-2.5">
                    @csrf
                    <p class="text-[12.5px] text-ink-3">{{ __('A closed lead stops its reminders and leaves the "no next step" lists. You can reopen it later.') }}</p>
                    <label class="text-[12.5px] font-medium text-ink-2" for="cl-reason">{{ __('Why?') }} <span class="text-late" aria-hidden="true">*</span><span class="sr-only">{{ __('(required)') }}</span></label>
                    <select id="cl-reason" name="reason" required class="h-10 rounded-lg border border-line bg-surface px-3 text-[14px]"><option value="" selected disabled>{{ __('Choose…') }}</option>@foreach (\App\Models\Lead::CLOSE_REASONS as $k => $label)<option value="{{ $k }}">{{ __($label) }}</option>@endforeach</select>
                    <label class="text-[12.5px] font-medium text-ink-2" for="cl-note">{{ __('Note (optional)') }}</label>
                    <input id="cl-note" name="note" maxlength="300" class="h-10 rounded-lg border border-line bg-surface px-3 text-[14px]">
                    <button type="submit" class="h-10 rounded-lg border border-line-strong text-[14px] font-medium transition hover:bg-surface-2">{{ __('Close the lead') }}</button>
                </form>
            </details>
                            @endunless
                        </div>
                    </details>
                    @endunless
                    @endcan
                </div>
            </div>
        </div>
        {{-- What really happened so far, each step on its own: an automatic reply is not contact, contact is not an answer. --}}
                @php $steps = app(\App\Services\Leads\LeadOutcomes::class)->forLead($lead); @endphp
                <ol class="rec-steps" aria-label="{{ __('What happened next') }}">
                    @foreach (\App\Services\Leads\LeadOutcomes::STEPS as $key => $label)
                        <li class="flex items-center gap-1.5 {{ $steps[$key] ? 'text-ink' : 'text-ink-3' }}">
                            <span aria-hidden="true" class="grid size-4 place-items-center rounded-full {{ $steps[$key] ? 'bg-ok-soft text-ok' : 'border border-line' }}">@if ($steps[$key])<svg viewBox="0 0 24 24" class="size-3" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12.5l4.5 4.5L19 7.5"/></svg>@endif</span>
                            {{ __($label) }}@if ($steps[$key])<span class="clock text-ink-3">{{ app(\App\Support\WorkspaceTime::class)->show($steps[$key], 'j M, H:i') }}</span>@else<span class="sr-only">{{ __('not yet') }}</span>@endif
                        </li>
                    @endforeach
                </ol>
    </header>

    {{-- Phone: while the reply clock runs it stays pinned at the top with the one action, so the deadline is never scrolled away. --}}
    @if ($waiting && ! $lead->isClosed())
        <div class="sticky top-0 z-10 flex items-center justify-between gap-3 border-y border-line bg-surface/95 px-5 py-2 backdrop-blur md:hidden" x-data="focusClock" data-due="{{ $dueMs }}">
            <div class="min-w-0"><div class="text-[11.5px] font-medium text-ink-3" x-text="caption"></div><div :class="barClass" x-text="label"></div></div>
            <a href="{{ $href }}" class="inline-flex h-9 shrink-0 items-center rounded-lg bg-accent px-4 text-[13.5px] font-medium text-accent-ink">{{ __(':action now', ['action' => __($action)]) }}</a>
        </div>
    @endif

    {{-- One record layout for every module: facts on the left, writing and history in the wide middle, what is planned on the right. --}}
    <div class="rec-wrap">
    <div class="rec-grid">
        <section class="rec-mid" aria-label="{{ __('Activity') }}">
            @include('leads.partials.erased-notice')
            @include('leads.partials.do-not-contact', ['part' => 'status'])
            @include('leads.partials.duplicates')
            @include('leads.partials.merge-another', ['part' => 'status'])
            @include('leads.partials.review')
            @include('leads.partials.rebook')
            @if ($lead->isClosed())
            @if ($lead->isClosed())
            <div class="rec-card" role="status">
                <p class="text-[14px] font-medium">{{ __('Closed: :closed_reason', ['closed_reason' => \App\Models\Lead::closeLabel($lead->closed_reason)]) }}</p>
                <p class="mt-0.5 text-[12.5px] text-ink-3">{{ $lead->closed_by ? __('By :name, :ago.', ['name' => $lead->closed_by, 'ago' => $lead->closed_at->diffForHumans()]) : ucfirst($lead->closed_at->diffForHumans()).'.' }} {{ __('Its reminders are cancelled and it is out of the waiting lists.') }}</p>
                @if (! $lead->erased_at)@can('act')<form data-quiet method="post" action="{{ route('leads.reopen', $lead->uuid) }}" class="mt-3">@csrf<button type="submit" class="inline-flex h-10 items-center rounded-lg border border-line-strong px-4 text-[13.5px] font-medium transition hover:bg-surface-3">{{ __('Reopen this lead') }}</button></form>@endcan @endif
            </div>
            @endif
            @endif
            @if (filled($lead->message))
                <figure class="rec-card" aria-label="{{ $lead->first_name ? __('What :name wrote', ['name' => $lead->first_name]) : __('What the customer wrote') }}">
                    <figcaption class="text-[12px] font-medium text-ink-3">{{ $lead->first_name ? __('What :name wrote', ['name' => $lead->first_name]) : __('What the customer wrote') }}</figcaption>
                    <blockquote class="mt-1.5 whitespace-pre-line break-words text-[14px] leading-relaxed text-ink">{{ $lead->message }}</blockquote>
                </figure>
            @endif
            @can('act')
            <div class="rec-card rec-tabs" role="group" aria-label="{{ __('Write') }}">
                <div class="rec-tablist">
                    <input type="radio" name="rec-tab" id="tab-note" class="sr-only" checked><label for="tab-note">{{ __('Note') }}</label>
                    @if ($canMail)<input type="radio" name="rec-tab" id="tab-email" class="sr-only"><label for="tab-email">{{ __('Email') }}</label>@endif
                    @if ($canChat)<input type="radio" name="rec-tab" id="tab-whatsapp" class="sr-only"><label for="tab-whatsapp">{{ __('WhatsApp') }}</label>@endif
                    <input type="radio" name="rec-tab" id="tab-followup" class="sr-only"><label for="tab-followup">{{ __('Follow-up') }}</label>
                    @if ($waiting)<input type="radio" name="rec-tab" id="tab-contact" class="sr-only"><label for="tab-contact">{{ __('Record contact') }}</label>@endif
                </div>
                <div data-panel="note">
            <form data-quiet method="post" action="{{ route('leads.note', $lead->uuid) }}" class="rec-note">
                @csrf
                <label for="note-body" class="sr-only">{{ __('Write a note') }}</label>
                <textarea id="note-body" name="body" rows="2" maxlength="1000" required aria-label="{{ __('Note about this lead (required)') }}" placeholder="{{ __('Write a note about this lead… (type @ and a teammate\'s name to tell them)') }}" class="w-full resize-none bg-transparent px-1 py-1 text-[14px] outline-none placeholder:text-ink-3">{{ old('body') }}</textarea>
                @error('body')<p class="px-1 text-[12.5px] text-err">{{ $message }}</p>@enderror
                @php
                    $people = \App\Services\Leads\Mentions::people(auth()->user());
                @endphp
                <div class="flex flex-wrap items-center justify-between gap-2 pt-1">
                    @if ($people->isNotEmpty())
                        <div class="flex min-w-0 items-center gap-2">
                            <label for="note-mention" class="shrink-0 text-[12.5px] text-ink-3">{{ __('Tell') }}</label>
                            <select id="note-mention" name="mention" class="h-9 min-w-0 max-w-[200px] rounded-lg border border-line bg-surface px-2.5 text-[13px] text-ink-2" aria-describedby="note-mention-hint">
                                <option value="">{{ __('Nobody (just save)') }}</option>
                                @foreach ($people as $p)<option value="{{ $p->id }}" @selected((string) old('mention') === (string) $p->id)>{{ $p->name }}</option>@endforeach
                            </select>
                        </div>
                        <span id="note-mention-hint" class="sr-only">{{ __('The person you choose gets an email with your note and a link to this lead, if they are allowed to open it.') }}</span>
                    @else
                        <span></span>
                    @endif
                    <button type="submit" class="h-9 rounded-lg border border-line-strong px-4 text-[13.5px] font-medium text-ink-2 transition hover:bg-surface-3">{{ __('Save note') }}</button>
                </div>
            </form>
                </div>
                @if ($canMail)<div data-panel="email">@include('leads.partials.email')</div>@endif
                @if ($canChat)
                <div data-panel="whatsapp">
                    <p class="text-[13.5px] text-ink-2">{{ __('The message is saved on this lead, and the record says whether it really went out. Suggested wording and saved replies are in the same box.') }}</p>
                    <a href="{{ route('leads.show', $lead->uuid) }}#conversation" class="btn2 mt-3">{{ __('Open the WhatsApp conversation') }}</a>
                </div>
                @endif
                <div data-panel="followup">
            <form data-quiet method="post" action="{{ route('leads.followups.store', $lead->uuid) }}" class="grid max-w-md gap-2.5">
                @csrf
                <div class="grid gap-2.5">
                    <label class="text-[12.5px] font-medium text-ink-2" for="fk-kind">{{ __('What to do') }} <span class="text-late" aria-hidden="true">*</span><span class="sr-only">{{ __('(required)') }}</span></label>
                    <select id="fk-kind" name="kind" required class="h-10 rounded-lg border border-line bg-surface px-3 text-[14px]"><option value="" selected disabled>{{ __('Choose…') }}</option>@foreach (\App\Models\FollowUp::KINDS as $k => $l)<option value="{{ $k }}">{{ __($l) }}</option>@endforeach</select>
                    <label class="text-[12.5px] font-medium text-ink-2" for="fk-due">{{ __('When (:time_zone)', ['time_zone' => $timeZone]) }} <span class="text-late" aria-hidden="true">*</span><span class="sr-only">{{ __('(required)') }}</span></label>
                    <input id="fk-due" type="datetime-local" name="due_at" required value="{{ old('due_at', now()->setTimezone($timeZone)->addDay()->setTime(9, 0)->format('Y-m-d\TH:i')) }}" class="h-10 min-w-0 rounded-lg border border-line bg-surface px-2 text-[13.5px]">
                </div>
                @error('due_at')<p class="text-[12.5px] text-err">{{ $message }}</p>@enderror
                <label class="text-[12.5px] font-medium text-ink-2" for="fk-note">{{ __('Note (optional)') }}</label>
                <input id="fk-note" name="note" maxlength="300" placeholder="{{ __('Up to 300 characters') }}" class="h-10 rounded-lg border border-line bg-surface px-3 text-[14px] outline-none placeholder:text-ink-3 focus:border-accent">
                <button type="submit" class="h-10 rounded-lg border border-line-strong text-[14px] font-medium transition hover:bg-surface-2">{{ __('Add follow-up') }}</button>
            </form>
                </div>
                @if ($waiting)
                <div data-panel="contact" id="record-contact">
                <form data-quiet method="post" action="{{ route('leads.contacted', $lead->uuid) }}" class="grid max-w-md gap-3">
                    @csrf
                    <label class="text-[13px] text-ink-2" for="contact-channel">{{ __('How') }}</label>
                    <select id="contact-channel" name="channel" required class="h-10 rounded-lg border border-line bg-surface px-3 text-[14px]"><option value="" selected disabled>{{ __('How? *') }}</option><option value="call">{{ __('Call') }}</option><option value="whatsapp">{{ __('WhatsApp') }}</option><option value="email">{{ __('Email') }}</option><option value="meeting">{{ __('Meeting') }}</option></select>
                    <input name="note" maxlength="200" placeholder="{{ __('Optional note') }}" aria-label="{{ __('Note') }}" class="h-10 rounded-lg border border-line bg-surface px-3 text-[14px] outline-none placeholder:text-ink-3 focus:border-accent">
                    <button type="submit" class="h-10 rounded-lg border border-line-strong text-[14px] font-medium text-ink-2 transition hover:bg-surface-3">{{ __('Mark as contacted') }}</button>
                </form>
                </div>
                @endif
            </div>
            @endcan
            <div class="rec-card">
            <h2 class="text-[13px] font-semibold text-ink">{{ __('Activity') }}</h2>
            @if ($feed->isEmpty())
                <p class="mt-4 text-[14px] text-ink-3">{{ __('Nothing has happened yet. The first call or message will appear here.') }}</p>
            @else
            <ol class="mt-5 grid max-w-2xl gap-6">
                @foreach ($feed as $item)
                    @php
                        $tone = ['alert' => ['bg-late-soft', 'text-late', 'alert'], 'in' => ['bg-accent-soft', 'text-accent', 'chat'], 'out' => ['bg-ok-soft', 'text-ok', 'chat'], 'note' => ['bg-warn-soft', 'text-warn', 'chat'], 'event' => ['bg-surface-3', 'text-ink-3', 'inbound']][$item['kind']];
                    @endphp
                    <li class="rise flex gap-4" style="--i: {{ min($loop->index, 8) }}">
                        <span class="grid size-8 shrink-0 place-items-center rounded-full {{ $tone[0] }} {{ $tone[1] }}">
                            <svg viewBox="0 0 24 24" class="size-4" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="{{ $ic[$tone[2]] }}"/></svg>
                        </span>
                        <div class="min-w-0 flex-1">
                            <p class="min-w-0 text-[14px] leading-relaxed [overflow-wrap:anywhere] {{ $item['kind'] === 'alert' ? 'font-medium text-ink' : 'text-ink-2' }}">{{ \Illuminate\Support\Str::limit($item['text'], 320) }}</p>
                            <p class="mt-0.5 text-[12.5px] text-ink-3">{{ isset($item['meta']) ? $item['meta'].' · ' : '' }}{{ $item['at']->diffForHumans() }}</p>
                        </div>
                    </li>
                @endforeach
            </ol>
            @if ($feedTotal > $feed->count())
                <p class="mt-6 max-w-2xl text-[13px] text-ink-3">{{ __('Showing the latest :count of :feed_total activities.', ['count' => $feed->count(), 'feed_total' => number_format($feedTotal)]) }}
                    <a href="{{ request()->fullUrlWithQuery(['feed' => min(300, $feedSize + 30)]) }}" class="ms-1 font-medium text-accent hover:underline">{{ __('Show 30 older') }}</a></p>
            @endif
            @endif
            </div>
        </section>

        <aside class="rec-col rec-right" aria-label="{{ __('Next steps') }}">
            @can('act')
            <section>
            <h2 class="text-[13px] font-semibold text-ink">{{ __('Next steps') }}</h2>
            @if ($followUps->isNotEmpty())
            <ul class="mt-3 grid gap-2.5 text-[13.5px]">
                @foreach ($followUps as $f)
                    <li class="flex items-start gap-3">
                        <form data-quiet method="post" action="{{ route('followups.complete', $f->uuid) }}">@csrf<button type="submit" class="mt-0.5 grid size-5 place-items-center rounded-full border border-line-strong text-transparent transition hover:border-ok hover:text-ok" aria-label="{{ __('Mark done') }}"><svg viewBox="0 0 24 24" class="size-3" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><path d="{{ $ic['check'] }}"/></svg></button></form>
                        <div class="min-w-0 flex-1">
                            <div class="{{ $f->due_at->isPast() ? 'text-late' : 'text-ink' }}">{{ __(\App\Models\FollowUp::KINDS[$f->kind] ?? ucfirst($f->kind)) }} · {{ $f->due_at->copy()->setTimezone($timeZone)->translatedFormat('j M, H:i') }}</div>
                            @if ($f->note)<div class="truncate text-[12.5px] text-ink-3">{{ $f->note }}</div>@endif
                        </div>
                    </li>
                @endforeach
            </ul>
            @elseif ($lead->isClosed())
            <p class="mt-3 text-[13.5px] text-ink-3">{{ __('Nothing planned: this lead is closed.') }}</p>
            @elseif ($lead->first_response_at !== null)
            <p class="mt-3 rounded-xl bg-warn-soft px-3.5 py-2.5 text-[13.5px] text-warn" role="status"><b class="font-medium">{{ __('No next step is planned.') }}</b> {{ __('Someone made first contact :ago. Plan a follow-up below, or close the lead if it is finished.', ['ago' => $lead->first_response_at->diffForHumans()]) }}</p>
            @else
            <p class="mt-3 text-[13.5px] text-ink-3">{{ __('Nothing planned yet.') }}</p>
            @endif
            </section>
            @unless ($lead->isClosed())
            @if (! $hasChase)
            <form data-quiet method="post" action="{{ route('leads.chase', $lead->uuid) }}" class="grid gap-2.5" aria-label="{{ __('Plan a chase') }}">
                @csrf
                <p class="text-[13.5px] font-medium">{{ __('Chase them if they go quiet') }}</p>
                <p class="text-[12.5px] text-ink-3">{{ __('Plans reminders for you. HizFlow sends nothing. If the customer replies, the rest of the chase is cancelled by itself.') }}</p>
                <label class="text-[12.5px] font-medium text-ink-2" for="ch-preset">{{ __('When') }} <span class="text-late" aria-hidden="true">*</span><span class="sr-only">{{ __('(required)') }}</span></label>
                <select id="ch-preset" name="preset" required class="h-10 rounded-lg border border-line bg-surface px-3 text-[14px]"><option value="" selected disabled>{{ __('Choose…') }}</option>@foreach (\App\Actions\FollowUps\PlanChase::PRESETS as $k => $p)<option value="{{ $k }}">{{ __($p['label']) }}</option>@endforeach</select>
                <label class="text-[12.5px] font-medium text-ink-2" for="ch-kind">{{ __('How') }} <span class="text-late" aria-hidden="true">*</span><span class="sr-only">{{ __('(required)') }}</span></label>
                <select id="ch-kind" name="kind" required class="h-10 rounded-lg border border-line bg-surface px-3 text-[14px]"><option value="" selected disabled>{{ __('Choose…') }}</option>@foreach (\App\Actions\FollowUps\PlanChase::KINDS as $k => $label)<option value="{{ $k }}">{{ __($label) }}</option>@endforeach</select>
                <button type="submit" class="h-10 rounded-lg border border-line-strong text-[14px] font-medium transition hover:bg-surface-2">{{ __('Plan the chase') }}</button>
            </form>
            @endif
            @endunless
            @endcan
            @include('leads.partials.tags')
            @include('leads.partials.parties')
            @include('leads.partials.attachments')
        </aside>

        <aside class="rec-col rec-left" aria-label="{{ __('About this lead') }}">
            <section>
            <h2 class="mt-8 text-[13px] font-semibold text-ink">{{ __('About') }}</h2>
            <dl class="mt-4 grid gap-4 text-[13.5px]">
                @foreach ([['phone', 'Phone', $lead->phone, true], ['mail', 'Email', $lead->email, false], ['building', 'Company', $lead->company, false], ['pin', 'Country', $lead->country ? \App\Support\Countries::all()[strtoupper($lead->country)] ?? $lead->country : null, false], ['pin', 'Postcode', $lead->postcode ? \App\Support\Postcode::display($lead->postcode) : null, true], ['clock', 'Received', app(\App\Support\WorkspaceTime::class)->show($lead->received_at, 'j M Y, H:i'), false], ['user', 'Owner', $lead->owner?->name, false]] as [$icon, $label, $value, $mono])
                    <div class="flex items-start gap-3">
                        <svg viewBox="0 0 24 24" class="mt-0.5 size-4 shrink-0 text-ink-3" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="{{ $ic[$icon] }}"/></svg>
                        <div class="min-w-0 flex-1">
                            <dt class="text-[12px] text-ink-3">{{ __($label) }}</dt>
                            <dd class="truncate {{ $mono ? 'clock' : ($icon === 'mail' ? 'ltr-iso' : '') }} {{ $value ? '' : 'text-ink-3' }}">{{ $value ?: __('Not on file') }}</dd>
                        </div>
                    </div>
                @endforeach
            </dl>
            </section>
            @include('leads.partials.details')
            @if (! empty($lead->attribution))
            <section>
            <h2 class="mt-8 text-[13px] font-semibold text-ink">{{ __('Where it came from') }}</h2>
            <dl class="mt-3 grid gap-2.5 text-[13px]">
                @foreach (\App\Services\Leads\Attribution::FIELDS as $key => $text)
                    @if (! empty($lead->attribution[$key]))
                        <div><dt class="text-[12px] text-ink-3">{{ __($text) }}</dt><dd class="break-words">{{ $lead->attribution[$key] }}</dd></div>
                    @endif
                @endforeach
            </dl>
            </section>
            @endif
            @if ($reasons->isNotEmpty())
            <section>
            <h2 class="mt-8 text-[13px] font-semibold text-ink">{{ __('Why :score', ['score' => $lead->score]) }}</h2>
            <ul class="mt-3 grid gap-2.5 text-[13px] text-ink-2">
                @foreach ($reasons as $r)
                    <li class="flex items-start gap-2.5"><svg viewBox="0 0 24 24" class="mt-0.5 size-4 shrink-0 text-ok" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="{{ $ic['check'] }}"/></svg><span>{{ $r['label'] }}</span></li>
                @endforeach
            </ul>
            </section>
            @endif
        </aside>
    </div>
    </div>
</div>
@endsection
