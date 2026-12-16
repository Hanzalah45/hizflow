{{-- The one search box: leads, contacts, companies, deals and tags. $id keeps the two copies (side menu, phone top) apart. --}}
<form method="get" action="{{ route('search') }}" role="search" class="{{ $class ?? '' }}">
    <label for="{{ $id }}" class="sr-only">{{ __('Search leads, contacts, companies and deals (at least 2 characters)') }}</label>
    <div class="relative">
        <svg viewBox="0 0 24 24" class="pointer-events-none absolute start-3 top-1/2 size-4 -translate-y-1/2 text-ink-3" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" aria-hidden="true"><circle cx="11" cy="11" r="6.5"/><path d="m20 20-3.5-3.5"/></svg>
        <input id="{{ $id }}" type="search" name="q" value="{{ request()->routeIs('search') ? request('q') : '' }}" minlength="2" maxlength="100" autocomplete="off" placeholder="{{ __('Search everything') }}" class="h-9 w-full rounded-lg border border-line bg-surface ps-9 {{ ! empty($kbd) ? 'pe-12' : 'pe-3' }} text-[13.5px] outline-none transition placeholder:text-ink-3 hover:border-line-strong focus:border-accent">
        @if (! empty($kbd))<kbd class="pointer-events-none absolute end-2 top-1/2 -translate-y-1/2 rounded-[5px] border border-line bg-surface-2 px-1.5 font-sans text-[11px] font-medium leading-[18px] text-ink-3" aria-hidden="true">Ctrl K</kbd>@endif
    </div>
</form>
