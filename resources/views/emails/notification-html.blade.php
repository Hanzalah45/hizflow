@php
    // The alert text can quote a customer, so it is escaped and kept on one HTML line (Markdown is not applied inside it).
    $lines = preg_split('/\R/', (string) $body);
    $html = collect($lines)->map(function ($line) {
        $safe = e($line);
        $own = preg_quote(e(rtrim(config('app.url'), '/')), '~');   // only HizFlow's own links become links; a customer's text never does
        $safe = preg_replace('~('.$own.'/[^\s<"]*)~', '<a href="$1">$1</a>', $safe);
        return $safe === '' ? '' : $safe;
    })->implode('<br>');
    $leadUrl = null;
    if (preg_match('~'.preg_quote(rtrim(config('app.url'), '/'), '~').'/leads/[0-9a-f-]{36}(?:/focus)?~i', (string) $body, $m)) {
        $leadUrl = $m[0];
    }
    $todayUrl = route('today');
@endphp
<x-mail::message>
# {{ $heading }}

<div style="font-size: 15px; line-height: 1.6; color: #1f2a24;">{!! $html !!}</div>

@if ($leadUrl)
<x-mail::button :url="$leadUrl">
{{ __('Open the lead') }}
</x-mail::button>
@else
<x-mail::button :url="$todayUrl">
{{ __('Open HizFlow') }}
</x-mail::button>
@endif

<span style="font-size: 12.5px; color: #6b7570;">{{ __('Sent by HizFlow. This is an internal alert, not a message to a customer.') }}</span>
</x-mail::message>
