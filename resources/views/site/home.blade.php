@extends('layouts.site')

@section('head')
<script type="application/ld+json">{!! \App\Site\StructuredData::software() !!}</script>
<script type="application/ld+json">{!! \App\Site\StructuredData::organization() !!}</script>
@endsection

@section('content')
@php($signup = config('hizflow.signup_enabled') && ! config('hizflow.public_demo'))
@php($hasTour = file_exists(public_path('videos/portal-tour.mp4')))

{{-- 1. Hero: the promise, then the real product showing an owner, a deadline and an escalation --}}
<section class="hz-hero">
    <div class="wrap">
        <div class="intro">
            <span class="chip-note"><b>{{ __('New') }}</b>{{ __('Lead response software with a built-in CRM') }}</span>
            <h1>{{ __('Every enquiry gets an owner and a deadline') }}</h1>
            <p class="lede">{{ __('HizFlow gives each new enquiry to the right person with a time to reply. If nobody replies in time, it moves to the next person and your manager is told. The reason for every step is kept.') }}</p>
            <div class="cta-row">
                @if($signup)<a class="btn btn-primary btn-lg" href="{{ route('register') }}">{{ __('Start free trial') }}</a>@endif
                <a class="btn {{ $signup ? 'btn-line' : 'btn-primary' }} btn-lg" href="{{ route('site.contact', ['interest' => 'demo']) }}">{{ __('Book a walkthrough') }}</a>
                @if($hasTour)<button type="button" class="play-link" data-video-open><svg viewBox="0 0 28 28" aria-hidden="true"><circle cx="14" cy="14" r="13"/><path d="M11.5 9.5l7 4.5-7 4.5z"/></svg>{{ __('Watch the 2-minute tour') }}</button>@endif
            </div>
            <p class="micro">{{ __('14 days free, no card needed') }}@if(config('hizflow.public_demo')) · <a href="{{ route('login') }}">{{ __('Open the live demo') }}</a>@endif</p>
        </div>

        <div class="shot">
            @include('site.partials.hero-demo')
        </div>
    </div>
</section>

{{-- Where enquiries come from (real channels, not customers) --}}
<section class="hz-sources" aria-label="{{ __('Where enquiries come from') }}">
    <div class="wrap">
        <div class="row-in">
            <p>{{ __('Enquiries arrive from') }}</p>
            <ul>
                <li><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><rect x="4" y="4" width="16" height="16" rx="2"/><path d="M8 9h8M8 13h5"/></svg>{{ __('Website forms') }}</li>
                <li><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><path d="M4 12h3l3-7 4 14 3-7h3"/></svg>{{ __('Meta lead ads') }}</li>
                <li><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><path d="M4 12h3l3-7 4 14 3-7h3"/></svg>{{ __('Google lead ads') }}</li>
                <li><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 20l1.3-3.9A8 8 0 1 1 8 19z"/></svg>{{ __('WhatsApp') }}</li>
                <li><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M8 8l-4 4 4 4M16 8l4 4-4 4"/></svg>{{ __('Any tool that sends a signed web request') }}</li>
            </ul>
        </div>
    </div>
</section>

{{-- Customers: real logos only, empty until a customer agrees. /?preview=1 on a local machine shows the slot. --}}
@php($preview = app()->environment('local') && request()->boolean('preview'))
@php($logos = collect(config('site.customer_logos')))
@if($preview && $logos->isEmpty())
<div class="wrap"><div class="logos" aria-label="{{ __('Design preview of the customer logo strip') }}"><p>{{ __('Used by') }}</p><ul>@foreach(range(1, 5) as $i)<li><span class="sample">{{ __('Your logo here') }}</span></li>@endforeach</ul></div></div>
@endif
@if($logos->isNotEmpty())
<div class="wrap"><div class="logos" aria-label="{{ __('Customers') }}"><p>{{ __('Used by') }}</p><ul>@foreach($logos as $l)<li>@if(!empty($l['url']))<a href="{{ $l['url'] }}" rel="noopener"><img src="{{ asset($l['logo']) }}" alt="{{ $l['name'] }}" height="32"></a>@else<img src="{{ asset($l['logo']) }}" alt="{{ $l['name'] }}" height="32">@endif</li>@endforeach</ul></div></div>
@endif

