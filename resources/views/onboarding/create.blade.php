@extends('auth.shell')
@section('title', $first ? __('Set up your workspace') : __('New workspace'))

@section('form')
    <h1 class="text-[22px] leading-7 font-semibold tracking-[-0.015em]">{{ $first ? __('Set up your workspace') : __('Create another workspace') }}</h1>
    <p class="mt-1 mb-6 text-[14px] text-ink-2">{{ __('A workspace holds your leads, owners, rules and connections. Your :trial_days-day free trial starts now; no card is asked for.', ['trial_days' => $trialDays]) }}</p>
    <form method="post" action="{{ route('onboarding.store') }}" novalidate class="grid gap-4" x-data="busyForm" @submit="start" data-busy="Creating your workspace…">
        @csrf
        <x-ui.f-input name="name" label="{{ __('Company or workspace name') }}" required autofocus maxlength="120" hint="{{ __('Up to 120 characters.') }}"/>
        <x-ui.f-select name="country" label="{{ __('Country') }}" required hint="{{ __('Where your business is. It decides how phone numbers without a country code are read.') }}"><option value="">{{ __('Choose…') }}</option>@foreach ($countries as $code => $label)@php($zones = @\DateTimeZone::listIdentifiers(\DateTimeZone::PER_COUNTRY, strtoupper($code)) ?: [])<option value="{{ $code }}" data-tz="{{ in_array(config('locales.country_zone.'.strtoupper($code)), $zones, true) ? config('locales.country_zone.'.strtoupper($code)) : ($zones[0] ?? '') }}" @selected(old('country') === $code)>{{ __($label) }}</option>@endforeach</x-ui.f-select>
        <x-ui.f-select name="timezone" label="{{ __('Time zone') }}" required x-data="zoneGuess" :data-chosen="old('timezone') ? '1' : '0'" :hint="__('Used for times and business hours. We start from your device\'s time zone.')">@foreach ($timezones as $tz)<option value="{{ $tz }}" @selected(old('timezone', 'UTC') === $tz)>{{ str_replace(['_', '/'], [' ', ' / '], $tz) }} (UTC{{ now($tz)->format('P') }})</option>@endforeach</x-ui.f-select>
        <x-ui.f-select name="business_type" label="{{ __('What kind of business?') }}" required><option value="">{{ __('Choose…') }}</option>@foreach (\App\Models\Workspace::BUSINESS_TYPES as $k => $label)<option value="{{ $k }}" @selected(old('business_type') === $k)>{{ __($label) }}</option>@endforeach</x-ui.f-select>
        <x-ui.f-select name="team_size" label="{{ __('Team size') }}" required><option value="">{{ __('Choose…') }}</option>@foreach (\App\Models\Workspace::TEAM_SIZES as $k => $label)<option value="{{ $k }}" @selected(old('team_size') === (string) $k)>{{ __($label) }}</option>@endforeach</x-ui.f-select>
        <x-ui.f-select name="primary_use_case" label="{{ __('Main goal') }}" required><option value="">{{ __('Choose…') }}</option>@foreach (\App\Models\Workspace::USE_CASES as $k => $label)<option value="{{ $k }}" @selected(old('primary_use_case') === $k)>{{ __($label) }}</option>@endforeach</x-ui.f-select>
        <label class="flex cursor-pointer items-start gap-2.5 text-[13.5px]"><input type="checkbox" name="sample_data" id="sample" value="1" class="mt-0.5 size-4 accent-[var(--accent)]" @checked(old('sample_data'))><span>{{ __('Load sample leads so I can explore first') }} <span class="text-ink-3">{{ __('(clearly labelled, removable in one click)') }}</span></span></label>
        <button class="h-10 w-full rounded-xl bg-accent text-[14px] font-medium text-accent-ink transition hover:bg-accent-hover active:scale-[.98]" type="submit">{{ __('Create workspace') }}</button>
    </form>
    @unless ($first)<p class="mt-4 text-[13.5px]"><a href="{{ route('today') }}" class="text-accent hover:underline">{{ __('Cancel') }}</a></p>@endunless
    <form method="post" action="{{ route('logout') }}" class="mt-6 border-t border-line pt-4 text-[13px] text-ink-3">@csrf {{ __('Signed in as') }} <b class="font-medium text-ink-2">{{ auth()->user()->email }}</b>{{ __('. Not you?') }} <button type="submit" class="font-medium text-accent hover:underline">{{ __('Sign out') }}</button></form>
@endsection
