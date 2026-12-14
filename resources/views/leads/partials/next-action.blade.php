@php($next = \App\Services\Leads\NextAction::for($lead, $followUps))
@if ($next)
    <div class="shrink-0 px-5 pb-3 md:px-8" data-next-action>
        <p class="inline-flex items-center gap-2 rounded-lg border px-3 py-2 text-[13.5px] {{ $next['urgent'] ? 'border-line-strong bg-surface-3 font-medium text-ink' : 'border-line text-ink-2' }}"><span class="text-[12px] font-medium uppercase tracking-[.08em] text-ink-3">{{ __('Next') }}</span>{{ $next['text'] }}</p>
    </div>
@endif