{{-- 2. The problem --}}
<section class="section">
    <div class="wrap">
        <div class="feature">
            <div class="copy pv-reveal">
                <p class="label">{{ __('The problem') }}</p>
                <h2 class="h3" style="font-size:clamp(2rem,1.35rem + 2.2vw,3rem);line-height:1.09;letter-spacing:-0.025em;margin-top:0.875rem">{{ __('A missed enquiry is a missed job, and nobody knows it happened') }}</h2>
                <p class="lede" style="margin-top:1.125rem">{{ __('Messages land in a shared inbox, a spreadsheet or someone’s phone. Everyone assumes someone else has it. By the time anyone looks, the customer has booked somebody else.') }}</p>
            </div>
            <div class="media pv-reveal">
                <div class="inbox" data-mini data-steps="4" data-m="3" aria-label="{{ __('An example shared inbox where nobody has replied') }}">
                    <div class="inbox-head"><span>{{ __('Shared inbox · example') }}</span><span class="pill late">{{ __('4 with no reply') }}</span></div>
                    <div class="mail"><span class="d-av">T</span><div><b>{{ __('Tom Becker') }}</b><span class="msg">{{ __('Water leaking under the sink, can someone come today?') }}</span></div><div class="age"><span data-v="2 h 12 min,2 h 13 min,2 h 14 min,2 h 15 min">{{ __('2 h 15 min') }}</span><small>{{ __('no reply') }}</small></div></div>
                    <div class="mail"><span class="d-av b">R</span><div><b>{{ __('Rachel Lewis') }}</b><span class="msg">{{ __('Boiler service quote for a 3-bed semi, are you free next week?') }}</span></div><div class="age"><span data-v="1 h 2 min,1 h 3 min,1 h 4 min,1 h 5 min">{{ __('1 h 5 min') }}</span><small>{{ __('no reply') }}</small></div></div>
                    <div class="mail"><span class="d-av">M</span><div><b>{{ __('Mark Doyle') }}</b><span class="msg">{{ __('Need an electrician to fit two outdoor lights, how much?') }}</span></div><div class="age"><span data-v="19 min,20 min,21 min,22 min">{{ __('22 min') }}</span><small>{{ __('no reply') }}</small></div></div>
                    <div class="mail"><span class="d-av b">J</span><div><b>{{ __('Jack Reed') }}</b><span class="msg">{{ __('Roof tile came off in the wind, can you take a look tomorrow?') }}</span></div><div class="age"><span data-v="8 min,9 min,10 min,11 min">{{ __('11 min') }}</span><small>{{ __('no reply') }}</small></div></div>
                </div>
            </div>
        </div>

        {{-- What published research says (one real study, with its limits) --}}
        <div class="evidence pv-reveal" aria-label="{{ __('What research says about reply speed') }}">
            <figure><p class="fig">{{ __('Nearly 7×') }}</p><figcaption>{{ __('as likely to qualify a lead (a real conversation with a decision maker) when a firm tried to reply within an hour, compared with trying even an hour later. From 1.25 million leads at 42 US companies.') }}</figcaption></figure>
            <figure><p class="fig">23%</p><figcaption>{{ __('of 2,241 US companies audited never replied to a test enquiry. Among those that replied within 30 days, the average wait was 42 hours.') }}</figcaption></figure>
            <p class="cite">{{ __('Source: James Oldroyd, Kristina McElheran and David Elkington,') }} <a href="https://hbr.org/2011/03/the-short-life-of-online-sales-leads" rel="noopener">{{ __('“The Short Life of Online Sales Leads”') }}</a>{{ __(', Harvard Business Review, March 2011. Both figures come from US online sales leads, not home-service firms, and measure conversations and replies, not sales.') }}</p>
        </div>
    </div>
</section>

{{-- 3. How it works: owner, deadline, escalation --}}
<section class="section on-tint" id="how">
    <div class="wrap">
        <div class="sec-intro center pv-reveal">
            <p class="label">{{ __('How it works') }}</p>
            <h2>{{ __('Three rules that stop enquiries going cold') }}</h2>
            <p class="lede">{{ __('You set them once. HizFlow applies them to every enquiry, day and night, and writes down why.') }}</p>
        </div>
        <ol class="steps pv-reveal" data-mini data-steps="3" data-m="2">
            <li data-on="0"><span class="n">01</span><h3>{{ __('An owner, the moment it arrives') }}</h3><p>{{ __('Each enquiry is scored on rules you can read, then given to one person by area, type of work and who has room today.') }}</p><div class="eg"><span class="d-av">J</span>{{ __('“Because Jo covers this postcode and is on call”') }}</div></li>
            <li data-on="1"><span class="n">02</span><h3>{{ __('A deadline to reply') }}</h3><p>{{ __('Hot, warm and cold enquiries each get their own reply time. Working hours are optional, so the clock is fair.') }}</p><div class="eg"><span class="pill warn">{{ __('Reply due in 6 min') }}</span></div></li>
            <li class="late is-on" data-on="2"><span class="n">03</span><h3>{{ __('Escalation when it is missed') }}</h3><p>{{ __('A miss moves the enquiry to the next person, alerts the managers you chose and stays on the record for reports.') }}</p><div class="eg"><span class="pill late">{{ __('Missed, moved to Ryan') }}</span></div></li>
        </ol>
    </div>
</section>

