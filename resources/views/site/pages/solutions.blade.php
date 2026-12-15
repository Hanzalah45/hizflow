@extends('layouts.site')
@section('title', $meta['title'])
@section('description', $meta['description'])

@section('content')
@include('site.partials.page-hero', [
    'label' => __('Solutions'),
    'title' => __('For teams that get enquiries and need the first reply to happen'),
    'lede' => __('Trades, clinics, salons and property teams use HizFlow to give every enquiry an owner and a deadline, and to keep what happens next on the record. Here is what each person on the team gets from it.'),
    'image' => 'leads',
    'bar' => __('Leads'),
    'alt' => __('The HizFlow leads list with owners, temperature, a Missed deadline badge and a Reply due badge'),
])

{{-- The three roles, each with what they see --}}
<section class="section">
    <div class="wrap">
        <div class="sec-intro pv-reveal">
            <p class="label">{{ __('Three people, one job') }}</p>
            <h2>{{ __('Each role sees the part of the enquiry they need.') }}</h2>
        </div>
        <ul class="cards pv-reveal">
            <li><span class="ic"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 4h4l2 5-2.5 1.5a11 11 0 0 0 5 5L15 13l5 2v4a2 2 0 0 1-2 2A16 16 0 0 1 3 6a2 2 0 0 1 2-2Z"/></svg></span><h3>{{ __('The person who replies') }}</h3><p>{{ __('An enquiry list with tier, owner and the time left to respond, and an enquiry record that shows why it was routed to them and what the message says.') }}</p></li>
            <li><span class="ic"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 20V10M10 20V4M16 20v-7M22 20H2"/></svg></span><h3>{{ __('The manager') }}</h3><p>{{ __('Response time by source, which deadlines were missed and what happened next. Viewers can read all of it without being able to change anything.') }}</p></li>
            <li><span class="ic"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="3"/><path d="M12 2v3M12 19v3M4.2 4.2l2.1 2.1M17.7 17.7l2.1 2.1M2 12h3M19 12h3M4.2 19.8l2.1-2.1M17.7 6.3l2.1-2.1"/></svg></span><h3>{{ __('The person setting it up') }}</h3><p>{{ __('Scoring rules, owners with regions and capacity, and deadlines, all in forms, with a simulator that scores a made-up enquiry before a rule goes live.') }}</p></li>
        </ul>
    </div>
</section>

{{-- Routing in plain text, beside the real screen --}}
<section class="section on-tint">
    <div class="wrap">
        <div class="feature top">
            <div class="copy pv-reveal">
                <p class="label">{{ __('Routing') }}</p>
                <h2>{{ __('How routing reads, in plain text') }}</h2>
                <p class="lede">{{ __('Owners declare the areas and types of work they cover and how many enquiries a day they can take. The router picks the best match and keeps its reason on the enquiry. When a deadline is missed it picks again, excluding the owner who missed it.') }}</p>
                <p class="fine">{{ __('This is the idea in plain text. In the product it is set in the Owners and Response SLA screens.') }}</p>
            </div>
            <div class="media pv-reveal">
<pre class="spec"><span class="c">{{ __('# routing, in words the team can read') }}</span>
enquiry from  <span class="k">{{ __('Manchester') }}</span>, work <span class="k">{{ __('boiler service') }}</span>
  &rarr; owner who covers Manchester and boilers
  &rarr; with capacity left today
  &rarr; else the next best owner

<span class="c">{{ __('# a buying-intent enquiry') }}</span>
deadline   <span class="k">{{ __('5 min') }}</span> (fast track)
missed     reassign when another owner has capacity,
           alert the managers you chose</pre>
            </div>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <div class="feature flip">
            <div class="copy pv-reveal">
                <p class="label">{{ __('Reports') }}</p>
                <h2>{{ __('Seeing where leads wait') }}</h2>
                <p>{{ __('The source report compares sources by volume, quality and time to first contact. A source that is always answered slowly usually points at routing or capacity, not at people.') }}</p>
                <p>{{ __('The pipeline report shows open and weighted value, forecast by expected close month, win rate and stalled deals. It reads the pipeline your team keeps up to date, so the numbers are only ever your own.') }}</p>
                <a class="hz-link" href="{{ route('site.platform') }}#reports">{{ __('Pipeline and reports') }}</a>
            </div>
            <div class="media pv-reveal"><x-site.frame image="source-report" :bar="__('Source report')" :alt="__('The HizFlow source report comparing lead sources by volume, quality and how quickly their leads get a first response')"/></div>
        </div>
    </div>
</section>

{{-- Industries --}}
<section class="section on-tint">
    <div class="wrap">
        <div class="sec-intro pv-reveal">
            <p class="label">{{ __('Industries') }}</p>
            <h2>{{ __('Built for businesses where the first reply wins the job') }}</h2>
        </div>
        <ul class="cards four pv-reveal">
            <li><h3>{{ __('Trades and repairs') }}</h3><p>{{ __('Call-outs and quotes for plumbers, electricians, roofers and builders. Urgent words like “leak” or “today” put an enquiry on the fast track to whoever covers the area.') }}</p></li>
            <li><h3>{{ __('Clinics') }}</h3><p>{{ __('Appointment requests for dental, physio and beauty clinics. Each request goes to the right front desk with a reply time, and booked visits sit on the same record.') }}</p></li>
            <li><h3>{{ __('Salons and spas') }}</h3><p>{{ __('Bookings and package questions from Instagram, WhatsApp and your website, answered by whoever is free, without double replies.') }}</p></li>
            <li><h3>{{ __('Property') }}</h3><p>{{ __('Viewing requests and valuations for letting and estate agents, routed by branch and area, with a manager told when one waits too long.') }}</p></li>
        </ul>
    </div>
</section>

{{-- Fit --}}
<section class="section">
    <div class="wrap">
        <div class="split pv-reveal">
            <div>
                <p class="label">{{ __('Fit') }}</p>
                <h2 style="margin-top:0.875rem">{{ __('HizFlow works best when') }}</h2>
            </div>
            <ul class="checks">
                <li><b>{{ __('Enquiries come in every day') }}.</b> {{ __('From web forms, Meta or Google lead ads, WhatsApp or any tool that can send a web request.') }}</li>
                <li><b>{{ __('More than one person can answer') }}.</b> {{ __('So routing, deadlines and escalation make a real difference.') }}</li>
                <li><b>{{ __('Speed matters to you') }}.</b> {{ __('You want reply times measured and visible, not guessed.') }}</li>
                <li><b>{{ __('You want one place for it all') }}.</b> {{ __('Enquiries, contacts, deals and follow-ups in one CRM, without stitching tools together.') }}</li>
            </ul>
        </div>
    </div>
</section>

@include('site.partials.closing')
@endsection
