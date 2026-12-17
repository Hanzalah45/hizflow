@extends('layouts.shell')
@section('title', $contact->fullName())

@php
    $canAct = auth()->user()->canAct();
    $btn = 'inline-flex h-10 items-center rounded-xl px-3 text-[13.5px] font-medium text-ink-2 transition hover:bg-surface-3';
@endphp

@section('content')
<div class="rec flex min-h-0 flex-1 flex-col overflow-y-auto">
    <div class="flex h-[52px] shrink-0 items-center gap-2 px-5 text-[13px] md:px-8">
        <a href="{{ route('contacts.index') }}" class="text-ink-3 transition hover:text-ink">{{ __('Contacts') }}</a>
        <span class="text-ink-3">/</span>
        <span class="truncate font-medium">{{ $contact->fullName() }}</span>
    </div>

    <header class="flex flex-wrap items-start justify-between gap-x-8 gap-y-4 border-t border-line px-5 pt-7 pb-6 md:px-8">
        <div class="flex min-w-0 gap-5">
            <span class="av av-{{ crc32($contact->fullName()) % 6 }} hidden size-[64px] shrink-0 place-items-center rounded-full text-[20px] font-semibold sm:grid">{{ $contact->initials() }}</span>
            <div class="min-w-0">
                <h1 class="text-[22px] font-semibold leading-[34px] tracking-[-0.015em] md:leading-[38px]">{{ $contact->fullName() }}</h1>
                <p class="mt-1 text-[14px] text-ink-3">{{ trim(($contact->job_title ?? '').($contact->company ? ' at '.$contact->company->name : '')) ?: __('No role or company on file') }}</p>
            </div>
        </div>
        @if ($canAct)
        <div class="flex flex-wrap items-center gap-1">
            <a href="{{ route('deals.create', ['contact' => $contact->uuid]) }}" class="{{ $btn }}">{{ __('New deal') }}</a>
            <a href="{{ route('contacts.edit', $contact) }}" class="{{ $btn }}">{{ __('Edit') }}</a>
            @if (app(\App\Support\RecordVisibility::class)->canDelete($contact))<x-ui.confirm-delete :action="route('contacts.destroy', $contact)" :message="__(':name will move to the trash with the notes written only on them. Their deals are kept. You can bring it back for 30 days.', ['name' => $contact->fullName()])"/>@endif
        </div>
        @endif
    </header>

    <div class="rec-wrap">
    <div class="rec-grid">
        <div class="rec-mid">@include('crm.partials.activities', ['subject' => $contact, 'action' => route('contacts.activities.store', $contact)])</div>

        <aside class="rec-col rec-right">
            <section>
            <h2 class="mt-8 text-[13px] font-semibold text-ink">{{ __('Deals · :count', ['count' => $contact->deals->count()]) }}</h2>
            @forelse ($contact->deals as $d)
                <a href="{{ route('deals.show', $d) }}" class="mt-3 flex items-center justify-between gap-3 rounded-xl border border-line px-3.5 py-3 transition hover:bg-surface-2">
                    <span class="min-w-0"><span class="block truncate text-[14px] font-medium">{{ $d->name }}</span><span class="block text-[12.5px] text-ink-3">{{ $d->stage->name }}</span></span>
                    <span class="shrink-0 text-[13.5px] text-ink-2">{{ \App\Support\Money::format($d->amount_cents, $d->currency) }}</span>
                </a>
            @empty
                <p class="mt-3 text-[13.5px] text-ink-3">{{ __('No deals yet.') }}</p>
            @endforelse
            </section>
        </aside>

        <aside class="rec-col rec-left" aria-label="{{ __('About this contact') }}">
            @include('crm.partials.tags', ['record' => $contact, 'routeBase' => 'contacts'])
            @include('crm.partials.details', ['record' => $contact, 'routeBase' => 'contacts', 'action' => route('contacts.details', $contact)])
            <section>
            <h2 class="text-[13px] font-semibold text-ink">{{ __('About') }}</h2>
            <dl class="mt-4 grid gap-4 text-[13.5px]">
                @foreach ([['Email', $contact->email], ['Phone', $contact->phone], ['Country', $contact->country ? (\App\Support\Countries::all()[$contact->country] ?? $contact->country) : null], ['Owner', $contact->owner?->name], ['Source', $contact->source ?? 'manual']] as [$label, $value])
                    <div><dt class="text-[12px] text-ink-3">{{ __($label) }}</dt><dd class="truncate {{ $value ? '' : 'text-ink-3' }}">{{ $value ?: __('Not on file') }}</dd></div>
                @endforeach
                <div><dt class="text-[12px] text-ink-3">{{ __('Company') }}</dt><dd>@if ($contact->company)<a href="{{ route('companies.show', $contact->company) }}" class="text-accent hover:underline">{{ $contact->company->name }}</a>@else<span class="text-ink-3">{{ __('Not on file') }}</span>@endif</dd></div>
                @if (isset($contact->properties['lead_tier']))<div><dt class="text-[12px] text-ink-3">{{ __('Lead score') }}</dt><dd>{{ $contact->properties['lead_score'] ?? '' }} ({{ $contact->properties['lead_tier'] }})</dd></div>@endif
            </dl>
            </section>
        </aside>
    </div>
    </div>
</div>
@endsection
