@php
    // An internal alert, laid out as a card: a label (Emergency, Hot), the heading, the alert in a tinted box, the lead's
    // details as a two-column table, then one button. The text can quote a customer, so every piece is escaped.
    // Blocks are split on blank lines: a block of "Label: value" lines becomes the details table, "- " lines become a list,
    // an all-capitals line becomes a small section heading. A HizFlow link inside the text becomes a short "Open" link.
    $own = rtrim(config('app.url'), '/');
    $ownRe = '~'.preg_quote(e($own), '~').'/[^\s<"]*~';
    $link = fn (string $s) => preg_replace($ownRe, '<a href="$0" style="color:#0e6b4a;font-weight:600;white-space:nowrap;">'.e(__('Open')).'</a>', $s);
    $kv = '/^([^:\n]{2,28}):\s+(.+)$/u';

    $blocks = preg_split('/\R\s*\R/', trim((string) $body));
    $intro = '';
    $details = [];
    $rest = '';
    foreach ($blocks as $i => $block) {
        $lines = array_values(array_filter(array_map('trim', preg_split('/\R/', $block)), 'strlen'));
        if ($lines === []) { continue; }
        $allKv = count($lines) >= 2 && count(array_filter($lines, fn ($l) => preg_match($kv, $l))) === count($lines);
        if ($allKv && $details === []) {
            foreach ($lines as $l) {
                preg_match($kv, $l, $m);
                $value = trim($m[2]);
                if (str_starts_with($value, $own.'/')) { continue; }   // the button below opens the lead
                $details[] = [trim($m[1]), $value];
            }
            continue;
        }
        $html = '';
        $inList = false;
        foreach ($lines as $l) {
            $isItem = str_starts_with($l, '- ');
            if (! $isItem && $inList) { $html .= '</ul>'; $inList = false; }
            $safe = $link(e($isItem ? substr($l, 2) : $l));
            if ($isItem) {
                if (! $inList) { $html .= '<ul style="margin:6px 0 10px;padding-left:18px;">'; $inList = true; }
                $html .= '<li style="margin:0 0 6px;overflow-wrap:anywhere;">'.$safe.'</li>';
            } elseif (preg_match('/^[A-Z][A-Z \'’&-]{3,}$/u', $l)) {
                $html .= '<p style="margin:14px 0 6px;font-size:11.5px;font-weight:700;letter-spacing:.07em;color:#5b6a62;">'.$safe.'</p>';
            } else {
                $html .= '<p style="margin:0 0 8px;overflow-wrap:anywhere;">'.$safe.'</p>';
            }
        }
        if ($inList) { $html .= '</ul>'; }
        if ($intro === '') { $intro = $html; } else { $rest .= $html; }
    }

    $leadUrl = ! empty($leadUuid) ? route('leads.focus', $leadUuid) : null;
    // A list of several leads (the morning list) gets "Open HizFlow"; an alert about one lead gets "Open the lead".
    if (! $leadUrl && preg_match_all('~'.preg_quote($own, '~').'/leads/([0-9a-f-]{36})~i', (string) $body, $m) && count(array_unique($m[1])) === 1) {
        $leadUrl = route('leads.focus', $m[1][0]);
    }

    $emergencyWord = __('Emergency');
    $isEmergency = str_starts_with(mb_strtolower($heading), mb_strtolower($emergencyWord));
    $title = $isEmergency && mb_substr($heading, mb_strlen($emergencyWord), 1) === ':' ? ltrim(mb_substr($heading, mb_strlen($emergencyWord) + 1)) : $heading;
    $due = __('Reply due');
@endphp
<x-mail::message>
@if ($isEmergency)
<span style="display:inline-block;padding:3px 10px;border-radius:99px;background:#fdede6;color:#b03a15;font-size:11.5px;font-weight:700;letter-spacing:.06em;text-transform:uppercase;">{{ $emergencyWord }}</span>
@endif

<h1 style="margin:10px 0 14px;font-size:20px;line-height:1.3;color:#0c1a14;">{{ $title }}</h1>

@if ($intro !== '')
<div style="padding:14px 16px;border-radius:10px;background:#f2f7f4;border-left:3px solid {{ $isEmergency ? '#d9541f' : '#0e6b4a' }};font-size:15px;line-height:1.55;color:#1f2a24;">{!! $intro !!}</div>
@endif

@if ($details !== [])
<table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="margin:18px 0 4px;border-collapse:collapse;font-size:14px;">
@foreach ($details as [$label, $value])
@php
    $isDue = $label === $due;
    $safe = e($value);
    if (filter_var($value, FILTER_VALIDATE_EMAIL)) { $safe = '<a href="mailto:'.e($value).'" style="color:#0e6b4a;text-decoration:none;">'.e($value).'</a>'; }
    elseif (preg_match('/^\+?[\d\s().-]{7,}$/', $value)) { $safe = '<a href="tel:'.e(preg_replace('/[^\d+]/', '', $value)).'" style="color:#0e6b4a;text-decoration:none;">'.e($value).'</a>'; }
@endphp
<tr>
<td style="padding:9px 12px 9px 0;border-top:1px solid #e6ece8;color:#5b6a62;width:34%;vertical-align:top;">{{ $label }}</td>
<td style="padding:9px 0;border-top:1px solid #e6ece8;color:{{ $isDue ? '#8a5200' : '#0c1a14' }};font-weight:{{ $isDue ? '700' : '600' }};overflow-wrap:anywhere;">{!! $safe !!}</td>
</tr>
@endforeach
</table>
@endif

@if ($rest !== '')
<div style="margin-top:12px;font-size:15px;line-height:1.55;color:#1f2a24;">{!! $rest !!}</div>
@endif

@if ($leadUrl)
<x-mail::button :url="$leadUrl">
{{ __('Open the lead') }}
</x-mail::button>
@else
<x-mail::button :url="route('today')">
{{ __('Open HizFlow') }}
</x-mail::button>
@endif

<p style="margin:0;font-size:12.5px;color:#6b7570;text-align:center;">{{ __('Sent by HizFlow. This is an internal alert, not a message to a customer.') }}</p>
</x-mail::message>
