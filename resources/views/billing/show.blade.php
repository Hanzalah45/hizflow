@extends('layouts.shell')
@section('title', __('Plan and usage'))

@php
    $state = $workspace->isReadOnly() ? ['Read-only', 'bg-late-soft text-late'] : ($workspace->isTrialing() ? ['Trial', 'bg-warn-soft text-warn'] : ['Active', 'bg-ok-soft text-ok']);
    $btn = 'inline-flex h-9 items-center rounded-lg border border-line-strong px-3 text-[13px] font-medium text-ink-2 transition hover:bg-surface-3';
    $limitLabels = config('plans.limit_labels');
@endphp

@section('content')
<div class="flex min-h-0 flex-1 flex-col overflow-y-auto">
    <header class="px-5 pt-6 pb-4 md:px-8">
        <h1 class="text-[22px] font-semibold leading-[34px] tracking-[-0.015em]">{{ __('Plan and usage') }}</h1>
        <p class="mt-1 text-[14px] text-ink-2">{{ __('Your plan, what it allows, and how much of it you have used.') }}</p>
    </header>

    <div class="flex shrink-0 flex-col border-t border-line lg:flex-row">
        <section class="min-w-0 flex-1 px-5 py-6 md:px-8" aria-label="{{ __('Current plan') }}">
            <h2 class="text-[13px] font-semibold text-ink">{{ __('Current plan') }}</h2>
            <div class="mt-3 flex items-center gap-3"><span class="text-[24px] font-semibold tracking-tight">{{ $plan['name'] }}</span><span class="rounded-full px-2.5 py-1 text-[12.5px] font-medium {{ $state[1] }}">{{ $state[0] }}</span></div>
            <div class="mt-3 grid max-w-xl gap-2.5 text-[14px] text-ink-2">
                @if ($workspace->isTrialing())
                    <p>@if ($workspace->trialExpired())The trial ended {{ $workspace->trial_ends_at->diffForHumans() }}.@else{{ $workspace->trialDaysLeft() }} {{ $workspace->trialDaysLeft() === 1 ? 'day' : 'days' }} left; it ends {{ $workspace->trial_ends_at->format('j M Y') }}.@endif No card is on file and nothing will be charged.</p>
                @elseif ($workspace->subscription)
                    @if ($workspace->subscription->billing_interval)<p>Billed {{ $workspace->subscription->billing_interval === 'year' ? 'yearly' : 'monthly' }}.</p>@endif
                    <p>Paid period {{ $workspace->subscription->status === 'active' ? 'ends' : 'ended' }} {{ $workspace->subscription->current_period_ends_at?->format('j M Y') ?? 'with no end date' }}.</p>
                @endif
                @if ($workspace->subscription?->status === 'past_due')<p class="rounded-xl bg-late-soft px-4 py-3 text-late" role="alert"><b>{{ __('The last payment did not go through.') }}</b> Your plan stays on until the paid period ends. Use "Manage billing" to update the card.</p>@endif
                @if ($workspace->subscription?->canceled_at && $workspace->subscription->status !== 'expired')<p>Renewal is switched off. The plan ends {{ $workspace->subscription->current_period_ends_at?->format('j M Y') ?? 'at the end of the period' }}.</p>@endif
                @if ($canManage)
                    <form method="post" action="{{ route('billing.portal') }}" class="flex flex-wrap items-center gap-3">@csrf<button type="submit" class="{{ $btn }}">{{ __('Manage billing') }}</button><span class="text-[12.5px] text-ink-3">Card, invoices and cancelling are on {{ ucfirst($providerName) }}'s own page.</span></form>
                @endif
                <p class="text-[12.5px] text-ink-3">@if ($canCheckout)You can change plan below. Card details are typed on {{ ucfirst($providerName) }}'s page and never reach HizFlow.@else To move to a paid plan, choose it below and send the request. Our team switches the plan on and confirms by email, usually within one working day. You are not charged until you have confirmed the plan and price.@endif</p>
            </div>
        </section>

        <section class="w-full shrink-0 border-t border-line px-5 py-6 lg:w-[420px] lg:border-s lg:border-t-0 md:px-8 lg:px-6" aria-label="{{ __('Usage') }}">
            <h2 class="text-[13px] font-semibold text-ink">{{ __('Usage') }}</h2>
            <p class="mt-1 text-[12.5px] text-ink-3">{{ __('Limits are enforced by the system, not just shown here.') }}</p>
            <div class="mt-4 grid gap-4">
                @foreach ($usage as $row)
                    @php($pct = (int) ($row['percent'] ?? 0))
                    <div>
                        <div class="flex justify-between text-[13px]"><span>{{ $row['label'] }}</span><span class="clock text-ink-2">{{ number_format($row['usage']) }} / {{ $row['limit'] === null ? 'no limit' : number_format($row['limit']) }}</span></div>
                        {{-- A bar only makes sense against a limit; with no limit the figure above says everything. --}}
                        @if ($row['limit'] !== null)
                            <div class="mt-1.5 h-1.5 overflow-hidden rounded-full bg-surface-3" role="progressbar" aria-label="{{ $row['label'] }}" aria-valuenow="{{ $pct }}" aria-valuemin="0" aria-valuemax="100"><div class="h-full rounded-full {{ $pct >= 100 ? 'bg-late' : ($pct >= 80 ? 'bg-warn' : 'bg-accent') }}" style="width: {{ min(100, $pct) }}%"></div></div>
                        @endif
                    </div>
                @endforeach
            </div>
        </section>
    </div>

    <section class="shrink-0 border-t border-line px-5 py-6 md:px-8" aria-label="{{ __('Plans') }}">
        <h2 class="text-[13px] font-semibold text-ink">{{ __('Plans') }}</h2>
        <p class="mt-1 text-[12.5px] text-ink-3">{{ $canCheckout ? 'A plan with the Choose button can be bought online.' : 'Prices are per workspace and exclude VAT. Choose a plan to send an upgrade request.' }}</p>
        <nav class="mt-4 inline-flex rounded-xl border border-line p-1 text-[13px] font-medium" aria-label="{{ __('Billing period') }}">
            @foreach (['month' => 'Monthly', 'year' => 'Yearly'] as $k => $label)
                <a href="{{ route('billing.show', $k === 'year' ? ['billing' => 'year'] : []) }}" @if ($interval === $k) aria-current="true" @endif class="inline-flex h-9 items-center rounded-lg px-4 transition {{ $interval === $k ? 'bg-accent-soft text-ink' : 'text-ink-3 hover:text-ink' }}">{{ $label }}@if ($k === 'year')<span class="ms-2 text-[12px] font-normal text-ok">{{ __('2 months free') }}</span>@endif</a>
            @endforeach
        </nav>
        {{-- One card per plan, so the Choose button is always in view, on a phone and a tablet too. --}}
        <div class="mt-4 grid gap-4 sm:grid-cols-2 xl:grid-cols-3">
            @foreach ($plans as $key => $p)
                @php($current = $workspace->plan === $key)
                <article class="flex flex-col rounded-2xl border {{ $current ? 'border-accent bg-accent-soft/30' : 'border-line bg-surface' }} p-5" aria-label="{{ $p['name'] }}">
                    <div class="flex flex-wrap items-center gap-2">
                        <h3 class="text-[16px] font-semibold text-ink">{{ $p['name'] }}</h3>
                        @if ($p['draft'])<span class="rounded-md bg-surface-3 px-1.5 py-0.5 text-[12px] text-ink-2">{{ __('draft') }}</span>@endif
                        @if ($current)<span class="rounded-md bg-ok-soft px-1.5 py-0.5 text-[12px] font-medium text-ok">{{ __('Your plan') }}</span>@endif
                    </div>
                    <p class="clock mt-2 text-[22px] font-semibold tracking-tight text-ink">@if (isset($p['price'])){{ config('plans.currency.symbol', '£') }}{{ number_format($p['price'][$interval]) }} <span class="text-[13px] font-normal text-ink-3">/ {{ $interval === 'year' ? __('year') : __('month') }}</span>@else{{ __('Free') }}@endif</p>
                    <dl class="mt-4 grid gap-1.5 text-[13px]">
                        @foreach ($limitLabels as $limitKey => $label)
                            <div class="flex justify-between gap-3"><dt class="text-ink-2">{{ \Illuminate\Support\Str::before($label, ' (') }}</dt><dd class="clock text-ink">{{ ($p['limits'][$limitKey] ?? null) === null ? __('No limit') : number_format($p['limits'][$limitKey]) }}</dd></div>
                        @endforeach
                    </dl>
                    @if (count($featureLabels))
                        <ul class="mt-4 grid gap-1.5 border-t border-line pt-4 text-[13px]">
                            @foreach ($featureLabels as $featureKey => $label)
                                @php($has = $p['features'][$featureKey] ?? false)
                                <li class="flex items-center gap-2 {{ $has ? 'text-ink' : 'text-ink-3' }}"><span aria-hidden="true" class="grid size-4 shrink-0 place-items-center rounded-full {{ $has ? 'bg-ok-soft text-ok' : 'bg-surface-3' }}">@if ($has)<svg viewBox="0 0 24 24" class="size-3" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12.5l4.5 4.5L19 7.5"/></svg>@endif</span>{{ $label }}<span class="sr-only">{{ $has ? __('Included') : __('Not included') }}</span></li>
                            @endforeach
                        </ul>
                    @endif
                    <div class="mt-auto pt-5">
                        @if ($key !== 'trial' && ! $current && ($canBuy[$key] ?? false))
                            <form method="post" action="{{ route('billing.checkout', $key) }}">@csrf<input type="hidden" name="billing" value="{{ $interval }}"><button type="submit" class="h-10 w-full rounded-xl bg-accent text-[14px] font-medium text-accent-ink transition hover:bg-accent-hover">{{ __('Choose') }}</button></form>
                        @elseif ($key !== 'trial' && ! $current)
                            <a class="inline-flex h-10 w-full items-center justify-center rounded-xl bg-accent text-[14px] font-medium text-accent-ink transition hover:bg-accent-hover" href="{{ route('site.contact', ['interest' => 'paid_plans', 'plan' => $key]) }}">{{ __('Choose') }}</a>
                        @endif
                    </div>
                </article>
            @endforeach
        </div>
    </section>
</div>
@endsection