{{-- 4. Feature rows, each on a real screen --}}
<section class="section" id="features">
    <div class="wrap">
        <div class="sec-intro pv-reveal">
            <p class="label">{{ __('The product') }}</p>
            <h2>{{ __('From the first message to a booked job, on one record') }}</h2>
            <p class="fine" style="margin-top:1rem">{{ __('All screens are the real product filled with sample data. No names or figures belong to a real customer.') }}</p>
        </div>

        <div class="feature">
            <div class="copy pv-reveal">
                <p class="label">{{ __('Overdue enquiries') }}</p>
                <h3>{{ __('See who is waiting, and for how long') }}</h3>
                <p class="lede">{{ __('The enquiries list shows every owner, reply deadline and temperature. Missed deadlines and fast-track leads are marked, so nothing sits unseen.') }}</p>
                <ul class="checks">
                    <li>{{ __('Filter by status, owner, source and reply status') }}</li>
                    <li>{{ __('Duplicates are linked and spam is held for review') }}</li>
                    <li>{{ __('Export to CSV whenever you need it') }}</li>
                </ul>
                <a class="hz-link" href="{{ route('site.platform') }}#intake">{{ __('How enquiries come in') }}</a>
            </div>
            <div class="media pv-reveal">@include('site.partials.motion.leads')</div>
        </div>

        <div class="feature flip">
            <div class="copy pv-reveal">
                <p class="label">{{ __('SLA and escalation') }}</p>
                <h3>{{ __('Your reply times, your escalation path') }}</h3>
                <p class="lede">{{ __('Set minutes to first contact for each tier, a faster track for strong buying intent, and a second window after a reassignment. The page explains each step in plain words.') }}</p>
                <ul class="checks">
                    <li>{{ __('Only a real human contact stops the clock') }}</li>
                    <li>{{ __('A late reply still counts, but the miss stays on record') }}</li>
                    <li>{{ __('Business hours so nobody is measured overnight') }}</li>
                </ul>
                <a class="hz-link" href="{{ route('site.platform') }}#routing">{{ __('How the response clock works') }}</a>
            </div>
            <div class="media pv-reveal">@include('site.partials.motion.sla')</div>
        </div>

        <div class="feature">
            <div class="copy pv-reveal">
                <p class="label">{{ __('Activity history') }}</p>
                <h3>{{ __('Every call, email and WhatsApp on the enquiry') }}</h3>
                <p class="lede">{{ __('Call, email or WhatsApp from the enquiry itself. Notes, mentions and replies are saved to the same record, with the time of the first human contact.') }}</p>
                <ul class="checks">
                    <li>{{ __('Email and WhatsApp activity logged in one timeline') }}</li>
                    <li>{{ __('Suggested reply wording and saved replies') }}</li>
                    <li>{{ __('Mention a teammate to hand over context') }}</li>
                </ul>
                <a class="hz-link" href="{{ route('site.platform') }}#crm">{{ __('See the built-in CRM') }}</a>
            </div>
            <div class="media pv-reveal">@include('site.partials.motion.activity')</div>
        </div>

        <div class="feature flip">
            <div class="copy pv-reveal">
                <p class="label">{{ __('Pipeline') }}</p>
                <h3>{{ __('From enquiry to won, on one board') }}</h3>
                <p class="lede">{{ __('Every enquiry can become a deal that already has its owner. Rename the stages, set the win chance for each, and see open and weighted value per stage.') }}</p>
                <ul class="checks">
                    <li>{{ __('Contacts and companies linked to each deal') }}</li>
                    <li>{{ __('Follow-up tasks and reminders') }}</li>
                    <li>{{ __('A pipeline report that shows where deals get stuck') }}</li>
                </ul>
                <a class="hz-link" href="{{ route('site.platform') }}#reports">{{ __('Pipeline and reports') }}</a>
            </div>
            <div class="media pv-reveal">@include('site.partials.motion.pipeline')</div>
        </div>
    </div>
</section>

