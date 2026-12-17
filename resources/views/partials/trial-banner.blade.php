@php($ws = app(\App\Support\CurrentWorkspace::class)->get())
@php($tw = $tw ?? false)
@if($ws && $ws->isTrialing() && ! config('hizflow.public_demo'))
    @if($ws->trialExpired())
        @if($tw)
            <p class="shrink-0 border-b border-late/30 bg-late-soft px-5 py-2 text-[13px] text-late md:px-8" role="alert"><strong>{{ __('Your free trial has ended.') }}</strong> {!! __('This workspace is read-only. Paid plans are not available yet; :contact to continue.', ['contact' => '<a href="'.e(route('site.contact', ['interest' => 'paid_plans'])).'" class="font-medium underline">'.e(__('contact us')).'</a>']) !!}</p>
        @else
        <div class="demo-banner" role="alert"><i class="bi bi-lock-fill"></i>
            <div><strong>{{ __('Your free trial has ended.') }}</strong> {{ __('This workspace is read-only. Paid plans are not available yet; contact us to continue.') }}</div>
        </div>
        @endif
    @else
        @if($tw)
            <p class="shrink-0 border-b border-line bg-warn-soft px-5 py-2 text-[13px] text-warn md:px-8" role="note"><strong>{{ trans_choice('Free trial: :count day left.|Free trial: :count days left.', $ws->trialDaysLeft()) }}</strong> {{ __('No card on file; nothing will be charged.') }} <a href="{{ route('billing.show') }}" class="font-medium underline">{{ __('Plan and usage') }}</a></p>
        @else
        <div class="demo-banner" role="note"><i class="bi bi-hourglass-split"></i>
            <div><strong>{{ trans_choice('Free trial: :count day left.|Free trial: :count days left.', $ws->trialDaysLeft()) }}</strong> {{ __('No card on file; nothing will be charged.') }}</div>
        </div>
        @endif
    @endif
@endif
