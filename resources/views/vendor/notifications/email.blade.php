<x-mail::message>
{{-- Greeting --}}
@if (! empty($greeting))
# {{ $greeting }}
@else
# {{ __('Hello') }}
@endif

{{-- Intro Lines --}}
@foreach ($introLines as $line)
{{ $line }}

@endforeach

{{-- Action Button --}}
@isset($actionText)
<?php
    $color = match ($level) {
        'success', 'error' => $level,
        default => 'primary',
    };
?>
<x-mail::button :url="$actionUrl" :color="$color">
{{ $actionText }}
</x-mail::button>
@endisset

{{-- Outro Lines --}}
@foreach ($outroLines as $line)
{{ $line }}

@endforeach

{{-- Salutation --}}
@if (! empty($salutation))
{{ $salutation }}
@else
{{ __('The HizFlow team') }}
@endif

{{-- Subcopy: a short fallback; the full link is in the plain-text part --}}
@isset($actionText)
<x-slot:subcopy>
{{ __('Button not working? Open this link:') }} <a href="{{ $actionUrl }}">{{ parse_url($actionUrl, PHP_URL_HOST) }}</a>
</x-slot:subcopy>
@endisset
</x-mail::message>