{{-- 5. The response clock, live --}}
<section class="section clockband" style="padding-top:0">
    <div class="wrap">
        <div class="band on-dark">
            <div class="grid2">
                <div class="pv-reveal">
                    <p class="label">{{ __('The response clock') }}</p>
                    <h2 style="margin-top:0.875rem">{{ __('Watch one enquiry go from arrival to reply') }}</h2>
                    <p class="lede" style="margin-top:1.125rem">{{ __('This is the path every enquiry follows. If the owner had not replied in time, the next step would have happened on its own.') }}</p>
                    <ol class="clock-path">
                        <li><span class="tt">0:00</span><span><b>{{ __('Olivia gets it') }}</b><span class="d">{{ __('The enquiry, the reason, and a 5-minute clock') }}</span></span></li>
                        <li class="late"><span class="tt">5:00</span><span><b>{{ __('If time runs out') }}</b><span class="d">{{ __('The miss is recorded and the managers you chose are alerted') }}</span></span></li>
                        <li><span class="tt">5:00</span><span><b>{{ __('Ryan gets it') }}</b><span class="d">{{ __('A fresh deadline starts, and the first miss stays on the record') }}</span></span></li>
                    </ol>
                </div>
                <div class="demo" data-demo data-step="5" role="img" aria-label="{{ __('An animated example: a new enquiry arrives, is scored, given to Olivia with a five-minute deadline, and is answered on time.') }}">
                    <div class="pv-win">
                        <div class="pv-win-bar"><i></i><i></i><i></i><span>{{ __('HizFlow · Enquiries') }}</span></div>
                        <div class="app-body">
                            <div class="d-feed">
                                <div class="d-lead">
                                    <div class="d-src">{{ __('Website form · 10:02') }}</div>
                                    <span class="d-name">{{ __('Sarah Johnson') }}</span>
                                    <span class="d-msg">{{ __('“Hi, my boiler stopped working this morning. Can someone come out today?”') }}</span>
                                    <div class="d-chips"><em class="hot">{{ __('Hot · 82') }}</em><em>{{ __('Wants it today') }}</em><em>{{ __('Phone number given') }}</em></div>
                                    <div class="d-owner"><span class="d-av" data-av>O</span><span><b data-owner>{{ __('Olivia, on call') }}</b></span></div>
                                </div>
                                <ul class="d-log">
                                    <li>{{ __('10:02 · Received and scored') }}</li>
                                    <li>{{ __('10:03 · Given to Olivia, 5 min to reply') }}</li>
                                    <li class="is-ok">{{ __('10:05 · Olivia replied in 2 min 48 s') }}</li>
                                </ul>
                            </div>
                            <div class="d-side">
                                <div class="d-ring">
                                    <svg viewBox="0 0 120 120" aria-hidden="true" focusable="false"><circle class="d-track" cx="60" cy="60" r="52" fill="none" stroke-width="7"/><circle class="d-arc" data-arc cx="60" cy="60" r="52" fill="none" stroke-width="7" stroke-linecap="round" transform="rotate(-90 60 60)" stroke-dasharray="326.7" stroke-dashoffset="0"/></svg>
                                    <div class="d-time" data-time>02:48<small>{{ __('to reply') }}</small></div>
                                </div>
                                <div class="d-state" data-state>{{ __('Answered on time') }}</div>
                            </div>
                        </div>
                    </div>
                    <div class="d-phone"><b>{{ __('New enquiry for you') }}</b><span class="d-av">O</span><span>{{ __('Sarah Johnson · boiler repair · reply within 5 minutes') }}</span></div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- 6. The journey videos: one real screen recording per job. A job whose file is missing is left out. --}}
@php($journeys = collect(config('journeys'))->filter(fn ($j) => file_exists(public_path('videos/journey-'.$j['id'].'.mp4')))->values())
@if($journeys->isNotEmpty())
<section class="section on-tint cv" id="videos" data-cv>
    <div class="wrap">
        <div class="sec-intro pv-reveal">
            <p class="label">{{ __('Product tour') }}</p>
            <h2>{{ __('See the real product, one job at a time') }}</h2>
            <p class="lede">{{ __('Short screen recordings of HizFlow itself. No sound needed: every step is captioned.') }}</p>
        </div>
        <div class="cv-tabs" role="tablist" aria-label="{{ __('Pick a job') }}">
            @foreach($journeys as $i => $j)
            <button type="button" role="tab" id="cvtab-{{ $j['id'] }}" aria-controls="cvpanel-{{ $j['id'] }}" aria-selected="{{ $i === 0 ? 'true' : 'false' }}" data-cv-tab="{{ $j['id'] }}"><span class="n">{{ $i + 1 }}</span><b>{{ __($j['name']) }}</b><span class="at">{{ intdiv($j['duration'], 60) }}:{{ str_pad((string) ($j['duration'] % 60), 2, '0', STR_PAD_LEFT) }}</span></button>
            @endforeach
        </div>
        @foreach($journeys as $i => $j)
        @php($next = $journeys[$i + 1] ?? null)
        <div class="cv-panel{{ $i === 0 ? ' is-current' : '' }}" id="cvpanel-{{ $j['id'] }}" role="tabpanel" aria-labelledby="cvtab-{{ $j['id'] }}" data-cv-panel="{{ $j['id'] }}">
            <div class="cv-stage">
                <div class="pv-win cv-win">
                    <div class="pv-win-bar"><i></i><i></i><i></i><span>{{ __('HizFlow') }} · {{ __($j['name']) }}</span></div>
                    <div class="cv-player">
                        <video controls playsinline preload="none" poster="{{ asset('videos/journey-'.$j['id'].'.jpg') }}" aria-label="{{ __(':name video', ['name' => __($j['name'])]) }}"><source src="{{ asset('videos/journey-'.$j['id'].'.mp4') }}" type="video/mp4"></video>
                        <button type="button" class="cv-play" data-cv-play aria-label="{{ __('Play the :name video', ['name' => __($j['name'])]) }}"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M8 5.5v13l11-6.5z"/></svg><span>{{ __('Watch the video') }}</span></button>
                        <div class="cv-end" hidden>
                            @if($next)<button type="button" class="cv-next" data-cv-next="{{ $next['id'] }}">{{ __('Next video: :name', ['name' => __($next['name'])]) }}</button>@endif
                            <button type="button" class="cv-again" data-cv-again>{{ __('Watch again') }}</button>
                        </div>
                    </div>
                </div>
            </div>
            <p class="cv-blurb">{{ __($j['blurb']) }}</p>
            <p class="cv-in">{{ __('In this video') }}</p>
            <ol class="cv-chapters">
                @foreach($j['chapters'] as $k => [$at, $title])
                <li><button type="button" data-cv-seek="{{ $at }}"><span class="n">{{ $k + 1 }}</span><b>{{ __($title) }}</b><span class="at">{{ intdiv($at, 60) }}:{{ str_pad((string) ($at % 60), 2, '0', STR_PAD_LEFT) }}</span><i class="bar" aria-hidden="true"></i></button></li>
                @endforeach
            </ol>
        </div>
        @endforeach
    </div>
