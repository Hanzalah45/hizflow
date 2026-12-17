{{-- Says who wrote a suggested draft. It is only text in the form below: nothing has been sent. --}}
@if (! empty($draft))
    <p class="rounded-xl bg-warn-soft px-3 py-2 text-[13px] text-ink-2" role="status">
        @if (($draft["kind"] ?? null) === "review"){!! __(':what written for you.', ['what' => '<b class="text-ink">'.e(__('Review request')).'</b>']) !!}@elseif (($draft["kind"] ?? null) === "rebook"){!! __(':what written for you.', ['what' => '<b class="text-ink">'.e(__('New-time offer')).'</b>']) !!}@else{!! str_starts_with($draft["label"], "saved reply") ? __('Draft from :label.', ['label' => '<b class="text-ink">'.e($draft["label"]).'</b>']) : __('Draft by :label.', ['label' => '<b class="text-ink">'.e($draft["label"]).'</b>']) !!}@endif {{ __('Read it, change it, then press Send. Nothing has been sent.') }}
        @if (! empty($draft['note']))<span class="mt-1 block">{{ $draft['note'] }}</span>@endif
    </p>
@endif
