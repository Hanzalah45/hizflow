@extends('layouts.shell')
@section('title', __('Custom roles'))

@php
    $h = 'text-[13px] font-semibold text-ink';
    $btn = 'inline-flex h-9 items-center rounded-lg border border-line-strong px-3 text-[13px] font-medium text-ink-2 transition hover:bg-surface-3';
    $blank = new \App\Models\CustomRole(['base_role' => 'member', 'scope' => 'own']);
@endphp

@section('content')
<div class="flex min-h-0 flex-1 flex-col overflow-y-auto">
    <header class="shrink-0 px-5 pt-6 pb-4 md:px-8">
        <h1 class="text-[22px] font-semibold leading-[34px] tracking-[-0.015em]">{{ __('Custom roles') }}</h1>
        <p class="mt-1 max-w-2xl text-[14px] text-ink-2">{{ __('Make your own roles, like "Sales rep" or "Reports only". Each one starts from a built-in role, then you choose which leads it can read and what else it may do. Give a role to someone on the') }} <a href="{{ route('members.index') }}" class="font-medium underline">{{ __('People') }}</a> {{ __('page.') }}</p>
    </header>

    <div class="flex shrink-0 flex-col border-t border-line lg:flex-row">
        <section class="min-w-0 flex-1" aria-label="{{ __('Your roles') }}">
            <h2 class="{{ $h }} px-5 pt-5 pb-2 md:px-8">{{ __('Your roles · :count of :value', ['count' => $roles->count(), 'value' => \App\Models\CustomRole::MAX_PER_WORKSPACE]) }}</h2>
            <ul role="list">
                @forelse ($roles as $r)
                    <li class="flex flex-wrap items-start gap-x-4 gap-y-2 border-t border-line px-5 py-4 md:px-8">
                        <div class="min-w-0 flex-1 basis-64">
                            <p class="truncate text-[15px] font-semibold">{{ $r->name }}</p>
                            <p class="mt-0.5 text-[13px] text-ink-2">{{ __('Starts from :base_role. Reads :scope.', ['base_role' => mb_strtolower(__(ucfirst($r->base_role))), 'scope' => mb_strtolower(__(\App\Models\CustomRole::SCOPES[$r->scope]))]) }}</p>
                            @php($on = collect(\App\Models\CustomRole::SWITCHES)->filter(fn ($v, $k) => $r->{$k})->map(fn ($v) => mb_strtolower(__($v[0])))->values())
                            <p class="mt-0.5 text-[13px] text-ink-3">{{ $on->isEmpty() ? __('No extra permissions.') : __('Also may: :list.', ['list' => $on->implode('; ')]) }}</p>
                            <p class="mt-1 text-[12.5px] text-ink-3">{{ trans_choice(':count person has this role.|:count people have this role.', $r->people) }}</p>
                        </div>
                        <div class="ms-auto flex items-center gap-2">
                            @if ($planAllows)<a href="{{ route('roles.edit', $r) }}" class="{{ $btn }}" aria-label="{{ __('Edit the role :name', ['name' => $r->name]) }}">{{ __('Edit') }}</a>@endif
                            <x-ui.confirm-delete :action="route('roles.destroy', $r)" :message="$r->people > 0 ? __('People still have this role. Give them another role first.') : __('This role will be deleted.')" label="{{ __('Delete') }}" confirm="{{ __('Yes, delete role') }}"/>
                        </div>
                    </li>
                @empty
                    <li class="border-t border-line px-6 py-10 text-center text-[13.5px] text-ink-3">{{ __('No custom roles yet. The five built-in roles (owner, admin, manager, member, viewer) always work.') }}</li>
                @endforelse
            </ul>
        </section>

        <aside class="w-full shrink-0 border-t border-line px-5 py-6 lg:w-[400px] lg:border-s lg:border-t-0 lg:px-6" aria-label="{{ __('New role') }}">
            <h2 class="{{ $h }}">{{ __('New role') }}</h2>
            @if (! $planAllows)
                <p class="mt-3 rounded-xl bg-warn-soft px-4 py-3 text-[13.5px] text-warn" role="note">{{ __('Making and changing custom roles is included in the Growth plan. Roles you already have keep working. See') }} <a href="{{ route('billing.show') }}" class="font-medium underline">{{ __('Plan and usage') }}</a>.</p>
            @elseif ($full)
                <p class="mt-3 text-[13.5px] text-ink-2">{{ __('You have reached the limit of :value custom roles. Delete one you no longer use to add another.', ['value' => \App\Models\CustomRole::MAX_PER_WORKSPACE]) }}</p>
            @else
                <form method="post" action="{{ route('roles.store') }}" novalidate class="mt-4 grid gap-4">@csrf
                    @include('roles._fields', ['role' => $blank])
                    <button type="submit" class="h-10 rounded-xl bg-accent text-[14px] font-medium text-accent-ink transition hover:bg-accent-hover active:scale-[.98]">{{ __('Create role') }}</button>
                </form>
            @endif
        </aside>
    </div>
</div>
@endsection
