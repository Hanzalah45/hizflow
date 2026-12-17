@extends('layouts.shell')
@section('title', $q !== '' ? 'Search: '.$q : __('Search'))

@php
    $h = 'text-[13px] font-semibold text-ink';
    $row = 'flex flex-wrap items-center gap-x-3 gap-y-1 border-t border-line px-5 py-3 transition-colors hover:bg-surface-2 md:px-8';
    $more = fn ($count) => $count > $show ? __('Showing the first :shown of :count.', ['shown' => $show, 'count' => number_format($count)]) : null;
@endphp

@section('content')
<div class="flex min-h-0 flex-1 flex-col overflow-y-auto">
    <header class="shrink-0 px-5 pt-6 pb-4 md:px-8">
        <h1 class="text-[22px] font-semibold leading-[34px] tracking-[-0.015em]">{{ __('Search') }}</h1>
        <p class="mt-1 max-w-2xl text-[14px] text-ink-2">{{ __('Find a person, company, deal or tag by name, email, phone number or company. You only see the records you are allowed to see.') }}</p>
        <form method="get" action="{{ route('search') }}" role="search" class="mt-4 flex max-w-xl flex-wrap items-center gap-2">
            <label for="search-q" class="sr-only">{{ __('Search (at least 2 characters)') }}</label>
            <input id="search-q" type="search" name="q" value="{{ $q }}" maxlength="100" required minlength="2" autofocus autocomplete="off" placeholder="{{ __('Name, email, phone or company') }}"
                   class="h-10 min-w-0 flex-1 basis-56 rounded-xl border bg-surface px-3.5 text-[14px] outline-none transition placeholder:text-ink-3 focus:border-accent {{ $tooShort ? 'border-late' : 'border-line' }}">
            <button type="submit" class="h-10 rounded-xl bg-accent px-5 text-[14px] font-medium text-accent-ink transition hover:bg-accent-hover active:scale-[.98]">{{ __('Search') }}</button>
        </form>
        @if ($tooShort)<p class="mt-2 text-[12.5px] text-late" role="alert">{{ __('Type at least 2 characters.') }}</p>@endif
    </header>

    @if ($results !== null)
        @if (! $any)
            <p class="mx-5 mb-8 max-w-xl rounded-xl bg-surface-2 px-4 py-3 text-[14px] text-ink-2 md:mx-8" role="status">{{ __('Nothing found for') }} <b class="text-ink">{{ $q }}</b>{{ __('. Try fewer letters, or a different spelling, email or phone number.') }}</p>
        @else
            @foreach ([
                'leads' => ['Leads', fn ($l) => route('leads.focus', $l->uuid), route('leads.list', ['q' => $q])],
                'contacts' => ['Contacts', fn ($c) => route('contacts.show', $c), route('contacts.index', ['q' => $q])],
                'companies' => ['Companies', fn ($c) => route('companies.show', $c), route('companies.index', ['q' => $q])],
                'deals' => ['Deals', fn ($d) => route('deals.show', $d), null],
                'tags' => ['Tags', fn ($t) => route('leads.list', ['tag' => $t->name]), null],
            ] as $key => [$title, $link, $all])
                @php([$count, $items] = $results[$key])
                @if ($count > 0)
                    <section class="shrink-0 pb-6" aria-label="{{ __($title) }}">
                        <h2 class="{{ $h }} px-5 pb-2 md:px-8">{{ __($title) }} · {{ number_format($count) }}</h2>
                        <ul role="list">
                            @foreach ($items as $it)
                                <li>
                                    <a href="{{ $link($it) }}" class="{{ $row }}">
                                        @if ($key === 'leads')
                                            <span class="min-w-0 flex-1 basis-56"><span class="block truncate text-[14px] font-semibold">{{ $it->fullName() }}</span><span class="block truncate text-[13px] text-ink-3">{{ collect([$it->company, $it->email])->filter()->implode(' · ') ?: __('No details') }}</span></span>
                                            @foreach ($it->tags->take(3) as $t)<span class="rounded-md bg-surface-3 px-1.5 py-0.5 text-[11.5px] font-medium text-ink-2">{{ $t->name }}</span>@endforeach
                                            <span class="w-32 shrink-0 truncate text-[12.5px] text-ink-3">{{ $it->owner?->name ?? __('Unassigned') }}</span>
                                        @elseif ($key === 'contacts')
                                            <span class="min-w-0 flex-1 basis-56"><span class="block truncate text-[14px] font-semibold">{{ $it->fullName() }}</span><span class="block truncate text-[13px] text-ink-3">{{ collect([$it->company?->name, $it->email])->filter()->implode(' · ') ?: __('No details') }}</span></span>
                                        @elseif ($key === 'companies')
                                            <span class="min-w-0 flex-1 basis-56"><span class="block truncate text-[14px] font-semibold">{{ $it->name }}</span>@if ($it->domain)<span class="block truncate text-[13px] text-ink-3">{{ $it->domain }}</span>@endif</span>
                                        @elseif ($key === 'deals')
                                            <span class="min-w-0 flex-1 basis-56"><span class="block truncate text-[14px] font-semibold">{{ $it->name }}</span><span class="block truncate text-[13px] text-ink-3">{{ ucfirst((string) $it->status) }}</span></span>
                                        @else
                                            <span class="min-w-0 flex-1 basis-56"><span class="block truncate text-[14px] font-semibold">{{ $it->name }}</span><span class="block truncate text-[13px] text-ink-3">{{ trans_choice(':count lead · show it|:count leads · show them', $it->leads_count, ['count' => number_format($it->leads_count)]) }}</span></span>
                                        @endif
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                        @if ($more($count))
                            <p class="border-t border-line px-5 pt-3 text-[12.5px] text-ink-3 md:px-8">{{ $more($count) }}.@if ($all) <a href="{{ $all }}" class="font-medium text-accent hover:underline">{{ __('See all :title', ['title' => mb_strtolower(__($title))]) }}</a>@endif</p>
                        @endif
                    </section>
                @endif
            @endforeach
        @endif
    @endif
</div>
@endsection