</section>
@endif

{{-- 7. For your kind of business --}}
<section class="section">
    <div class="wrap">
        <div class="sec-intro pv-reveal">
            <p class="label">{{ __('Who it is for') }}</p>
            <h2>{{ __('Different work, the same enquiry that must not wait') }}</h2>
        </div>
        <div class="trades pv-reveal" data-trades>
            <div class="trade-tabs" role="tablist" aria-label="{{ __('Kind of business') }}">
                <button type="button" role="tab" id="t-home" aria-controls="p-home" aria-selected="true"><svg class="ti" viewBox="0 0 24 24" aria-hidden="true"><path d="M14.7 6.3a4 4 0 0 0-5.4 5.4L3 18l3 3 6.3-6.3a4 4 0 0 0 5.4-5.4l-2.5 2.5-2.5-.7-.7-2.5z"/></svg><span>{{ __('Trades and repairs') }}<small class="fine">{{ __('Call-outs and quotes') }}</small></span></button>
                <button type="button" role="tab" id="t-clinic" aria-controls="p-clinic" aria-selected="false" tabindex="-1"><svg class="ti" viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="M12 8v8M8 12h8"/></svg><span>{{ __('Clinics') }}<small class="fine">{{ __('Appointment requests') }}</small></span></button>
                <button type="button" role="tab" id="t-salon" aria-controls="p-salon" aria-selected="false" tabindex="-1"><svg class="ti" viewBox="0 0 24 24" aria-hidden="true"><circle cx="6" cy="6" r="2.5"/><circle cx="6" cy="18" r="2.5"/><path d="M8 7.5L20 18M8 16.5L20 6"/></svg><span>{{ __('Salons and spas') }}<small class="fine">{{ __('Bookings and packages') }}</small></span></button>
                <button type="button" role="tab" id="t-property" aria-controls="p-property" aria-selected="false" tabindex="-1"><svg class="ti" viewBox="0 0 24 24" aria-hidden="true"><path d="M3 11l9-7 9 7M5 10v10h14V10M10 20v-6h4v6"/></svg><span>{{ __('Property') }}<small class="fine">{{ __('Viewings and enquiries') }}</small></span></button>
            </div>
            <div>
                <div class="case" role="tabpanel" id="p-home" aria-labelledby="t-home"><div class="d-src">{{ __('Arrives mid-morning, website form') }}</div><q>{{ __('Water is leaking under the kitchen sink. Can someone come today?') }}</q><dl><dt>{{ __('Scored') }}</dt><dd>{{ __('Hot: “leaking” and “today” are read as urgent intent') }}</dd><dt>{{ __('Given to') }}</dt><dd>{{ __('Whoever covers the area and has room, on the fast track') }}</dd><dt>{{ __('If no reply') }}</dt><dd>{{ __('Moves to the next owner and the managers you chose are alerted') }}</dd></dl><a class="hz-link" href="{{ route('site.solutions') }}">{{ __('See the trades setup') }}</a></div>
                <div class="case" role="tabpanel" id="p-clinic" aria-labelledby="t-clinic"><div class="d-src">{{ __('Arrives at 9 pm, website form') }}</div><q>{{ __('Hi, I’d like a dental cleaning this week. Is Thursday free?') }}</q><dl><dt>{{ __('Scored') }}</dt><dd>{{ __('Hot: asks for an appointment, wants it this week') }}</dd><dt>{{ __('Given to') }}</dt><dd>{{ __('Reception, with a 5-minute deadline that starts when the front desk opens') }}</dd><dt>{{ __('If no reply') }}</dt><dd>{{ __('Moves to the practice manager and stays on the record') }}</dd></dl><a class="hz-link" href="{{ route('site.solutions') }}">{{ __('See the clinic setup') }}</a></div>
                <div class="case" role="tabpanel" id="p-salon" aria-labelledby="t-salon"><div class="d-src">{{ __('Arrives from a link in bio') }}</div><q>{{ __('Do you have a bridal package for 12 March? How much for four people?') }}</q><dl><dt>{{ __('Scored') }}</dt><dd>{{ __('Warm to hot: a date and a price question') }}</dd><dt>{{ __('Given to') }}</dt><dd>{{ __('Reception, by who has the fewest open enquiries today') }}</dd><dt>{{ __('If no reply') }}</dt><dd>{{ __('Moves to the salon manager before the customer asks elsewhere') }}</dd></dl><a class="hz-link" href="{{ route('site.solutions') }}">{{ __('See the salon setup') }}</a></div>
                <div class="case" role="tabpanel" id="p-property" aria-labelledby="t-property"><div class="d-src">{{ __('Arrives on WhatsApp') }}</div><q>{{ __('Is the two-bedroom on Palm Street still available? I can view it tomorrow.') }}</q><dl><dt>{{ __('Scored') }}</dt><dd>{{ __('Hot: availability asked, a viewing offered') }}</dd><dt>{{ __('Given to') }}</dt><dd>{{ __('The agent who covers that area') }}</dd><dt>{{ __('If no reply') }}</dt><dd>{{ __('Moves to the team enquiry with a fresh deadline') }}</dd></dl><a class="hz-link" href="{{ route('site.solutions') }}">{{ __('See the property setup') }}</a></div>
            </div>
        </div>
    </div>
