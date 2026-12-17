{{-- A pipeline figure with its three parts kept apart: confirmed, estimated, and deals whose amount is not set (counted, never summed). $value comes from DealValue::summarise(). --}}
@php($line = fn (array $totals) => collect($totals)->map(fn ($cents, $cur) => \App\Support\Money::format($cents, $cur))->implode(' · '))
@if ($value['valued'] === 0)
    <span class="text-ink-3">{{ __(\App\Support\Money::NOT_SET) }}@if ($value['count'] > 0) {{ trans_choice('for :count deal|for all :count deals', $value['count']) }}@endif</span>
@else
    @if ($value['confirmed'])<div class="text-[13.5px] font-normal"><span class="text-ink-3">{{ __('Confirmed') }}</span> {{ $line($value['confirmed']) }}</div>@endif
    @if ($value['estimated'])<div class="text-[13.5px] font-normal"><span class="text-ink-3">{{ __('Estimated') }}</span> {{ $line($value['estimated']) }}</div>@endif
    @if ($value['unvalued'] > 0)<div class="text-[13px] font-normal text-ink-3">{{ trans_choice(':count deal not set|:count deals not set', $value['unvalued']) }}</div>@endif
@endif
