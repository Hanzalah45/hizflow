{!! $body !!}

--
{!! $senderName !!}, {!! $workspaceName !!}
@if (! empty($signature))
{!! $signature !!}
@endif
{!! __('You can reply to this email to answer :name directly.', ['name' => $senderName]) !!}
