@extends('layouts.shell')
@section('title', $deal->exists ? __('Edit deal') : __('New deal'))

@php $amount = $deal->amount_cents !== null ? number_format($deal->amount_cents / 100, $deal->amount_cents % 100 === 0 ? 0 : 2, '.', '') : ''; @endphp

@section('content')
<x-ui.form-page :title="$deal->exists ? __('Edit :name', ['name' => $deal->name]) : __('New deal')" sub="{{ __('Amounts are stored per currency and never converted.') }}"
    :action="$deal->exists ? route('deals.update', $deal) : route('deals.store')" :method="$deal->exists ? 'put' : 'post'"
    :back="$deal->exists ? route('deals.show', $deal) : route('deals.focus')" submit="{{ __('Save deal') }}">
    <x-ui.f-input name="name" label="{{ __('Deal name') }}" :value="$deal->name" wide required minlength="2" maxlength="160"/>
    <x-ui.f-input name="amount" label="{{ __('Amount') }}" :value="$amount" inputmode="decimal" autocomplete="off" placeholder="12500" maxlength="18" hint="{{ __('Like 12500 or 12,500.50. Leave it empty if you do not know the amount yet.') }}"/>
    <x-ui.f-select name="currency" label="{{ __('Currency') }}" required>@foreach (\App\Models\Deal::CURRENCIES as $cur)<option value="{{ $cur }}" @selected(old('currency', $deal->currency ?: 'USD') === $cur)>{{ $cur }}</option>@endforeach</x-ui.f-select>
    <x-ui.f-select name="amount_status" label="{{ __('This amount is') }}" hint="{{ __('Only used when an amount is entered. Choose Confirmed only for a figure that is agreed.') }}">
        <option value="estimated" @selected(old('amount_status', $deal->amount_status ?? 'estimated') === 'estimated')>{{ __('Estimated') }}</option>
        <option value="confirmed" @selected(old('amount_status', $deal->amount_status) === 'confirmed')>{{ __('Confirmed') }}</option>
    </x-ui.f-select>
    <x-ui.f-input name="expected_close_on" label="{{ __('Expected close') }}" type="date" min="2000-01-02" max="2099-12-31" autocomplete="off" :value="$deal->expected_close_on?->format('Y-m-d')"/>
    <x-ui.f-select name="stage_id" label="{{ __('Stage') }}" :hint="$deal->exists ? __('Moving a deal to Won or Lost closes it. A deal stays in its own pipeline.') : ($pipelines->count() > 1 ? __('Choosing a stage also chooses the pipeline. A new deal starts in the first open stage of the pipeline you came from unless you choose another.') : __('A new deal starts in the first open stage unless you choose another.'))">
        @foreach ($pipelines as $p)
            @if ($pipelines->count() > 1)<optgroup label="{{ $p->name }}">@endif
            @foreach ($p->stages as $s)<option value="{{ $s->id }}" data-kind="{{ $s->kind }}" @selected((string) old('stage_id', $deal->stage_id ?? $pipeline->stages->firstWhere('kind', 'open')?->id) === (string) $s->id)>{{ $s->name }}</option>@endforeach
            @if ($pipelines->count() > 1)</optgroup>@endif
        @endforeach
    </x-ui.f-select>
    <x-ui.f-select name="owner_id" label="{{ __('Owner') }}"><option value="">{{ __('Unassigned') }}</option>@foreach ($owners as $o)<option value="{{ $o->id }}" @selected((string) old('owner_id', $ownerShown ?? $deal->owner_id) === (string) $o->id)>{{ $o->name }}</option>@endforeach</x-ui.f-select>
    <x-ui.lookup name="contact_id" label="{{ __('Contact') }}" kind="contacts" :value="$deal->contact_id" :text="$deal->contact?->fullName()" placeholder="{{ __('Search name, email or phone') }}"/>
    <x-ui.lookup name="company_id" label="{{ __('Company') }}" kind="companies" :value="$deal->company_id" :text="$deal->company?->name" placeholder="{{ __('Search name or web domain') }}"/>
    @if ($deal->exists)<div data-lost-box class="sm:col-span-2" @if (! in_array((string) old('stage_id', $deal->stage_id), $pipeline->stages->where('kind', 'lost')->pluck('id')->map(fn ($i) => (string) $i)->all(), true)) hidden @endif><x-ui.f-input name="lost_reason" label="{{ __('Reason for losing') }}" :value="$deal->lost_reason" wide maxlength="190" hint="{{ __('Only saved when the stage is a Lost stage.') }}"/></div>@endif
</x-ui.form-page>
@endsection
