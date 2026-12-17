{{-- What people and tools added to one call: the outcome, the Zoom transcript with plain-text flags, an AI summary draft, and scorecards. --}}
@php
    $review = auth()->user()->can('review');
    $mineScore = $c->scores->firstWhere('scorer_id', auth()->id());
    $btn = 'inline-flex h-9 items-center rounded-lg border border-line-strong px-3 text-[13px] font-medium text-ink-2 transition hover:bg-surface-3';
    $in = 'h-9 w-full rounded-lg border border-line bg-surface px-2.5 text-[13.5px] outline-none transition placeholder:text-ink-3 focus:border-accent';
    $chip = 'rounded-full px-2 py-0.5 text-[12px] font-medium';
@endphp

@if ($c->isFinal())
    @if ($c->outcome)
        <p class="mt-1.5"><span class="{{ $chip }} bg-surface-3 text-ink-2">{{ isset(\App\Models\CallRecord::OUTCOMES[$c->outcome]) ? __(\App\Models\CallRecord::OUTCOMES[$c->outcome]) : ucfirst(str_replace('_', ' ', (string) $c->outcome)) }}</span> <span class="text-ink-3">{{ $c->outcome_at ? __('recorded :ago', ['ago' => $c->outcome_at->diffForHumans()]) : __('recorded') }}@if ($c->outcome_note): {{ $c->outcome_note }}@endif</span></p>
    @elseif (auth()->user()->canAct())
        <details class="mt-2" @if ((string) old('_call') === (string) $c->id && $errors->any()) open @endif><summary class="cursor-pointer text-[13px] font-medium text-accent">{{ __('Record what happened') }}</summary>
            <form data-quiet method="post" action="{{ route('calls.outcome', $c) }}" class="mt-2 grid gap-3 sm:grid-cols-2">@csrf<input type="hidden" name="_call" value="{{ $c->id }}">
                <div><label class="mb-1 block text-[12.5px] font-medium text-ink-2" for="oc-{{ $c->id }}">{{ __('Outcome') }} <span class="text-late" aria-hidden="true">*</span><span class="sr-only">{{ __('(required)') }}</span></label>
                    <select class="{{ $in }}" id="oc-{{ $c->id }}" name="outcome" required><option value="">{{ __('Choose…') }}</option>@foreach (\App\Models\CallRecord::OUTCOMES as $k => $text)<option value="{{ $k }}">{{ __($text) }}</option>@endforeach</select>@if ((string) old('_call') === (string) $c->id) @error('outcome')<p class="mt-1 text-[12.5px] text-err">{{ $message }}</p>@enderror @endif</div>
                <div><label class="mb-1 block text-[12.5px] font-medium text-ink-2" for="on-{{ $c->id }}">{{ __('Note (optional)') }}</label><input class="{{ $in }}" id="on-{{ $c->id }}" name="note" maxlength="500">@if ((string) old('_call') === (string) $c->id) @error('note')<p class="mt-1 text-[12.5px] text-err">{{ $message }}</p>@enderror @endif</div>
                <div><label class="mb-1 block text-[12.5px] font-medium text-ink-2" for="cb-{{ $c->id }}">{{ __('Call back at (:zone)', ['zone' => $time->zone()]) }}</label><input class="{{ $in }}" type="datetime-local" id="cb-{{ $c->id }}" name="callback_at">@if ((string) old('_call') === (string) $c->id) @error('callback_at')<p class="mt-1 text-[12.5px] text-err">{{ $message }}</p>@enderror @endif<p class="mt-1 text-[12px] text-ink-3">{{ __('Only for "Asked for a callback". It becomes a follow-up.') }}</p></div>
                <div class="flex items-start"><button type="submit" class="{{ $btn }} sm:mt-6">{{ __('Save outcome') }}</button></div>
            </form></details>
    @endif
@endif

