@extends('layouts.shell')
@section('title', $automation->exists ? __('Edit automation') : __('New automation'))

@php
    $conditions = old('conditions', $automation->conditions ?? []);
    $actions = old('actions', $automation->actions ?? []);
    $field = 'h-10 w-full rounded-lg border border-line bg-surface px-3 text-[14px] outline-none transition placeholder:text-ink-3 focus:border-accent';
    $label = 'mb-1 block text-[12.5px] font-medium text-ink-2';
    $h = 'text-[13px] font-semibold text-ink';
    $back = route('automations.index');
@endphp

@section('content')
<div class="flex min-h-0 flex-1 flex-col overflow-y-auto">
    <header class="shrink-0 px-5 pt-8 pb-5 md:px-10">
        <a href="{{ $back }}" class="text-[13px] text-ink-3 transition hover:text-ink"><svg viewBox="0 0 24 24" class="me-1 inline size-3.5 -translate-y-px rtl:-scale-x-100" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M15 6l-6 6 6 6"/></svg>{{ __('Automations') }}</a>
        <h1 class="mt-3 text-[22px] font-semibold leading-[34px] tracking-[-0.015em]">{{ $automation->exists ? __('Edit :name', ['name' => $automation->name]) : __('New automation') }}</h1>
        <p class="mt-1 max-w-2xl text-[14px] text-ink-2">{{ __('Pick what starts it, optionally narrow it down, then say what it does.') }}</p>
    </header>

    <form method="post" action="{{ $automation->exists ? route('automations.update', $automation) : route('automations.store') }}" novalidate class="shrink-0 border-t border-line px-5 py-7 md:px-10">
        @csrf @if ($automation->exists) @method('PUT') @endif
        <div class="grid max-w-4xl gap-8">
            <section aria-label="{{ __('Name and trigger') }}" class="grid gap-5 sm:grid-cols-2">
                <x-ui.f-input name="name" label="{{ __('Name') }}" required minlength="2" maxlength="120" :value="$automation->name" hint="{{ __('2 to 120 characters. Each automation needs its own name.') }}"/>
                <div>
                    <label class="mb-1.5 block text-[13px] font-medium text-ink-2" for="trigger">{{ __('When this happens') }} <span class="text-late" aria-hidden="true">*</span><span class="sr-only">{{ __('(required)') }}</span></label>
                    <select id="trigger" name="trigger" required class="h-10 w-full rounded-xl border border-line bg-surface px-3 text-[14px] outline-none focus:border-accent">@foreach (\App\Models\Automation::TRIGGERS as $key => $text)<option value="{{ $key }}" @selected(old('trigger', $automation->trigger) === $key)>{{ __($text) }}</option>@endforeach</select>
                </div>
            </section>

            <section aria-label="{{ __('Conditions') }}">
                <h2 class="{{ $h }}">{{ __('Only if') }} <span class="normal-case tracking-normal">{{ __('(optional, all must hold)') }}</span></h2>
                <p class="mt-1 text-[12.5px] text-ink-3">{{ __('Lead facts go with the lead triggers. Deal facts go with the deal trigger. Up to :value conditions.', ['value' => \App\Models\Automation::MAX_CONDITIONS]) }}</p>
                <div class="mt-3 grid gap-3">
                    @for ($i = 0; $i < \App\Models\Automation::MAX_CONDITIONS; $i++)
                        @php($c = $conditions[$i] ?? [])
                        <div class="grid gap-2 sm:grid-cols-[1.4fr_1fr_1fr]">
                            <div><label class="sr-only" for="cf{{ $i }}">{{ __('Fact :value', ['value' => $i + 1]) }}</label>
                                <select class="{{ $field }}" id="cf{{ $i }}" name="conditions[{{ $i }}][field]"><option value="">{{ __('No condition') }}</option>
                                    @foreach (\App\Models\Automation::FIELDS as $group => $fields)<optgroup label="{{ ($group === 'lead' ? __('Lead facts') : __('Deal facts')) }}">@foreach ($fields as $key => $text)<option value="{{ $key }}" @selected(($c['field'] ?? '') === $key)>{{ __($text) }}</option>@endforeach</optgroup>@endforeach
                                </select></div>
                            <div><label class="sr-only" for="co{{ $i }}">{{ __('Operator :value', ['value' => $i + 1]) }}</label><select class="{{ $field }}" id="co{{ $i }}" name="conditions[{{ $i }}][op]">@foreach (\App\Models\Automation::OPERATORS as $key => $text)<option value="{{ $key }}" @selected(($c['op'] ?? 'eq') === $key)>{{ __($text) }}</option>@endforeach</select></div>
                            <div><label class="sr-only" for="cv{{ $i }}">{{ __('Value :value', ['value' => $i + 1]) }}</label><input class="{{ $field }} @error('conditions.'.$i.'.value') border-err @enderror" id="cv{{ $i }}" name="conditions[{{ $i }}][value]" value="{{ $c['value'] ?? '' }}" maxlength="80" placeholder="{{ __('Value') }}"></div>
                            @error('conditions.'.$i.'.value')<p class="text-[12.5px] text-err sm:col-span-3">{{ $message }}</p>@enderror
                            @foreach (['type', 'body', 'due_in_hours', 'owner_id', 'stage_id'] as $part)@error('actions.'.$i.'.'.$part)<p class="text-[12.5px] text-err sm:col-span-3" role="alert">{{ $message }}</p>@enderror @endforeach
                        </div>
                    @endfor
                </div>
            </section>

            <section aria-label="{{ __('Actions') }}">
                <h2 class="{{ $h }}">{{ __('Then do') }} <span class="normal-case tracking-normal">{{ __('(in order)') }}</span></h2>
                @error('actions')<p class="mt-2 text-[12.5px] text-err" role="alert">{{ $message }}</p>@enderror
                <p class="mt-1 text-[12.5px] text-ink-3">{{ __('Up to :value actions. Leave "No action" to skip a slot.', ['value' => \App\Models\Automation::MAX_ACTIONS]) }}</p>
                <div class="mt-3 grid gap-3">
                    @for ($i = 0; $i < \App\Models\Automation::MAX_ACTIONS; $i++)
                        @php($a = $actions[$i] ?? [])
                        <div class="grid gap-3 rounded-2xl border border-line p-4 sm:grid-cols-3">
                            <div><label class="{{ __($label) }}" for="at{{ $i }}">{{ __('Action :value', ['value' => $i + 1]) }}</label>
                                <select class="{{ $field }}" id="at{{ $i }}" name="actions[{{ $i }}][type]"><option value="">{{ __('No action') }}</option>@foreach (\App\Models\Automation::ACTIONS as $key => $text)<option value="{{ $key }}" @selected(($a['type'] ?? '') === $key)>{{ __($text) }}</option>@endforeach</select></div>
                            <div class="sm:col-span-2"><label class="{{ __($label) }}" for="ab{{ $i }}">{{ __('Text (for a task or a note)') }}</label><input class="{{ $field }}" id="ab{{ $i }}" name="actions[{{ $i }}][body]" value="{{ $a['body'] ?? '' }}" maxlength="500" placeholder="{{ __('For example: Call this lead and offer a demo') }}"></div>
                            <div><label class="{{ __($label) }}" for="ah{{ $i }}">{{ __('Task due in (hours)') }}</label><input class="{{ $field }} clock" id="ah{{ $i }}" type="number" inputmode="numeric" step="1" min="1" max="720" name="actions[{{ $i }}][due_in_hours]" value="{{ $a['due_in_hours'] ?? 24 }}"><p class="mt-1 text-[12px] text-ink-3">{{ __('1 to 720 hours') }}</p></div>
                            <div><label class="{{ __($label) }}" for="ao{{ $i }}">{{ __('Owner (to assign)') }}</label><select class="{{ $field }}" id="ao{{ $i }}" name="actions[{{ $i }}][owner_id]"><option value="">{{ __('Choose') }}</option>@foreach ($owners as $o)<option value="{{ $o->id }}" @selected((string) ($a['owner_id'] ?? '') === (string) $o->id)>{{ $o->name }}</option>@endforeach</select></div>
                            <div><label class="{{ __($label) }}" for="as{{ $i }}">{{ __('Stage (to move to)') }}</label><select class="{{ $field }}" id="as{{ $i }}" name="actions[{{ $i }}][stage_id]"><option value="">{{ __('Choose') }}</option>@foreach ($stages as $s)<option value="{{ $s->id }}" @selected((string) ($a['stage_id'] ?? '') === (string) $s->id)>{{ $s->label ?? $s->name }}</option>@endforeach</select></div>
                            @foreach (['type', 'body', 'due_in_hours', 'owner_id', 'stage_id'] as $part)@error('actions.'.$i.'.'.$part)<p class="text-[12.5px] text-err sm:col-span-3" role="alert">{{ $message }}</p>@enderror @endforeach
                        </div>
                    @endfor
                </div>
            </section>

            <label class="flex min-h-10 cursor-pointer items-center gap-2.5 text-[14px] md:min-h-0"><input type="checkbox" name="enabled" value="1" class="size-4 accent-[var(--accent)]" @checked(old('enabled', $automation->enabled))>{{ __('Turned on') }}</label>
        </div>

        <div class="mt-4 flex max-w-4xl items-center gap-3">
            <button type="submit" class="h-10 rounded-xl bg-accent px-6 text-[14px] font-medium text-accent-ink transition hover:bg-accent-hover active:scale-[.98]">{{ __('Save automation') }}</button>
            <a href="{{ $back }}" class="h-10 content-center rounded-xl px-4 text-[14px] font-medium text-ink-2 transition hover:bg-surface-3">{{ __('Cancel') }}</a>
        </div>
    </form>
</div>
@endsection
