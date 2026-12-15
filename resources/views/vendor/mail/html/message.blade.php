<x-mail::layout>
{{-- Header --}}
<x-slot:header>
<x-mail::header :url="config('app.url')">
{{ config('app.name') }}
</x-mail::header>
</x-slot:header>

{{-- Body --}}
{!! $slot !!}

{{-- Subcopy --}}
@isset($subcopy)
<x-slot:subcopy>
<x-mail::subcopy>
{!! $subcopy !!}
</x-mail::subcopy>
</x-slot:subcopy>
@endisset

{{-- Footer --}}
<x-slot:footer>
<x-mail::footer>
**HizFlow** · {{ __('Lead response software for home-service businesses') }}<br>
{{ __('You get this email because of your HizFlow account.') }} [hizflow.tech]({{ config('app.url') }})
</x-mail::footer>
</x-slot:footer>
</x-mail::layout>