</section>

{{-- 8. Owner's view + team and privacy --}}
<section class="section on-tint">
    <div class="wrap">
        <div class="feature">
            <div class="copy pv-reveal">
                <p class="label">{{ __('Missed-lead reports') }}</p>
                <h3>{{ __('See whether your team actually follows up') }}</h3>
                <p class="lede">{{ __('How fast enquiries get a first reply, what is overdue right now, and which source gets answered quickest.') }}</p>
                <ul class="checks">
                    <li>{{ __('Median time to first contact and share within the deadline') }}</li>
                    <li>{{ __('Source report: which channel brings work worth chasing') }}</li>
                    <li>{{ __('Every miss kept, so the numbers can be trusted') }}</li>
                </ul>
                <a class="hz-link" href="{{ route('site.platform') }}#visibility">{{ __('Reports') }}</a>
            </div>
            <div class="media pv-reveal">@include('site.partials.motion.report')</div>
        </div>
    </div>
</section>

<section class="section" id="connect">
    <div class="wrap">
        <div class="sec-intro center pv-reveal">
            <p class="label">{{ __('Integrations') }}</p>
            <h2>{{ __('Keep your forms and tools. HizFlow sits in the middle.') }}</h2>
            <p class="lede">{{ __('Enquiries come in from what you already use. Alerts and records go out to where your team already looks.') }}</p>
        </div>
        <div class="hub pv-reveal" role="img" aria-label="{{ __('Diagram: website forms, Meta lead ads, Google lead ads, WhatsApp, n8n and signed web requests flow into HizFlow, which sends email alerts, Slack alerts, a calendar feed and CSV exports.') }}">
            <ul class="hub-side in" aria-hidden="true">
                <li>{{ __('Website forms') }}</li><li>{{ __('Meta lead ads') }}</li><li>{{ __('Google lead ads') }}</li><li>WhatsApp</li><li>n8n</li><li>{{ __('Signed web requests') }}</li>
            </ul>
            <div class="hub-core" aria-hidden="true"><span class="hub-logo">h<i>.</i></span><b>HizFlow</b><small>{{ __('Owner, deadline, record') }}</small></div>
            <ul class="hub-side out" aria-hidden="true">
                <li>{{ __('Email alerts') }}</li><li>{{ __('Slack alerts') }}</li><li>{{ __('Calendar feed') }}</li><li>{{ __('CSV export') }}</li>
            </ul>
        </div>
        <p class="hub-foot pv-reveal"><a class="hz-link" href="{{ route('site.integrations') }}">{{ __('See every integration and its status') }}</a></p>
    </div>
</section>

<section class="section" style="padding-bottom:0">
    <div class="wrap">
        <div class="band on-dark pv-reveal">
            <div class="feature">
                <div class="copy">
                    <p class="label">{{ __('Team and privacy') }}</p>
                    <h3 style="font-size:clamp(1.75rem,1.3rem + 1.6vw,2.5rem)">{{ __('Who sees what stays in your hands, and every change is logged') }}</h3>
                    <p class="lede">{{ __('Give each person the right role. Keep consent on the record. Export or erase a person’s data when asked.') }}</p>
                    <a class="hz-link" href="{{ route('site.security') }}">{{ __('Security and privacy') }}</a>
                </div>
                <div class="controls" data-mini data-steps="4" data-m="3" aria-label="{{ __('Example roles and audit log') }}">
                    <div class="roles"><span>{{ __('Owner') }}</span><span>{{ __('Admin') }}</span><span class="is-on" data-on="1,2,3">{{ __('Manager') }}</span><span data-on="0">{{ __('Member') }}</span><span>{{ __('Viewer') }}</span></div>
                    <ul class="audit">
                        <li data-at="1"><time>10:11</time>{{ __('Olivia changed Ryan’s role to Manager') }}</li>
                        <li data-at="2"><time>10:14</time>{{ __('Ryan exported 12 contacts') }}</li>
                        <li data-at="3"><time>10:20</time>{{ __('Consent withdrawn, reminders stopped') }}</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- Customers in their words: only real, approved quotes --}}
