{!! $body !!}

--
{!! $workspaceName !!}
@if (! empty($signature))
{!! $signature !!}
@endif
{!! __('You are getting this because you booked a time with :name.', ['name' => $workspaceName]) !!}
