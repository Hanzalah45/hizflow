@php
    // The text a person typed: escaped, links made clickable, line breaks kept.
    $paragraphs = preg_split('/\R{2,}/', trim((string) $body));
    $fmt = fn (string $t) => nl2br(preg_replace('~(https?://[^\s<]+)~', '<a href="$1" style="color:#0e6b4a;">$1</a>', e($t)));
@endphp
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" dir="{{ in_array(app()->getLocale(), ['ar', 'ur'], true) ? 'rtl' : 'ltr' }}">
<head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>{{ $subjectLine }}</title></head>
<body style="margin:0;padding:0;background:#f4f5f4;font-family:-apple-system,BlinkMacSystemFont,'Segoe UI',Roboto,Helvetica,Arial,sans-serif;color:#1f2a24;">
<table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background:#f4f5f4;padding:24px 12px;">
<tr><td align="center">
<table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="max-width:600px;background:#ffffff;border-radius:12px;border:1px solid #e3e7e4;">
<tr><td style="padding:22px 28px 14px;border-bottom:1px solid #eef1ef;font-size:17px;font-weight:700;letter-spacing:-0.01em;">{{ $workspaceName }}</td></tr>
<tr><td style="padding:22px 28px 8px;font-size:15px;line-height:1.6;">
@foreach ($paragraphs as $p)<p style="margin:0 0 14px;">{!! $fmt($p) !!}</p>@endforeach
</td></tr>
<tr><td style="padding:8px 28px 24px;font-size:14px;line-height:1.55;color:#3c4a42;">
@if (! empty($senderName))<p style="margin:0;font-weight:600;color:#1f2a24;">{{ $senderName }}</p>@endif
<p style="margin:0;">{{ $workspaceName }}</p>
@if (! empty($signature))<p style="margin:6px 0 0;color:#5b6a62;">{!! $fmt($signature) !!}</p>@endif
</td></tr>
</table>
@if (! empty($footer))<p style="max-width:600px;margin:14px auto 0;font-size:12px;line-height:1.5;color:#7a857f;text-align:center;">{{ $footer }}</p>@endif
</td></tr>
</table>
</body>
</html>
