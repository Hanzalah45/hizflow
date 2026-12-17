@extends('layouts.shell')
@section('title', __('New lead'))

@section('content')
<x-ui.form-page title="{{ __('New lead') }}" sub="{{ __('Add someone who called, walked in or was referred. HizFlow scores the lead, picks an owner and starts the reply timer, just like a lead from your website.') }}"
    :action="route('leads.store')" :back="route('leads.list')" submit="{{ __('Create lead') }}">
    @if (session('possibleDuplicates'))
        <div class="col-span-full min-w-0 rounded-xl border border-warn/40 bg-warn-soft px-4 py-3.5 text-[14px]" role="alert">
            <p class="font-semibold text-ink">{{ trans_choice('This person may already be a lead.|This person may already be a lead in :count places.', count(session('possibleDuplicates'))) }}</p>
            <p class="mt-1 text-[13px] text-ink-2">{{ __('An open lead has the same email or phone. Open it to carry on there, or save this one anyway and it is linked to the earlier lead.') }}</p>
            <ul class="mt-2.5 grid min-w-0 grid-cols-1 gap-1.5" role="list">
                @foreach (session('possibleDuplicates') as $d)
                    <li class="flex min-w-0 flex-wrap items-center justify-between gap-x-3 gap-y-1.5 rounded-lg bg-surface px-3 py-2">
                        <span class="min-w-0 max-w-full flex-1 basis-48"><span class="block truncate font-medium">{{ $d['name'] }}</span><span class="block truncate text-[12.5px] text-ink-3">{{ collect([$d['contact'], $d['owner'] ? __('Owner').': '.$d['owner'] : null, $d['received']])->filter()->implode(' · ') }}</span></span>
                        <a href="{{ $d['url'] }}" class="inline-flex h-9 shrink-0 items-center rounded-lg border border-line-strong px-3 text-[13px] font-medium text-ink-2 transition hover:bg-surface-3">{{ __('Open this lead') }}</a>
                    </li>
                @endforeach
            </ul>
            <button type="submit" name="save_duplicate" value="1" class="mt-3 inline-flex h-10 items-center rounded-xl bg-accent px-4 text-[13.5px] font-medium text-accent-ink transition hover:bg-accent-hover">{{ __('Save it anyway') }}</button>
        </div>
    @endif
    <x-ui.f-input name="name" label="{{ __('Name') }}" required minlength="2" maxlength="160"/>
    <x-ui.f-input name="company" label="{{ __('Company') }}" maxlength="190"/>
    <p class="col-span-full -mb-1 text-[13px] text-ink-2">{{ __('Email or phone: give at least one of the two.') }}</p>
    <x-ui.f-input name="email" label="{{ __('Email') }}" type="email" maxlength="190"/>
    <x-ui.f-input name="phone" label="{{ __('Phone (with country code)') }}" type="tel" inputmode="tel" maxlength="40" placeholder="+971 4 555 0188"/>
    <x-ui.f-input name="job_title" label="{{ __('Job title') }}" maxlength="190"/>
    <x-ui.f-input name="postcode" label="{{ __('Postcode') }}" maxlength="12" autocomplete="postal-code" hint="{{ __('Optional. Used for area rules.') }}"/>
    <x-ui.f-select name="country" label="{{ __('Country') }}"><option value="">{{ __('Not set') }}</option>@foreach ($countries as $code => $label)<option value="{{ $code }}" @selected(old('country') === $code)>{{ __($label) }}</option>@endforeach</x-ui.f-select>
    <x-ui.f-select name="source_id" label="{{ __('Where it came from') }}" hint="{{ __('Leave it as Manual entry for a phone call or a walk-in.') }}"><option value="">{{ __('Manual entry') }}</option>@foreach ($sources as $s)<option value="{{ $s->id }}" @selected((string) old('source_id') === (string) $s->id)>{{ $s->name }}</option>@endforeach</x-ui.f-select>
    <x-ui.f-area name="message" label="{{ __('Notes') }}" rows="3" maxlength="4000" hint="{{ __('What they asked for, up to 4,000 characters. HizFlow reads it to judge how ready they are to buy.') }}"/>
    @if (app(\App\Support\RecordVisibility::class)->canReassign())<x-ui.f-select name="owner_id" label="{{ __('Owner') }}"><option value="">{{ __('Choose by the routing rules') }}</option>@foreach ($owners as $o)<option value="{{ $o->id }}" @selected((string) old('owner_id') === (string) $o->id)>{{ $o->name }}</option>@endforeach</x-ui.f-select>@endif
    <x-ui.f-select name="temperature" label="{{ __('Temperature (your judgement)') }}" hint="{{ __('Kept apart from the score. A re-score never changes it.') }}"><option value="">{{ __('Not set (use the score)') }}</option>@foreach (['hot', 'warm', 'cold'] as $t)<option value="{{ $t }}" @selected(old('temperature') === $t)>{{ ucfirst($t) }}</option>@endforeach</x-ui.f-select>
    <x-ui.f-input name="temperature_reason" label="{{ __('Why this temperature (optional)') }}" wide maxlength="200"/>
    <div class="sm:col-span-2">
        <label class="flex items-start gap-3 text-[14px]"><input type="checkbox" id="consent" name="consent" value="1" @checked(old('consent')) class="mt-1 size-4 accent-[var(--color-accent)]"><span>{{ __('This person has agreed to be contacted') }}<span class="mt-0.5 block text-[12.5px] text-ink-3">{{ __('Ticking this records consent. Leaving it empty records nothing; it is not a refusal.') }}</span></span></label>
    </div>
</x-ui.form-page>
@endsection