@php($quotes = collect(config('site.testimonials'))->where('approved', true)->values())
@if($preview && $quotes->isEmpty())
<section class="section" id="customers-preview"><div class="wrap">
    <div class="sec-intro"><p class="label">{{ __('In their words') }}</p><h2>{{ __('What customers say') }}</h2><p class="sample-note">{{ __('Design preview only. These are not real customers and this never shows outside a local machine.') }}</p></div>
    <div class="quotes">@foreach(range(1, 3) as $i)<figure class="quote"><blockquote>{{ __('“A real customer’s own words will go here, in two or three sentences.”') }}</blockquote><figcaption><b>{{ __('Customer name') }}</b>{{ __('Role, Business name') }}</figcaption></figure>@endforeach</div>
</div></section>
@endif
@if($quotes->isNotEmpty())
<section class="section" id="customers"><div class="wrap">
    <div class="sec-intro pv-reveal"><p class="label">{{ __('In their words') }}</p><h2>{{ __('What customers say') }}</h2></div>
    <div class="quotes">@foreach($quotes as $q)<figure class="quote"><blockquote>“{{ $q['quote'] }}”</blockquote><figcaption><b>{{ $q['name'] }}</b>{{ $q['role'] }}, {{ $q['business'] }}</figcaption></figure>@endforeach</div>
</div></section>
@endif

{{-- 9. Pricing --}}
@php($pilot = config('site.pilot'))
<section class="section" id="pricing">
    <div class="wrap">
        <div class="sec-intro center pv-reveal">
            <p class="label">{{ __('Pricing') }}</p>
            <h2>{{ __('Try it free, then join the founding pilot') }}</h2>
            <p class="lede">{{ __('HizFlow is new. Regular plans are not announced yet, and nothing is charged without your written agreement.') }}</p>
        </div>
        <div class="plans pv-reveal">
            <div class="plan">
                <h3>{{ __('Free trial') }}</h3>
                <div class="price">{{ __('Free') }} <small>{{ __('for 14 days') }}</small></div>
                <p class="fine">{{ __('Everything in the product tour.') }}</p>
                <ul class="checks">
                    <li>{{ __('No card needed') }}</li>
                    <li>{{ __('Owners, deadlines, escalation and the CRM') }}</li>
                    <li>{{ __('Read-only afterwards, nothing is deleted') }}</li>
                </ul>
                @if($signup)<a class="btn btn-primary btn-lg" href="{{ route('register') }}">{{ __('Start free trial') }}</a>@else<a class="btn btn-primary btn-lg" href="{{ route('site.contact', ['interest' => 'demo']) }}">{{ __('Book a walkthrough') }}</a>@endif
                <p class="next">{{ __('Next: create your workspace and add your first enquiry source.') }}</p>
            </div>
            @if($pilot['enabled'])
            <div class="plan is-featured">
                <h3>{{ __($pilot['name']) }}</h3>
                <div class="price is-text">{{ filled($pilot['price']) ? __($pilot['price']) : __('Price agreed with you') }}</div>
                <p class="fine">{{ __('For :term.', ['term' => __($pilot['term'])]) }} {{ __($pilot['users']) }}. {{ __('Agreed with you in writing before you pay.') }}</p>
                <ul class="checks">
                    @foreach($pilot['points'] as $point)<li>{{ __($point) }}</li>@endforeach
                </ul>
                <a class="btn btn-primary btn-lg" href="{{ route('site.contact', ['interest' => 'paid_plans']) }}">{{ __('Ask for a pilot place') }}</a>
                <p class="next">{{ __('Next: we reply by email and agree the setup call and terms with you.') }}</p>
            </div>
            @endif
        </div>
        <p class="fine center" style="margin-top:1.5rem">{{ __('Limits and details on the') }} <a href="{{ route('site.pricing') }}">{{ __('pricing page') }}</a>.</p>
    </div>
