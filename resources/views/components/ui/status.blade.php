@props(['status'])
{{-- Where a lead stands with the CRM, in plain words. --}}
@php
    $labels = ['received' => __('Received'), 'routed' => __('Waiting for CRM'), 'synced' => __('In CRM'), 'retrying' => __('Retrying'), 'dead' => __('Needs attention'), 'duplicate' => __('Duplicate'), 'spam' => __('Spam'), 'held' => __('Held: no consent')];
    $tone = ['synced' => 'bg-ok-soft text-ok', 'retrying' => 'bg-warn-soft text-warn', 'dead' => 'bg-late-soft text-late', 'held' => 'bg-warn-soft text-warn'][$status] ?? 'bg-surface-3 text-ink-2';
@endphp
<span class="rounded-full px-2.5 py-1 text-[12.5px] font-medium {{ $tone }}">{{ $labels[$status] ?? ucfirst($status) }}</span>
