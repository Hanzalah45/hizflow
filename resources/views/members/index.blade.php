@extends('layouts.shell')
@section('title', __('People and roles'))

@php
    $me = auth()->user();
    $field = 'h-9 rounded-lg border border-line bg-surface px-2.5 text-[13.5px] outline-none transition focus:border-accent';
    $roles = ['owner' => __('Everything, including other account owners. A workspace always keeps one.'), 'admin' => __('Settings, lead owners, rules, sources and team.'), 'manager' => __('Everything a member can do, and also exports records and reviews calls.'), 'member' => __('Handles leads: records contact, adds notes, retries a failed save.'), 'viewer' => __('Can see everything but cannot change anything.')];
@endphp

@section('content')
<div class="flex min-h-0 flex-1 flex-col overflow-y-auto">
    <header class="px-5 pt-6 pb-4 md:px-8">
        <h1 class="text-[22px] font-semibold leading-[34px] tracking-[-0.015em]">{{ __('People and roles') }}</h1>
        <p class="mt-1 text-[14px] text-ink-2">{{ __('Who can sign in to :name, and what they may do. Choosing who leads are given to is a different list:', ['name' => $workspace->name]) }} <a href="{{ route('owners.index') }}" class="underline">{{ __('Lead owners') }}</a>.</p>
    </header>

    <div class="flex min-h-0 flex-1 flex-col border-t border-line lg:flex-row">
        <div class="min-w-0 flex-1">
            <h2 class="px-5 pt-5 pb-2 text-[13px] font-semibold text-ink md:px-8">{{ __('Members · :count active', ['count' => $members->count()]) }}</h2>
            <ul role="list">
                @foreach ($members as $m)
                    <li class="flex flex-wrap items-center gap-x-4 gap-y-2 border-t border-line px-5 py-3.5 md:px-8">
                        <span class="av av-{{ crc32($m->user->name) % 6 }} grid size-10 shrink-0 place-items-center rounded-full text-[13px] font-semibold">{{ $m->user->initials() }}</span>
                        <span class="min-w-0 flex-1 basis-48">
                            <span class="flex items-center gap-2"><span class="truncate text-[14px] font-semibold">{{ $m->user->name }}</span>@if ($m->user_id === $me->id)<span class="rounded-md bg-surface-3 px-1.5 py-0.5 text-[12px] font-medium text-ink-2">{{ __('You') }}</span>@endif</span>
                            <span class="block truncate text-[13px] text-ink-3">{{ $m->user->email }}</span>
                        </span>
                        @if ($m->rank() <= $myRank)
                            <form method="post" action="{{ route('members.role', $m->id) }}" class="flex items-center gap-2">@csrf @method('PUT')
                                <label class="sr-only" for="role-{{ $m->id }}">{{ __('Role of :name', ['name' => $m->user->name]) }}</label>
                                <select id="role-{{ $m->id }}" name="role" class="{{ $field }}">@foreach ($assignable as $role)<option value="{{ $role }}" @selected(! $m->custom_role_id && $m->role === $role)>{{ __(\App\Support\Roles::label($role)) }}</option>@endforeach @if ($customRoles->isNotEmpty())<optgroup label="{{ __('Custom roles') }}">@foreach ($customRoles as $c)<option value="custom:{{ $c->id }}" @selected($m->custom_role_id === $c->id)>{{ $c->name }}</option>@endforeach</optgroup>@endif</select>
                                <button type="submit" class="h-9 rounded-lg border border-line-strong px-3 text-[13px] font-medium text-ink-2 transition hover:bg-surface-3" aria-label="{{ __('Save role of :name', ['name' => $m->user->name]) }}">{{ __('Save') }}</button>
                            </form>
                        @else
                            <span class="rounded-full bg-surface-3 px-2.5 py-1 text-[12.5px] font-medium text-ink-2">{{ $m->customRole?->name ?? __(\App\Support\Roles::label($m->role)) }}</span>
                        @endif
                        @if ($m->user_id !== $me->id && $m->rank() <= $myRank)
                            <x-ui.confirm-delete :action="route('members.remove', $m->id)" :message="__(':name will lose access to this workspace immediately.', ['name' => $m->user->name])" label="{{ __('Remove') }}" confirm="{{ __('Yes, remove') }}"/>
                        @endif
                    </li>
                @endforeach
            </ul>

            <h2 class="border-t border-line px-5 pt-5 pb-1 text-[13px] font-semibold text-ink md:px-8">{{ __('Invitations') }}</h2>
            <p class="px-5 pb-2 text-[12.5px] text-ink-3 md:px-8">{{ __('Links work for :value days and only for the invited address.', ['value' => \App\Models\Invitation::VALID_DAYS]) }}</p>
            @if ($invitations->isEmpty())
                <p class="border-t border-line px-5 py-6 text-[13.5px] text-ink-3 md:px-8">{{ __('No invitations yet.') }}</p>
            @else
                <ul role="list">
                    @foreach ($invitations as $i)
                        @php($tone = ['pending' => 'bg-warn-soft text-warn', 'accepted' => 'bg-ok-soft text-ok'][$i->statusLabel()] ?? 'bg-surface-3 text-ink-2')
                        <li class="flex flex-wrap items-center gap-x-4 gap-y-1 border-t border-line px-5 py-3.5 md:px-8">
                            <span class="min-w-0 flex-1 basis-48"><span class="block truncate text-[14px] font-medium">{{ $i->email }}</span><span class="block truncate text-[12.5px] text-ink-3">{{ __('Invited by :name, :ago', ['name' => $i->inviter?->name ?? __('someone'), 'ago' => $i->created_at->diffForHumans()]) }} · {{ __(\App\Support\Roles::label($i->role)) }}</span></span>
                            <span class="rounded-full px-2.5 py-1 text-[12.5px] font-medium {{ $tone }}">{{ ucfirst($i->statusLabel()) }}</span>
                            @if ($i->isPending())<x-ui.confirm-delete :action="route('invitations.revoke', $i->id)" message="{{ __('This invitation link will stop working.') }}" label="{{ __('Revoke') }}" confirm="{{ __('Yes, revoke') }}"/>@endif
                        </li>
                    @endforeach
                </ul>
            @endif
        </div>

        <aside class="w-full shrink-0 border-t border-line px-5 py-6 lg:w-[360px] lg:border-s lg:border-t-0 lg:px-6" aria-label="{{ __('Invite and roles') }}">
            <h2 class="text-[13px] font-semibold text-ink">{{ __('Invite someone') }}</h2>
            <form method="post" action="{{ route('members.invite') }}" novalidate class="mt-4 grid gap-4">@csrf
                <x-ui.f-input name="email" label="{{ __('Email') }}" type="email" required maxlength="190" placeholder="name@company.com"/>
                <x-ui.f-select name="role" label="{{ __('Role') }}" required>@foreach ($assignable as $role)<option value="{{ $role }}" @selected(old('role', 'member') === $role)>{{ __(\App\Support\Roles::label($role)) }}</option>@endforeach</x-ui.f-select>
                <button type="submit" class="h-10 rounded-xl bg-accent text-[14px] font-medium text-accent-ink transition hover:bg-accent-hover active:scale-[.98]">{{ __('Send invitation') }}</button>
            </form>

            <p class="mt-3 text-[12.5px] text-ink-3">{{ __('Want a role of your own, like "Sales rep"? Make one under') }} <a href="{{ route('roles.index') }}" class="font-medium underline">{{ __('Custom roles') }}</a>{{ __(', then give it to a person here after they join.') }}</p>

            <h2 class="mt-8 text-[13px] font-semibold text-ink">{{ __('What each role can do') }}</h2>
            <dl class="mt-3 grid gap-3 text-[13px]">
                @foreach ($roles as $name => $what)<div><dt class="font-medium">{{ __(\App\Support\Roles::label($name)) }}</dt><dd class="text-ink-3">{{ __($what) }}</dd></div>@endforeach
            </dl>

            <div class="mt-8 border-t border-line pt-4"><x-ui.confirm-delete :action="route('members.leave')" method="POST" :message="__('You will lose access to :name.', ['name' => $workspace->name])" label="{{ __('Leave workspace') }}" confirm="{{ __('Yes, leave') }}"/></div>
        </aside>
    </div>
</div>
@endsection