</section>

{{-- Founder note: only after the owner approved the text --}}
@include('site.partials.reviews')

@php($founder = config('site.founder'))
@if(($founder['approved'] ?? false) && ! empty($founder['note']))
<section class="section on-tint" id="founder">
    <div class="wrap">
        <div class="founder-note pv-reveal">
            @if(! empty($founder['photo']))<img class="pv-founder-photo" src="{{ asset($founder['photo']) }}" srcset="{{ asset(str_replace('.jpg', '-224.jpg', $founder['photo'])) }} 224w, {{ asset($founder['photo']) }} 400w" sizes="112px" width="112" height="112" loading="lazy" alt="{{ $founder['name'] }} Sohail, {{ __($founder['role']) }} of HizFlow">@endif
            <div>
                <p class="label">{{ __('From the team') }}</p>
                <h2 class="h3" style="margin:0.75rem 0 1rem">{{ __($founder['title']) }}</h2>
                @foreach($founder['note'] as $paragraph)<p>{{ __($paragraph) }}</p>@endforeach
                <p class="sign"><b>{{ $founder['name'] }}</b><span class="fine">{{ __($founder['role']) }}</span></p>
            </div>
        </div>
    </div>
</section>
@endif

{{-- 10. Questions --}}
<section class="section" id="blog">
    <div class="wrap">
        <div class="sec-intro pv-reveal blog-head">
            <div><p class="label">{{ __('From the blog') }}</p><h2 class="h3">{{ __('Short guides on answering enquiries faster') }}</h2></div>
            <a class="hz-link" href="{{ route('site.resources') }}">{{ __('All guides') }}</a>
        </div>
        <ul class="blog-grid pv-reveal">
            @foreach(collect(config('site.resources'))->sortByDesc('published')->take(3) as $post)
                <li><a href="{{ route('site.article', $post['slug']) }}">
                    <span class="blog-meta">{{ __(':n min read', ['n' => $post['minutes']]) }}</span>
                    <b>{{ __($post['title']) }}</b>
                    <span>{{ __($post['summary']) }}</span>
                    <span class="blog-go">{{ __('Read the guide') }} →</span>
                </a></li>
            @endforeach
        </ul>
    </div>
</section>

<section class="section{{ ($founder['approved'] ?? false) ? '' : ' on-tint' }}">
    <div class="wrap">
        <div class="sec-intro center pv-reveal">
            <p class="label">{{ __('Questions') }}</p>
            <h2>{{ __('What people ask before they start') }}</h2>
        </div>
        <div class="faq">
            <details><summary>{{ __('Does it replace my CRM?') }}</summary><p>{{ __('It can. Every enquiry becomes a contact and a deal in the built-in CRM, with notes, calls, meetings, tasks and a pipeline report. If you already use another CRM, enquiries can still be sent to it.') }}</p></details>
            <details><summary>{{ __('What happens when nobody answers in time?') }}</summary><p>{{ __('The enquiry moves to the next best owner who has room, a fresh deadline starts, and the miss stays on the record. The people you chose are alerted by email, and by Slack or WhatsApp where you have connected them.') }}</p></details>
            <details><summary>{{ __('Where can enquiries come from?') }}</summary><p>{{ __('Your website forms and any tool that can send a signed web request, Meta and Google lead ads, and WhatsApp. Duplicates are linked and spam is flagged.') }}</p></details>
            <details><summary>{{ __('Who decides how long a reply may take?') }}</summary><p>{{ __('You do. Set a deadline for hot, warm and cold enquiries, choose working hours, and decide who is alerted when one is missed.') }}</p></details>
            <details><summary>{{ __('Does it write replies for me?') }}</summary><p>{{ __('It suggests wording and keeps saved replies. A person always sends the reply, and only a human contact stops the clock.') }}</p></details>
            <details><summary>{{ __('How does the free trial work?') }}</summary><p>{{ __('Fourteen days, no card needed. See the') }} <a href="{{ route('site.pricing') }}">{{ __('pricing page') }}</a> {{ __('for the details.') }}</p></details>
        </div>
    </div>
</section>

@include('site.partials.closing')

@if($hasTour)
<dialog class="pv-dialog" data-video aria-label="{{ __('HizFlow product tour video') }}">
    <form method="dialog"><button class="pv-dialog-close" aria-label="{{ __('Close video') }}">&times;</button></form>
    <video controls playsinline preload="none"@if(file_exists(public_path('videos/portal-tour.jpg'))) poster="{{ asset('videos/portal-tour.jpg') }}"@endif><source src="{{ asset('videos/portal-tour.mp4') }}" type="video/mp4"></video>
</dialog>
@endif
@endsection
