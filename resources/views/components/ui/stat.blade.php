@props(['label', 'note' => null, 'alert' => false, 'tone' => 'late', 'time' => false])
{{-- One number with its title and what it counts. The slot is the value. An alert uses the overdue orange by default; tone="warn" uses amber
     for problems that are not a missed deadline. Counts and percentages use Geist; time="true" (a duration) uses Geist Mono. --}}
<div @class(['min-w-0 rounded-2xl border p-4', 'border-late/30 bg-late-soft' => $alert && $tone === 'late', 'border-warn/30 bg-warn-soft' => $alert && $tone === 'warn', 'border-line bg-surface' => ! $alert])>
    <p @class(['text-[13px] font-medium', 'text-late' => $alert && $tone === 'late', 'text-warn' => $alert && $tone === 'warn', 'text-ink-2' => ! $alert])>{{ __($label) }}</p>
    <div @class(['mt-1.5 text-[26px] font-semibold leading-8 tracking-[-0.02em] tabular-nums', 'clock' => $time])>{{ $slot }}</div>
    @if ($note)<div class="mt-1 text-[12.5px] text-ink-2">{{ $note }}</div>@endif
</div>
