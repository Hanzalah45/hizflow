<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" dir="{{ $localeDir ?? 'ltr' }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="robots" content="noindex">
    <title>@yield('title') · {{ config('app.name') }}</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    <link rel="manifest" href="{{ asset('manifest.webmanifest') }}">
    <meta name="theme-color" content="#0e6b4a">
    <link rel="apple-touch-icon" href="{{ asset('pwa/apple-touch-icon.png') }}">
    <script nonce="{{ $cspNonce ?? '' }}">
        try { var t = localStorage.getItem('rw-theme') || localStorage.getItem('hz-theme'); if (t === 'dark' || (!t && matchMedia('(prefers-color-scheme: dark)').matches)) document.documentElement.classList.add('dark'); } catch (e) {}
    </script>
    @vite(['resources/css/shell.css', 'resources/js/shell.js'])
</head>
<body class="min-h-dvh bg-surface text-ink">
{{-- Sign-in and sign-up: the form on white on the left, the real product on the dark brand green on the right (wide screens only). --}}
<main class="grid min-h-dvh lg:grid-cols-[minmax(0,1fr)_minmax(0,1.1fr)]">
    <section class="flex min-h-dvh flex-col bg-surface px-5 py-8 sm:px-10">
        <a href="{{ url('/') }}" class="mx-auto mb-6 flex w-full max-w-[400px] items-center">
            <img src="{{ asset('brand/hizflow-logo-clear.svg') }}" alt="{{ __('HizFlow') }}" class="h-7 w-auto max-w-none shrink-0 dark:hidden"><img src="{{ asset('brand/hizflow-logo-clear-reversed.svg') }}" alt="" class="hidden h-7 w-auto max-w-none shrink-0 dark:block">
        </a>
        <div class="mx-auto my-auto w-full max-w-[400px] py-10">
            @if (session('error'))<p class="mb-5 rounded-xl bg-err-soft px-4 py-3 text-[13.5px] text-err" role="alert">{{ session('error') }}</p>@endif
            @yield('content')
        </div>
        <p class="mx-auto w-full max-w-[400px] text-[12.5px] text-ink-3">{{ __('Your data stays inside your workspace.') }}</p>
    </section>

    <section class="relative hidden overflow-hidden bg-[#061a12] px-12 pt-16 text-[#b8c8c0] lg:flex lg:flex-col" aria-hidden="true">
        <p class="max-w-md text-[34px] font-semibold leading-[40px] tracking-[-0.025em] text-white">{{ __('Answer every lead fast, and never lose one.') }}</p>
        <ul class="mt-6 mb-10 grid max-w-md gap-2.5 text-[15px] leading-6">
            <li class="flex gap-3"><svg viewBox="0 0 24 24" class="mt-1 size-4 shrink-0 text-[#4cc79a]" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="m5 12 5 5 9-10"/></svg>{{ __('One named owner for each new enquiry, chosen by your rules') }}</li>
            <li class="flex gap-3"><svg viewBox="0 0 24 24" class="mt-1 size-4 shrink-0 text-[#4cc79a]" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="m5 12 5 5 9-10"/></svg>{{ __('A reply deadline, and escalation when it is missed') }}</li>
            <li class="flex gap-3"><svg viewBox="0 0 24 24" class="mt-1 size-4 shrink-0 text-[#4cc79a]" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="m5 12 5 5 9-10"/></svg>{{ __('Contacts, companies, deals and tasks on the same record') }}</li>
        </ul>
        <div class="mt-auto mb-16 overflow-hidden rounded-[14px] border border-white/10 bg-white shadow-[0_24px_60px_-20px_rgba(0,0,0,.6)]">
            <div class="flex h-9 items-center gap-1.5 border-b border-[#e1e7e3] px-4"><i class="size-2.5 rounded-full bg-[#e1e7e3]"></i><i class="size-2.5 rounded-full bg-[#e1e7e3]"></i><i class="size-2.5 rounded-full bg-[#e1e7e3]"></i><span class="ms-3 text-[12px] font-medium text-[#55665e]">{{ __('Leads') }}</span></div>
            <img src="{{ asset('images/product/leads-1000.webp') }}" srcset="{{ asset('images/product/leads-1000.webp') }} 1000w, {{ asset('images/product/leads-2000.webp') }} 2000w" sizes="50vw" alt="" class="block w-full">
        </div>
        <p class="absolute bottom-4 start-12 text-[12px] text-[#b8c8c0]/80">{{ __('Data hosted in Frankfurt, Germany') }}</p>
    </section>
</main>
@if (session('status'))
    {{-- A success message is a small dialog, not a strip on the form. Focus goes to the button; Escape or the backdrop closes it. --}}
    <div x-data="{ open: true }" x-show="open" x-cloak x-init="$nextTick(() => $refs.ok?.focus())" @keydown.escape.window="open = false" class="fixed inset-0 z-50 grid place-items-center bg-black/45 px-5">
        <div role="dialog" aria-modal="true" aria-labelledby="done-title" @click.outside="open = false" class="w-full max-w-sm rounded-2xl border border-line bg-surface p-6 shadow-pop">
            <span class="grid size-10 place-items-center rounded-full bg-ok-soft text-ok" aria-hidden="true"><svg viewBox="0 0 24 24" class="size-5" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="m5 12 5 5 9-10"/></svg></span>
            <h2 id="done-title" class="mt-4 text-[17px] font-semibold" role="status">{{ __('Done') }}</h2>
            <p class="mt-1.5 text-[14px] leading-6 text-ink-2">{{ session('status') }}</p>
            <button type="button" x-ref="ok" @click="open = false" class="mt-5 h-10 w-full rounded-xl bg-accent text-[14px] font-medium text-accent-ink transition hover:bg-accent-hover">{{ __('OK') }}</button>
        </div>
    </div>
@endif
</body>
</html>
