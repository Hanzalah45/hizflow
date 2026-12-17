<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" dir="{{ $localeDir ?? 'ltr' }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="rw-now" content="{{ now()->getTimestampMs() }}">
    <link rel="manifest" href="{{ asset('manifest.webmanifest') }}">
    <meta name="theme-color" content="#0e6b4a">
    <link rel="apple-touch-icon" href="{{ asset('pwa/apple-touch-icon.png') }}">
    <meta name="mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-title" content="HizFlow">
    <title>@yield('title', __('Today')) · HizFlow</title>
    <script nonce="{{ $cspNonce ?? '' }}">
        try { var t = localStorage.getItem('rw-theme'); if (t === 'dark' || (!t && matchMedia('(prefers-color-scheme: dark)').matches)) document.documentElement.classList.add('dark'); if (localStorage.getItem('rw-nav') === 'closed') document.documentElement.classList.add('nav-closed'); } catch (e) {}
    </script>
    <script nonce="{{ $cspNonce ?? '' }}">window.hzT = @json(\App\Support\JsStrings::forPage(), JSON_UNESCAPED_UNICODE);</script>
    @vite(['resources/css/shell.css', 'resources/js/shell.js'])
</head>
@php
    // Places, in three groups (reviewed with ChatGPT and Gemini, 14 Dec 2026): daily work first, records second, insights third.
    // Each entry: label, address, active pattern, icon path.
    $work = [
        ['Today', route('today'), 'today', 'M12 7v5l3 2M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z'],
        ['Leads', route('leads.list'), 'leads*', 'M16 19v-1a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v1M10 11a3.5 3.5 0 1 0 0-7 3.5 3.5 0 0 0 0 7ZM20 19v-1a4 4 0 0 0-3-3.9M16 4.2a3.5 3.5 0 0 1 0 6.6'],
        ['Pipeline', route('deals.focus'), 'deals*', 'M4 5h4v14H4zM10 5h4v9h-4zM16 5h4v5h-4z'],
        ['Inbox', route('inbox.focus'), 'inbox*', 'M21 12.5V7a2 2 0 0 0-2-2H5a2 2 0 0 0-2 2v10a2 2 0 0 0 2 2h8M3 8l9 6 9-6'],
        ['Follow-ups', route('followups.index'), 'follow-ups*', 'M9 6h11M9 12h11M9 18h11M4 6l1 1 2-2M4 12l1 1 2-2M4 18l1 1 2-2'],
        ['Mentions', route('mentions.index'), 'mentions*', 'M16 8v5a3 3 0 0 0 6 0v-1a10 10 0 1 0-4 8M16 12a4 4 0 1 1-8 0 4 4 0 0 1 8 0Z'],
        ['Calls', route('calls.focus'), 'calls*', 'M5 4h4l2 5-2.5 1.5a11 11 0 0 0 5 5L15 13l5 2v4a2 2 0 0 1-2 2A16 16 0 0 1 3 6a2 2 0 0 1 2-2Z'],
    ];
    $records = [
        ['Contacts', route('contacts.index'), 'contacts*', 'M15 19v-1a4 4 0 0 0-4-4H7a4 4 0 0 0-4 4v1M9 11a3.5 3.5 0 1 0 0-7 3.5 3.5 0 0 0 0 7ZM17 8h4M17 12h4'],
        ['Companies', route('companies.index'), 'companies*', 'M4 21V5a1 1 0 0 1 1-1h9a1 1 0 0 1 1 1v16M15 9h4a1 1 0 0 1 1 1v11M2 21h20M8 8h3M8 12h3M8 16h3'],
        ['Calendar', route('calendar.month'), 'calendar', 'M7 3v3M17 3v3M4 9h16M5 5h14a1 1 0 0 1 1 1v13a1 1 0 0 1-1 1H5a1 1 0 0 1-1-1V6a1 1 0 0 1 1-1Z'],
    ];
    $insights = [
        ['Dashboard', route('dashboard'), 'dashboard*', 'M4 20V10M10 20V4M16 20v-7M22 20H2'],
        ['Reports', route('reports.pipeline'), 'reports*', 'M4 19h16M7 15l4-5 3 3 5-7'],
    ];
    $settingsItem = ['Settings', route('settings.hub'), 'settings*', 'M12 15a3 3 0 1 0 0-6 3 3 0 0 0 0 6ZM19.4 15a1.7 1.7 0 0 0 .3 1.8l.1.1a2 2 0 1 1-2.8 2.8l-.1-.1a1.7 1.7 0 0 0-1.8-.3 1.7 1.7 0 0 0-1 1.5V21a2 2 0 1 1-4 0v-.1a1.7 1.7 0 0 0-1.1-1.5 1.7 1.7 0 0 0-1.8.3l-.1.1a2 2 0 1 1-2.8-2.8l.1-.1a1.7 1.7 0 0 0 .3-1.8 1.7 1.7 0 0 0-1.5-1H3a2 2 0 1 1 0-4h.1a1.7 1.7 0 0 0 1.5-1.1 1.7 1.7 0 0 0-.3-1.8l-.1-.1a2 2 0 1 1 2.8-2.8l.1.1a1.7 1.7 0 0 0 1.8.3H9a1.7 1.7 0 0 0 1-1.5V3a2 2 0 1 1 4 0v.1a1.7 1.7 0 0 0 1 1.5 1.7 1.7 0 0 0 1.8-.3l.1-.1a2 2 0 1 1 2.8 2.8l-.1.1a1.7 1.7 0 0 0-.3 1.8V9a1.7 1.7 0 0 0 1.5 1H21a2 2 0 1 1 0 4h-.1a1.7 1.7 0 0 0-1.5 1Z'];
    // "Calls" is in the menu only for a workspace that has a phone system connected or has calls on record (or while the person is on a
    // calls page). For everyone else it was an empty screen in a place of honour; Settings still lists it, under "Connect your tools".
    $showCalls = \App\Services\Calls\ZoomConnection::isConnected() || request()->is('calls*')
        || \Illuminate\Support\Facades\Cache::remember('nav-calls:'.(app(\App\Support\CurrentWorkspace::class)->id() ?? 0), app()->environment('testing') ? 0 : 60, fn () => \App\Models\CallRecord::exists());
    // "Mentions" shows only while something is waiting (or on its own page), so most people never see an empty place of honour.
    $work = array_values(array_filter($work, fn ($item) => ($item[0] !== 'Calls' || $showCalls) && ($item[0] !== 'Mentions' || ($navMentions ?? 0) > 0 || request()->is('mentions*'))));
    $groups = [['', $work], ['Records', $records], ['Insights', $insights]];
    // The phone bar keeps the working places only: Today, Leads, Pipeline, Inbox, (Mentions), (Calls) and Settings.
    $nav = array_merge(array_values(array_filter($work, fn ($i) => $i[0] !== 'Follow-ups')), [$settingsItem]);
    $user = auth()->user();
    $canAct = $user?->can('act');
    $isOn = fn ($match) => request()->routeIs($match) || request()->is($match);
    $item = 'group flex h-8 items-center gap-2.5 rounded-lg px-2.5 text-[13.5px] font-medium transition-colors';
    $itemOn = 'bg-surface text-ink shadow-[0_0_0_1px_var(--line)]';
    $itemOff = 'text-ink-2 hover:bg-surface-3 hover:text-ink';
@endphp
<body class="min-h-dvh bg-canvas text-ink" x-data="shell">
<a href="#main" class="sr-only focus:not-sr-only focus:fixed focus:start-3 focus:top-3 focus:z-[60] focus:rounded-lg focus:bg-surface focus:px-4 focus:py-2 focus:text-[14px] focus:font-medium focus:text-ink focus:shadow-pop">{{ __('Skip to the main content') }}</a>
<div class="flex min-h-dvh md:h-dvh md:overflow-hidden">
    {{-- Sidebar on the canvas colour (Close style); the working sheet is joined to it on the right. --}}
    <aside data-soft="aside" class="nav-aside hidden md:flex w-[232px] min-h-0 shrink-0 flex-col overflow-y-auto px-3 pt-4 pb-3" aria-label="{{ __('Main') }}">
        <div class="flex shrink-0 items-center justify-between ps-2 pb-4">
            <a href="{{ route('today') }}" class="flex items-center" aria-label="{{ __('HizFlow home') }}">
                <img src="{{ asset('brand/hizflow-logo-clear.svg') }}" alt="{{ __('HizFlow') }}" class="h-[22px] w-auto max-w-none shrink-0 dark:hidden"><img src="{{ asset('brand/hizflow-logo-clear-reversed.svg') }}" alt="" class="hidden h-[22px] w-auto max-w-none shrink-0 dark:block">
            </a>
            <div class="flex items-center gap-1">
            @if ($canAct)
                {{-- Quick add, like Pipedrive: start a new record from any page. A native <details>, no script. --}}
                <details class="app-new relative shrink-0" x-data="closer" @keydown.escape="close">
                    <summary class="grid size-8 cursor-pointer list-none place-items-center rounded-lg bg-accent text-accent-ink transition hover:bg-accent-hover" title="{{ __('Add new') }}"><span class="sr-only">{{ __('Add new') }}</span><svg viewBox="0 0 24 24" class="size-4" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><path d="M12 5v14M5 12h14"/></svg></summary>
                    <div class="absolute end-0 top-[calc(100%+6px)] z-50 grid w-44 gap-px rounded-popover border border-line bg-surface p-1.5 shadow-pop">
                        <p class="px-2.5 pb-1 pt-1 text-[12px] font-medium text-ink-3">{{ __('Add new') }}</p>
                        @foreach ([['Lead', route('leads.create'), 'M16 19v-1a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v1M10 11a3.5 3.5 0 1 0 0-7 3.5 3.5 0 0 0 0 7ZM20 19v-1a4 4 0 0 0-3-3.9M16 4.2a3.5 3.5 0 0 1 0 6.6'], ['Deal', route('deals.create'), 'M4 5h4v14H4zM10 5h4v9h-4zM16 5h4v5h-4z'], ['Contact', route('contacts.create'), 'M15 19v-1a4 4 0 0 0-4-4H7a4 4 0 0 0-4 4v1M9 11a3.5 3.5 0 1 0 0-7 3.5 3.5 0 0 0 0 7ZM17 8h4M17 12h4'], ['Company', route('companies.create'), 'M4 21V5a1 1 0 0 1 1-1h9a1 1 0 0 1 1 1v16M15 9h4a1 1 0 0 1 1 1v11M2 21h20M8 8h3M8 12h3M8 16h3']] as [$l, $h, $ic])
                            <a href="{{ $h }}" class="flex h-9 items-center gap-2.5 rounded-lg px-2.5 text-[13.5px] font-medium text-ink hover:bg-surface-3"><svg viewBox="0 0 24 24" class="size-4 text-ink-3" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="{{ $ic }}"/></svg>{{ __($l) }}</a>
                        @endforeach
                    </div>
                </details>
            @endif
            <button type="button" @click="toggleNav" class="grid size-8 place-items-center rounded-lg text-ink-3 transition hover:bg-surface-3 hover:text-ink" aria-label="{{ __('Hide the menu') }}" title="{{ __('Hide the menu') }}">
                <svg viewBox="0 0 24 24" class="size-4" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3.5" y="4.5" width="17" height="15" rx="2"/><path d="M9.5 4.5v15"/></svg>
            </button>
            </div>
        </div>
        @include('partials.search-box', ['id' => 'search-side', 'class' => 'shrink-0 pb-4', 'kbd' => true])
        <nav class="grid flex-1 content-start gap-5 pb-2" aria-label="{{ __('Places') }}">
            @foreach ($groups as [$heading, $items])
                <div class="grid gap-px">
                    @if ($heading)<p class="px-2.5 pb-1 text-[12px] font-medium text-ink-3">{{ __($heading) }}</p>@endif
                    @foreach ($items as [$label, $href, $match, $icon])
                        @php($on = $isOn($match))
                        <a href="{{ $href }}" @if($on) aria-current="page" @endif class="{{ $item }} {{ $on ? $itemOn : $itemOff }}">
                            <svg viewBox="0 0 24 24" class="size-4 shrink-0 {{ $on ? 'text-accent' : 'text-ink-3 group-hover:text-ink-2' }}" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="{{ $icon }}"/></svg>
                            <span class="truncate">{{ __($label) }}</span>
                            @if ($label === 'Today' && ($navOverdue ?? 0) > 0)
                                <span data-nav-badge title="{{ __('Leads past their reply deadline') }}" class="ms-auto rounded-md bg-late-soft px-1.5 text-[11.5px] font-semibold leading-5 text-late">{{ $navOverdue }}</span>
                            @endif
                            @if ($label === 'Mentions' && ($navMentions ?? 0) > 0)
                                <span data-nav-badge title="{{ __('Teammates who asked you to look at a lead') }}" class="ms-auto rounded-md bg-accent-soft px-1.5 text-[11.5px] font-semibold leading-5 text-accent">{{ $navMentions }}</span>
                            @endif
                        </a>
                    @endforeach
                </div>
            @endforeach
        </nav>
        <div class="grid shrink-0 gap-px border-t border-line pt-2">
            @php($on = $isOn($settingsItem[2]))
            <a href="{{ $settingsItem[1] }}" @if($on) aria-current="page" @endif class="{{ $item }} {{ $on ? $itemOn : $itemOff }}"><svg viewBox="0 0 24 24" class="size-4 shrink-0 {{ $on ? 'text-accent' : 'text-ink-3' }}" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="{{ $settingsItem[3] }}"/></svg>{{ __('Settings') }}</a>
            @if (auth()->user()?->is_platform_admin)<a href="{{ route('superadmin.overview') }}" class="{{ $item }} {{ $itemOff }}"><svg viewBox="0 0 24 24" class="size-4 text-ink-3" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round" aria-hidden="true"><path d="M12 3 4 6v6c0 5 3.5 8 8 9 4.5-1 8-4 8-9V6Z"/></svg>{{ __('Super admin') }}</a>@endif
            <a href="{{ route('site.home', ['site' => 1]) }}" class="{{ $item }} {{ $itemOff }}"><svg viewBox="0 0 24 24" class="size-4 text-ink-3" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="M3 12h18M12 3a14 14 0 0 1 0 18M12 3a14 14 0 0 0 0 18"/></svg>{{ __('Website') }}</a>
            <button type="button" @click="toggleDark" data-label-dark="{{ __('Dark mode') }}" data-label-light="{{ __('Light mode') }}" class="{{ $item }} {{ $itemOff }}" aria-label="{{ __('Switch between light and dark mode') }}">
                <svg viewBox="0 0 24 24" class="size-4 text-ink-3" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 14.5A8 8 0 0 1 9.5 4a8 8 0 1 0 10.5 10.5Z"/></svg>
                <span x-text="themeLabel">{{ __('Dark mode') }}</span>
            </button>
            <x-language-switcher class="app-lang"/>
            <div class="mt-1 flex items-center gap-2.5 rounded-lg px-2 py-1.5">
                <span class="av grid size-7 shrink-0 place-items-center rounded-full text-[11.5px] font-semibold">{{ strtoupper(mb_substr($user->name, 0, 1)) }}</span>
                <span class="min-w-0 flex-1 leading-tight">
                    <span class="block truncate text-[13px] font-medium">{{ $user->name }}</span>
                    <span class="block truncate text-[11.5px] text-ink-3" title="{{ $user->email }}">{{ $user->email }}</span>
                </span>
            </div>
            {{-- Written out, like "Dark mode" above it: an icon alone is easy to miss for someone who has never used the product. --}}
            <form method="post" action="{{ route('logout') }}">@csrf
                <button type="submit" class="{{ $item }} {{ $itemOff }} w-full">
                    <svg viewBox="0 0 24 24" class="size-4 text-ink-3 rtl:-scale-x-100" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M9 4H6a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h3M16 8l4 4-4 4M20 12H9"/></svg>
                    {{ __('Sign out') }}
                </button>
            </form>
        </div>
    </aside>

{{-- With the menu hidden, dark mode and sign out stay one click away at the bottom of this thin strip. --}}
    <div class="nav-rail hidden w-11 shrink-0 flex-col items-center justify-between pt-4 pb-4 md:py-4">
        <button type="button" @click="toggleNav" class="grid size-8 place-items-center rounded-lg text-ink-3 transition hover:bg-surface-3 hover:text-ink" aria-label="{{ __('Show the menu') }}" title="{{ __('Show the menu') }}">
            <svg viewBox="0 0 24 24" class="size-4" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path class="rtl:hidden" d="M9 6l6 6-6 6"/><path class="hidden rtl:inline" d="M15 6l-6 6 6 6"/></svg>
        </button>
        <div class="grid gap-1">
            <button type="button" @click="toggleDark" class="grid size-8 place-items-center rounded-lg text-ink-3 transition hover:bg-surface-3 hover:text-ink" aria-label="{{ __('Switch between light and dark mode') }}" title="{{ __('Dark or light mode') }}">
                <svg viewBox="0 0 24 24" class="size-4" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M20 14.5A8 8 0 0 1 9.5 4a8 8 0 1 0 10.5 10.5Z"/></svg>
            </button>
            <form method="post" action="{{ route('logout') }}">@csrf
                <button type="submit" class="grid size-8 place-items-center rounded-lg text-ink-3 transition hover:bg-surface-3 hover:text-ink" aria-label="{{ __('Sign out') }}" title="{{ __('Sign out') }}">
                    <svg viewBox="0 0 24 24" class="size-4 rtl:-scale-x-100" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M9 4H6a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h3M16 8l4 4-4 4M20 12H9"/></svg>
                </button>
            </form>
        </div>
    </div>

    <div class="flex min-w-0 flex-1 flex-col md:min-h-0">
        {{-- What just happened: saved, failed, or moved. Read out politely; closes itself after a while, or with the button. --}}
        {{-- A form that failed validation is never silent: even when its page shows no message next to the field, this says nothing was saved and why. --}}
        <?php
            $flashText = ['status' => session('status'), 'notice' => session('notice'), 'error' => session('error') ?: ($errors->any() ? ($errors->hasAny(['from', 'to']) ? '' : __('Not saved.').' ').$errors->first() : ($errors->getBag('move')->any() ? __('Not saved.').' '.$errors->getBag('move')->first() : null))];
            $flash = collect(['status' => ['bg-ok-soft text-ok', 'status'], 'notice' => ['bg-accent-soft text-accent', 'status'], 'error' => ['bg-late-soft text-late', 'alert']])->filter(fn ($v, $k) => $flashText[$k]);
        ?>
        <main id="main" tabindex="-1" class="sheet-glow focus:outline-none flex min-h-dvh flex-1 flex-col md:min-h-0 md:overflow-hidden md:border-s md:border-line">
            @if (config('hizflow.public_demo'))<p class="shrink-0 border-b border-line bg-accent-soft px-5 py-2 text-[13px] text-ink-2 md:px-8" role="note"><strong class="text-ink">{{ __('Public demo.') }}</strong> {{ __('Synthetic data only. The CRM is a bundled mock, notifications are only recorded, and the data resets daily. You are signed in as an agent, so owner, rule and secret settings are read-only.') }}</p>@endif
            @include('partials.trial-banner', ['tw' => true])
            @include('partials.search-box', ['id' => 'search-top', 'class' => 'shrink-0 px-5 pt-3 md:hidden'])
            {{-- What just happened sits at the top of the page, in the flow, so it can never cover a title or a button. A message that only repeats
                 what the form already says under its fields is dropped by the page itself. --}}
            {{-- Errors sit at the top of the page, in the flow, so they never cover a title or a button. A message that only repeats what
                 the form already says under its fields is dropped by the page itself. Success ("Saved", "Invitation sent") opens as a small
                 dialog in the middle that closes itself after a few seconds, or with OK, Escape or a click outside. --}}
            @php($flashError = $flash->only('error'))
            @php($flashDone = $flash->except('error'))
            @if ($flashError->isNotEmpty())
                <div class="shrink-0 grid gap-2 px-5 pt-3 md:px-8" x-data="flash" x-show="shown" data-ms="0">
                    @foreach ($flashError as $key => [$tone, $role])
                        <div role="{{ $role }}" @if (! session('error') && $errors->any()) data-validation="1" @endif class="flex items-start gap-3 rounded-xl px-4 py-3 text-[13.5px] font-medium {{ $tone }}">
                            <span class="min-w-0 flex-1 break-words">{{ $flashText[$key] }}</span>
                            <button type="button" @click="hide" class="-me-1 grid size-6 shrink-0 place-items-center rounded-md opacity-70 hover:opacity-100" aria-label="{{ __('Close this message') }}"><svg viewBox="0 0 24 24" class="size-4" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><path d="M6 6l12 12M18 6L6 18"/></svg></button>
                        </div>
                    @endforeach
                </div>
            @endif
            @if ($flashDone->isNotEmpty())
                <div x-data="flash" x-show="shown" x-transition.opacity data-ms="{{ session('invite_link') ? 0 : (session('undo_item') ? 20000 : 4000) }}" @keydown.escape.window="hide" @click.self="hide" class="fixed inset-0 z-50 grid place-items-center bg-ink/25 p-4 backdrop-blur-[2px]">
                    <div role="dialog" aria-modal="true" aria-labelledby="flash-title" class="w-full max-w-sm rounded-2xl border border-line bg-surface p-6 text-center shadow-[0_24px_60px_-12px_rgb(0_0_0/.35)]" x-transition.scale.95>
                        <span class="mx-auto grid size-11 place-items-center rounded-full bg-ok-soft text-ok" aria-hidden="true"><svg viewBox="0 0 24 24" class="size-5" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12.5l4.5 4.5L19 7.5"/></svg></span>
                        <h2 id="flash-title" class="mt-3 text-[16px] font-semibold text-ink">{{ __('Done') }}</h2>
                        @foreach ($flashDone as $key => [$tone, $role])
                            <p role="status" class="mt-1 break-words text-[14px] text-ink-2">{{ $flashText[$key] }}</p>
                        @endforeach
                        <div class="mt-5 flex flex-col gap-2">
                            @if (session('undo_item'))
                                {{-- A delete moves the record to the trash for 30 days: this puts it straight back. --}}
                                <form method="post" action="{{ route('trash.restore', session('undo_item')) }}">@csrf<button type="submit" class="h-10 w-full rounded-xl border border-line-strong text-[14px] font-medium text-ink hover:bg-surface-2">{{ __('Undo') }}</button></form>
                            @endif
                            <button type="button" x-ref="ok" @click="hide" class="h-10 w-full rounded-xl bg-accent text-[14px] font-medium text-accent-ink hover:bg-accent-hover">{{ __('OK') }}</button>
                        </div>
                    </div>
                </div>
            @endif
            {{-- Small actions (data-quiet forms) refresh only this part, so scroll, open panels and the menu stay put. --}}
            <div id="page-body" class="contents">@yield('content')</div>
        </main>
        {{-- Phone: the working places as a bottom bar with big tap targets; records and reports are linked from Today and Settings. --}}
        @php($bar = $nav)
        <nav data-soft="tabbar" class="sticky bottom-0 z-20 grid {{ [5 => 'grid-cols-5', 6 => 'grid-cols-6', 7 => 'grid-cols-7'][count($bar)] ?? 'grid-cols-5' }} border-t border-line bg-surface/95 backdrop-blur md:hidden pb-[env(safe-area-inset-bottom)]" aria-label="Main">
            @foreach ($bar as [$label, $href, $match, $icon])
                @php($on = request()->routeIs($match) || request()->is($match))
                <a href="{{ $href }}" class="flex h-14 min-w-0 flex-col items-center justify-center gap-0.5 px-0.5 text-[11px] font-medium {{ $on ? 'text-accent' : 'text-ink-3' }}">
                    <span class="relative">
                        <svg viewBox="0 0 24 24" class="size-5" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="{{ $icon }}"/></svg>
                        @if ($label === 'Today' && ($navOverdue ?? 0) > 0)<span data-nav-badge title="{{ __('Leads past their reply deadline') }}" class="absolute -end-2.5 -top-1.5 rounded-full bg-late px-1 text-[11px] font-semibold leading-4 text-late-ink">{{ $navOverdue }}</span>@endif
                        @if ($label === 'Mentions' && ($navMentions ?? 0) > 0)<span data-nav-badge title="{{ __('Teammates who asked you to look at a lead') }}" class="absolute -end-2.5 -top-1.5 rounded-full bg-accent px-1 text-[11px] font-semibold leading-4 text-accent-ink">{{ $navMentions }}</span>@endif
                    </span>
                    <span class="block max-w-full truncate">{{ __($label) }}</span>
                </a>
            @endforeach
        </nav>
    </div>
</div>
@include('partials.zoom-dialer', ['tw' => true])
</body>
</html>
