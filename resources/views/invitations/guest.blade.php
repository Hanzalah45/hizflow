@extends('auth.shell')
@section('title', __('Invitation'))

@section('form')
    <h1 class="text-[22px] leading-7 font-semibold tracking-[-0.015em]">Join {{ $invitation->workspace->name }}</h1>
    <p class="mt-1 mb-6 text-[14px] text-ink-2">{{ $invitation->inviter?->name ?? __('Someone') }} invited <b class="text-ink">{{ $invitation->email }}</b> as <b class="text-ink">{{ \App\Support\Roles::label($invitation->role) }}</b>{{ __('. Sign in, or create an account with that email address, to accept.') }}</p>
    <div class="grid gap-2">
        <a class="inline-flex h-10 items-center justify-center rounded-xl bg-accent text-[14px] font-medium text-accent-ink transition hover:bg-accent-hover" href="{{ route('login', ['email' => $invitation->email]) }}">{{ __('Sign in') }}</a>
        @if ($canRegister)<a class="inline-flex h-10 items-center justify-center rounded-xl border border-line-strong text-[14px] font-medium text-ink-2 transition hover:bg-surface-3" href="{{ route('register', ['email' => $invitation->email]) }}">{{ __('Create an account') }}</a>@endif
    </div>
@endsection
