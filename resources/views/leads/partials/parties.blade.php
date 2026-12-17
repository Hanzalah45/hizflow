{{-- People on this job: for a letting agent, the tenant, the landlord and the contractor, with the property the job is at. --}}
@php
    $canParty = auth()->user()->canAct() && ! $lead->erased_at;
    $parties = $lead->parties()->get();
    $roles = \App\Models\LeadParty::ROLES;
    $pe = $errors->getBag('party');
    $pr = $errors->getBag('property');
    $in = 'h-10 w-full rounded-lg border bg-surface px-2.5 text-[13.5px] outline-none transition placeholder:text-ink-3 focus:border-accent';
    $lbl = 'mb-1 block text-[12.5px] font-medium text-ink-2';
    $err = 'mt-1 text-[12.5px] text-err';
    $bc = fn ($bag, $f) => $bag->has($f) ? 'border-err' : 'border-line';
    $openAdd = $pe->any();
@endphp
@if ($parties->isNotEmpty() || $lead->property_address || $lead->enquirer_role || $canParty)
    <section class="mb-8" aria-labelledby="parties-h">
        <h2 id="parties-h" class="text-[13px] font-semibold text-ink">{{ __('People on this job') }}</h2>

        @if ($lead->property_address || $lead->enquirer_role)
            <dl class="mt-2 grid gap-1 text-[13px]">
                @if ($lead->enquirer_role)<div class="flex gap-1.5"><dt class="text-ink-3">{{ __('Enquired as') }}:</dt><dd class="font-medium">{{ __($roles[$lead->enquirer_role] ?? __('Other')) }}</dd></div>@endif
                @if ($lead->property_address)<div class="flex gap-1.5"><dt class="text-ink-3">{{ __('Property') }}:</dt><dd class="min-w-0 font-medium [overflow-wrap:anywhere]">{{ $lead->property_address }}</dd></div>@endif
            </dl>
        @endif

        <ul class="mt-2 grid gap-1.5" role="list">
            @forelse ($parties as $p)
                <li class="flex items-start gap-2 rounded-xl bg-surface-2 ps-3.5 pe-1.5 py-2">
                    <div class="min-w-0 flex-1">
                        <p class="text-[13.5px] [overflow-wrap:anywhere]"><span class="me-1.5 inline-block rounded-full bg-surface px-2 py-0.5 text-[11.5px] font-medium text-ink-2">{{ $p->roleLabel() }}</span><span class="font-medium">{{ $p->name }}</span></p>
                        <p class="mt-0.5 flex flex-wrap gap-x-3 text-[12.5px]">
                            @if ($p->phone)<a href="tel:{{ preg_replace('/[^0-9+]/', '', $p->phone) }}" class="underline">{{ $p->phone }}</a>@endif
                            @if ($p->email)<a href="mailto:{{ $p->email }}" class="break-all underline">{{ $p->email }}</a>@endif
                        </p>
                        @if ($p->note)<p class="mt-0.5 text-[12.5px] text-ink-3 [overflow-wrap:anywhere]">{{ $p->note }}</p>@endif
                    </div>
                    @if ($canParty)
                        <form method="post" action="{{ route('leads.parties.destroy', [$lead->uuid, $p->uuid]) }}">@csrf @method('DELETE')
                            <button type="submit" class="grid size-8 place-items-center rounded-full text-ink-3 transition hover:bg-surface hover:text-err" aria-label="{{ __('Remove :name from this job', ['name' => $p->name]) }}"><svg viewBox="0 0 24 24" class="size-3.5" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" aria-hidden="true"><path d="M6 6l12 12M18 6 6 18"/></svg></button>
                        </form>
                    @endif
                </li>
            @empty
                <li class="text-[13px] text-ink-3">{{ __('Only the person who enquired. Add a tenant, landlord or contractor when more people are involved.') }}</li>
            @endforelse
        </ul>

        @if ($canParty)
            <details class="mt-2" @if ($openAdd) open @endif>
                <summary class="cursor-pointer text-[13px] font-medium text-ink-2 underline">{{ __('Add a person') }}</summary>
                <form method="post" action="{{ route('leads.parties.store', $lead->uuid) }}" class="mt-2 grid gap-2.5" novalidate x-data="busyForm" @submit="start" data-busy="{{ __('Saving…') }}">@csrf
                    <div><label class="{{ $lbl }}" for="pt-role">{{ __('Who they are') }} <span class="text-late" aria-hidden="true">*</span><span class="sr-only">{{ __('(required)') }}</span></label>
                        <select id="pt-role" name="role" required class="{{ $in }} {{ $bc($pe, 'role') }}" @if ($pe->has('role')) aria-invalid="true" aria-describedby="pt-role-e" @endif>
                            <option value="" @selected(! old('role'))>{{ __('Choose…') }}</option>
                            @foreach ($roles as $k => $label)<option value="{{ $k }}" @selected($pe->any() && old('role') === $k)>{{ __($label) }}</option>@endforeach
                        </select>
                        @if ($pe->has('role'))<p id="pt-role-e" class="{{ $err }}">{{ $pe->first('role') }}</p>@endif</div>
                    <div><label class="{{ $lbl }}" for="pt-name">{{ __('Name') }} <span class="text-late" aria-hidden="true">*</span><span class="sr-only">{{ __('(required)') }}</span></label>
                        <input id="pt-name" name="name" required maxlength="120" autocomplete="off" value="{{ $pe->any() ? old('name') : '' }}" class="{{ $in }} {{ $bc($pe, 'name') }}" @if ($pe->has('name')) aria-invalid="true" aria-describedby="pt-name-e" @endif>
                        @if ($pe->has('name'))<p id="pt-name-e" class="{{ $err }}">{{ $pe->first('name') }}</p>@endif</div>
                    <div><label class="{{ $lbl }}" for="pt-phone">{{ __('Phone') }}</label>
                        <input id="pt-phone" name="phone" type="tel" maxlength="40" autocomplete="off" value="{{ $pe->any() ? old('phone') : '' }}" class="{{ $in }} {{ $bc($pe, 'phone') }}" @if ($pe->has('phone')) aria-invalid="true" aria-describedby="pt-phone-e" @endif>
                        @if ($pe->has('phone'))<p id="pt-phone-e" class="{{ $err }}">{{ $pe->first('phone') }}</p>@endif</div>
                    <div><label class="{{ $lbl }}" for="pt-email">{{ __('Email') }}</label>
                        <input id="pt-email" name="email" type="email" maxlength="190" autocomplete="off" value="{{ $pe->any() ? old('email') : '' }}" class="{{ $in }} {{ $bc($pe, 'email') }}" @if ($pe->has('email')) aria-invalid="true" aria-describedby="pt-email-e" @endif>
                        @if ($pe->has('email'))<p id="pt-email-e" class="{{ $err }}">{{ $pe->first('email') }}</p>@endif</div>
                    <div><label class="{{ $lbl }}" for="pt-note">{{ __('Note (optional)') }}</label>
                        <input id="pt-note" name="note" maxlength="200" value="{{ $pe->any() ? old('note') : '' }}" placeholder="{{ __('For example: approves jobs over £200') }}" class="{{ $in }} {{ $bc($pe, 'note') }}" @if ($pe->has('note')) aria-invalid="true" aria-describedby="pt-note-e" @endif>
                        @if ($pe->has('note'))<p id="pt-note-e" class="{{ $err }}">{{ $pe->first('note') }}</p>@endif</div>
                    <p class="text-[12px] text-ink-3">{{ __('Give a phone number, an email address, or both.') }}</p>
                    <div><button type="submit" class="h-10 rounded-xl border border-line-strong px-3.5 text-[13.5px] font-medium text-ink-2 transition hover:bg-surface-3">{{ __('Add person') }}</button></div>
                </form>
            </details>

            <details class="mt-2" @if ($pr->any()) open @endif>
                <summary class="cursor-pointer text-[13px] font-medium text-ink-2 underline">{{ __('Property details') }}</summary>
                <form data-quiet method="post" action="{{ route('leads.property', $lead->uuid) }}" class="mt-2 grid gap-2.5" novalidate x-data="busyForm" @submit="start" data-busy="{{ __('Saving…') }}">@csrf
                    <div><label class="{{ $lbl }}" for="pt-addr">{{ __('Property address') }}</label>
                        <input id="pt-addr" name="property_address" maxlength="200" autocomplete="off" value="{{ $pr->any() ? old('property_address') : $lead->property_address }}" class="{{ $in }} {{ $bc($pr, 'property_address') }}" @if ($pr->has('property_address')) aria-invalid="true" aria-describedby="pt-addr-e" @endif>
                        @if ($pr->has('property_address'))<p id="pt-addr-e" class="{{ $err }}">{{ $pr->first('property_address') }}</p>@endif</div>
                    <div><label class="{{ $lbl }}" for="pt-erole">{{ __('Enquired as') }}</label>
                        <select id="pt-erole" name="enquirer_role" class="{{ $in }} {{ $bc($pr, 'enquirer_role') }}" @if ($pr->has('enquirer_role')) aria-invalid="true" aria-describedby="pt-erole-e" @endif>
                            <option value="">{{ __('Not set') }}</option>
                            @foreach ($roles as $k => $label)<option value="{{ $k }}" @selected(($pr->any() ? old('enquirer_role') : $lead->enquirer_role) === $k)>{{ __($label) }}</option>@endforeach
                        </select>
                        @if ($pr->has('enquirer_role'))<p id="pt-erole-e" class="{{ $err }}">{{ $pr->first('enquirer_role') }}</p>@endif</div>
                    <div><button type="submit" class="h-10 rounded-xl border border-line-strong px-3.5 text-[13.5px] font-medium text-ink-2 transition hover:bg-surface-3">{{ __('Save') }}</button></div>
                </form>
            </details>
        @endif
    </section>
@endif
