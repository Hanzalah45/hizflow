@extends('layouts.shell')
@section('title', __('Mentions'))

@section('content')
<div class="flex min-h-0 flex-1 flex-col overflow-y-auto">
    <header class="flex flex-wrap items-end justify-between gap-x-6 gap-y-3 px-5 pt-6 pb-4 md:px-8">
        <div class="min-w-0">
            <h1 class="text-[22px] font-semibold leading-[34px] tracking-[-0.015em]">{{ __('Mentions') }}</h1>
            <p class="mt-1 max-w-2xl text-[14px] text-ink-2">{{ __('Teammates who asked you to look at a lead, by choosing you next to a note or by writing @ and your name in it. You also get an email. Only you see this list.') }}</p>
        </div>
        @if ($unread > 0)
            <form method="post" action="{{ route('mentions.read-all') }}">@csrf
                <button type="submit" class="inline-flex h-10 items-center rounded-xl border border-line-strong px-3.5 text-[13.5px] font-medium text-ink-2 transition hover:bg-surface-3">{{ __('Mark all :unread as read', ['unread' => $unread]) }}</button>
            </form>
        @endif
    </header>

    <ul role="list" class="border-t border-line">
        @forelse ($mentions as $m)
            <li>
                <a href="{{ route('mentions.open', $m->id) }}" class="flex flex-wrap items-start gap-x-4 gap-y-1 border-b border-line px-5 py-3.5 transition hover:bg-surface-2 md:px-8">
                    <span class="mt-1.5 size-2 shrink-0 rounded-full {{ $m->read_at ? 'bg-transparent' : 'bg-accent' }}" @unless ($m->read_at) title="{{ __('Not read yet') }}" @endunless></span>
                    <span class="min-w-0 flex-1 basis-64">
                        <span class="block truncate text-[14px] {{ $m->read_at ? 'font-medium' : 'font-semibold' }}">{{ __(':name mentioned you on :lead', ['name' => $m->by_name, 'lead' => $m->lead?->erased_at ? __('a lead') : ($m->lead?->fullName() ?? __('a lead'))]) }}@unless ($m->read_at)<span class="sr-only"> {{ __('(not read yet)') }}</span>@endunless</span>
                        <span class="block text-[13px] text-ink-2">{{ $m->lead?->erased_at ? __('The details were erased at the person\'s request.') : $m->excerpt }}</span>
                    </span>
                    <span class="shrink-0 text-[12.5px] text-ink-3">{{ __(':ago ago', ['ago' => $m->created_at->diffForHumans(null, true, true)]) }}</span>
                </a>
            </li>
        @empty
            <li class="px-6 py-16 text-center">
                <p class="text-[15px] font-medium">{{ __('Nobody has mentioned you yet.') }}</p>
                <p class="mt-1 text-[13px] text-ink-3">{{ __('When a teammate writes a note and tells you about a lead, it appears here.') }}</p>
            </li>
        @endforelse
    </ul>
    <x-ui.pager :page="$mentions" noun="mentions"/>
</div>
@endsection