@if ($review && $c->has_recording)
    <div class="mt-2">
        @if ($c->transcript_state === 'fetched')
            <details><summary class="cursor-pointer text-[13px] font-medium text-accent">{{ $c->transcript_source ? __('Machine transcript (:source, a draft: check it against the recording)', ['source' => $c->transcript_source]) : __('Transcript from Zoom') }}{{ $c->transcript_at ? ', '.__('fetched :ago', ['ago' => $c->transcript_at->diffForHumans()]) : '' }}</summary>
                <pre class="mt-1.5 max-h-64 overflow-auto whitespace-pre-wrap rounded-xl bg-surface-2 p-3 text-[12.5px]" tabindex="0">{{ $c->transcript }}</pre>
                <p class="mt-1 text-[12px] text-ink-3">{{ __('Spoken by strangers and kept as text. Anyone who may review calls can read it; every fetch is in the audit log.') }}</p></details>
            @php($f = $c->flags ?? [])
            <div class="mt-2 flex flex-wrap gap-1.5">
                @if ($f['recording_mentioned'] ?? false)<span class="{{ $chip }} bg-surface-3 text-ink-2">{{ __('The word "recording" appears') }}</span>@else<span class="{{ $chip }} bg-warn-soft text-warn">{{ __('The word "recording" does not appear') }}</span>@endif
                @if ($f['price_mentioned'] ?? false)<span class="{{ $chip }} bg-warn-soft text-warn">{{ __('A price is mentioned') }}</span>@endif
                @foreach ($f['watch_words'] ?? [] as $w)<span class="{{ $chip }} bg-warn-soft text-warn">{{ __('Watch word: :w', ['w' => $w]) }}</span>@endforeach
            </div>
            <p class="mt-1 text-[12px] text-ink-3">{{ __('These are plain text checks. "recording" appearing does not show that anyone asked for or gave consent.') }}</p>
            @if ($c->summary)
                <div class="mt-2 rounded-xl border border-line p-3"><b>{{ __('AI summary draft') }}</b> <span class="text-ink-3">{{ __('(:summary_label, check it against the transcript)', ['summary_label' => $c->summary_label]) }}</span><p class="mt-1 whitespace-pre-line">{{ $c->summary }}</p></div>
            @endif
            <form method="post" action="{{ route('calls.summary', $c) }}" class="mt-2">@csrf<button type="submit" class="{{ $btn }}">{{ $c->summary ? __('Draft the summary again') : __('Draft an AI summary') }}</button></form>
        @else
            <form method="post" action="{{ route('calls.transcript', $c) }}" class="flex flex-wrap items-center gap-2">@csrf
                <button type="submit" class="{{ $btn }}">{{ __('Fetch transcript') }}</button>
                @if ($c->transcript_state === 'unavailable')<span class="text-ink-3">{{ __('Zoom had none the last time.') }}</span>@elseif ($c->transcript_state === 'failed')<span class="text-ink-3">{{ __('The last try failed.') }}</span>@endif
            </form>
        @endif
    </div>
@endif

@foreach ($c->scores as $s)
    @if ($review || $s->coachee?->user_id === auth()->id())
        <div class="mt-2"><span class="{{ $chip }} {{ $s->percent >= 75 ? 'bg-ok-soft text-ok' : ($s->percent >= 50 ? 'bg-warn-soft text-warn' : 'bg-late-soft text-late') }}" title="{{ __('Score out of 100 percent') }}">{{ __('Scorecard :percent%', ['percent' => $s->percent]) }}</span> <span class="text-ink-3">by {{ $s->scorer?->name }}@if ($s->note): {{ $s->note }}@endif</span>
            @if ($s->coaching_note)<p class="mt-1"><b>{{ __('Coaching:') }}</b> {{ $s->coaching_note }}</p>@endif</div>
    @endif
@endforeach

@if ($review && $c->isFinal() && $c->wasAnswered())
    <details class="mt-2"><summary class="cursor-pointer text-[13px] font-medium text-accent">{{ $mineScore ? __('Change your scorecard') : __('Score this call') }}</summary>
        <form method="post" action="{{ route('calls.score', $c) }}" class="mt-2">@csrf<input type="hidden" name="_call" value="{{ $c->id }}">@if ((string) old('_call') === (string) $c->id) @error('ratings')<p class="mt-1 text-[12.5px] text-err">{{ $message }}</p>@enderror @endif
            @foreach (\App\Support\CallSettings::rubric() as $crit)
                @php($was = collect($mineScore?->ratings ?? [])->firstWhere('label', $crit['label'])['rating'] ?? null)
                <div class="mb-2 grid grid-cols-[1fr_88px] items-center gap-3"><label class="text-[13px]" for="sc-{{ $c->id }}-{{ $crit['key'] }}">{{ __($crit['label']) }} <span class="text-ink-3">{{ __('(weight :weight)', ['weight' => $crit['weight']]) }}</span></label>
                    <select class="{{ $in }}" id="sc-{{ $c->id }}-{{ $crit['key'] }}" name="ratings[{{ $crit['key'] }}]" required><option value="">{{ __('Rate') }}</option>@for ($i = 1; $i <= 5; $i++)<option value="{{ $i }}" @selected($was === $i)>{{ $i }}</option>@endfor</select></div>
            @endforeach
            <div class="mt-3 grid gap-3 sm:grid-cols-2">
                <div><label class="mb-1 block text-[12.5px] font-medium text-ink-2" for="sn-{{ $c->id }}">{{ __('Note (optional)') }}</label><input class="{{ $in }}" id="sn-{{ $c->id }}" name="note" maxlength="500" value="{{ $mineScore?->note }}">@if ((string) old('_call') === (string) $c->id) @error('note')<p class="mt-1 text-[12.5px] text-err">{{ $message }}</p>@enderror @endif</div>
                <div><label class="mb-1 block text-[12.5px] font-medium text-ink-2" for="sk-{{ $c->id }}">{{ __('Coaching note for the lead\'s owner (optional)') }}</label><input class="{{ $in }}" id="sk-{{ $c->id }}" name="coaching_note" maxlength="1000" value="{{ $mineScore?->coaching_note }}">@if ((string) old('_call') === (string) $c->id) @error('coaching_note')<p class="mt-1 text-[12.5px] text-err">{{ $message }}</p>@enderror @endif</div>
            </div>
            <button type="submit" class="{{ $btn }} mt-3">{{ __('Save scorecard') }}</button>
            <p class="mt-1.5 text-[12px] text-ink-3">{{ __('1 is poor, 5 is excellent. The score is your own judgement and is kept with the criteria as they are today.') }}</p>
        </form></details>
@endif
