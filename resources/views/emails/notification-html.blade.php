@php
    // The alert text can quote a customer, so every line is escaped and the whole body stays on HTML lines (Markdown is not applied inside it).
    // Lines that start with "- " become a list; a HizFlow link becomes a short "Open" link; an all-capitals line becomes a small heading.
    $own = rtrim(config('app.url'), '/');
    $ownRe = '~'.preg_quote(e($own), '~').'/[^\s<"]*~';
    $html = '';
    $inList = false;
    foreach (preg_split('/\R/', (string) $body) as $line) {
        $trim = trim($line);
        $isItem = str_starts_with($trim, '- ');
        if (! $isItem && $inList) { $html .= '</ul>'; $inList = false; }
        if ($trim === '') { $html .= '<div style="height:10px"></div>'; continue; }
        $safe = e($isItem ? substr($trim, 2) : $trim);
        $safe = preg_replace($ownRe, '<a href="$0" style="color:#0e6b4a;font-weight:600;white-space:nowrap;">'.e(__('Open')).'</a>', $safe);
        if ($isItem) {
            if (! $inList) { $html .= '<ul style="margin:4px 0 8px;padding-inline-start:18px;">'; $inList = true; }
            $html .= '<li style="margin:0 0 6px;overflow-wrap:anywhere;">'.$safe.'</li>';
        } elseif (preg_match('/^[A-Z][A-Z \'’&-]{3,}$/u', $trim)) {
            $html .= '<p style="margin:12px 0 4px;font-size:12px;font-weight:700;letter-spacing:.06em;color:#5b6a62;">'.$safe.'</p>';
        } else {
            $html .= '<p style="margin:0 0 6px;overflow-wrap:anywhere;">'.$safe.'</p>';
        }
    }
    if ($inList) { $html .= '</ul>'; }
    $leadUrl = ! empty($leadUuid) ? route('leads.focus', $leadUuid) : null;
    // A list of several leads (the morning list) gets "Open HizFlow"; an alert about one lead gets "Open the lead".
    if (! $leadUrl && preg_match_all('~'.preg_quote($own, '~').'/leads/([0-9a-f-]{36})~i', (string) $body, $m) && count(array_unique($m[1])) === 1) {
        $leadUrl = route('leads.focus', $m[1][0]);
    }
@endphp
<x-mail::message>
# {{ $heading }}

<div style="font-size: 15px; line-height: 1.55; color: #1f2a24;">{!! $html !!}</div>

@if ($leadUrl)
<x-mail::button :url="$leadUrl">
{{ __('Open the lead') }}
</x-mail::button>
@else
<x-mail::button :url="route('today')">
{{ __('Open HizFlow') }}
</x-mail::button>
@endif

<span style="font-size: 12.5px; color: #6b7570;">{{ __('Sent by HizFlow. This is an internal alert, not a message to a customer.') }}</span>
</x-mail::message>
