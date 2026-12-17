{{-- Merge any other lead into this one by hand, and undo a recent merge. This lead stays; the picked lead's history moves here. --}}
@php
    $canMerge = auth()->user()->canAct() && ! $lead->erased_at && ! in_array($lead->status, [\App\Models\Lead::STATUS_DUPLICATE, \App\Models\Lead::STATUS_SPAM], true);
    $recent = \App\Models\LeadMerge::where('survivor_id', $lead->id)->whereNull('undone_at')->where('created_at', '>=', now()->subDays(\App\Models\LeadMerge::DAYS))->orderByDesc('id')->get();
@endphp
@php($part = $part ?? 'all')
@if ($part !== 'status' && $canMerge)
            <details class="rec-item" x-data="closer" @keydown.escape="close">
                <summary>{{ __('Merge another lead into this one') }}</summary>
                <form method="post" action="{{ route('leads.merge-another', $lead->uuid) }}" class="grid gap-3" novalidate>@csrf
                    <x-ui.lookup name="other" uid="merge-other" label="{{ __('Lead to merge into this one') }}" kind="leads" placeholder="{{ __('Search name, email or phone') }}" hint="{{ __('This lead stays. The one you pick moves its history, messages and follow-ups here, and its own page is removed. You can undo it for 30 days.') }}"/>
                    <button type="submit" class="h-10 rounded-lg border border-line-strong px-4 text-[13.5px] font-medium text-ink-2 transition hover:bg-surface-3">{{ __('Merge into this lead') }}</button>
                </form>
            </details>
@endif
@if ($part !== 'menu' && $recent->isNotEmpty())
    <section aria-label="{{ __('Merge leads') }}" class="grid gap-2">
        @foreach ($recent as $m)
            <div class="flex flex-wrap items-center justify-between gap-2 rounded-2xl bg-surface-2 px-4 py-3">
                <p class="min-w-0 text-[13px] text-ink-2">{!! __(':name was merged into this lead by :by, :date.', ['name' => '<span class="font-medium">'.e($m->name()).'</span>', 'by' => e($m->merged_by ?? __('someone')), 'date' => e(app(\App\Support\WorkspaceTime::class)->show($m->created_at, 'j M Y, H:i'))]) !!}</p>
                @if ($canMerge)
                    <x-ui.confirm-delete :action="route('leads.merge-undo', [$lead->uuid, $m->id])" method="POST" :message="__(':name comes back as a separate lead with its own history, messages and follow-ups. What was written on this lead after the merge stays here.', ['name' => $m->name()])" label="{{ __('Undo merge') }}" confirm="{{ __('Yes, undo the merge') }}"/>
                @endif
            </div>
        @endforeach
    </section>
@endif
