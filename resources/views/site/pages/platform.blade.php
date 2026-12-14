@extends('layouts.site')
@section('title', $meta['title'])
@section('description', $meta['description'])

@section('content')
@include('site.partials.page-hero', [
    'label' => __('Platform'),
    'title' => __('One path for every enquiry, with the working shown'),
    'lede' => __('HizFlow sits between where enquiries come from and where your team works. Each stage below is shown on the real product with demo data. What is built but unproven, and what is only planned, is kept on its own page.'),
    'image' => 'lead-escalated',
    'bar' => __('Enquiry'),
    'alt' => __('A HizFlow enquiry after a missed reply deadline: it was given to a new owner, Sam Turner, with a fresh reply window counting down'),
])

<nav class="subnav" aria-label="{{ __('On this page') }}">
    <div class="wrap">
        <ul>
            <li><a href="#intake">{{ __('Intake') }}</a></li>
            <li><a href="#scoring">{{ __('Scoring') }}</a></li>
            <li><a href="#routing">{{ __('Routing and the clock') }}</a></li>
            <li><a href="#visibility">{{ __('Dashboard') }}</a></li>
            <li><a href="#crm">{{ __('Built-in CRM') }}</a></li>
            <li><a href="#reports">{{ __('Pipeline report') }}</a></li>
            <li><a href="#automations">{{ __('Automations') }}</a></li>
            <li><a href="#teams">{{ __('Teams and workspaces') }}</a></li>
            <li><a href="#billing">{{ __('Plans and limits') }}</a></li>
            <li><a href="{{ route('site.availability') }}">{{ __('Availability') }} &rarr;</a></li>
        </ul>
    </div>
</nav>

<section class="section">
    <div class="wrap">
        <div class="feature fsec" id="intake">
            <div class="copy pv-reveal">
                <p class="label">{{ __('Intake') }} <span class="mark mark-available">{{ __('Available') }}</span></p>
                <h2>{{ __('Only your own forms can create enquiries') }}</h2>
                <p class="lede">{{ __('Each source has its own endpoint and secret. A request must carry a signature over its body and a fresh timestamp, so a leaked address cannot be used to plant or replay enquiries.') }}</p>
                <p>{{ __('Repeats are recognised by an external id and answered "already received". The same person arriving twice is linked, not doubled, and throwaway domains and spam phrases are held for review.') }}</p>
                <a class="hz-link" href="{{ route('site.integrations') }}">{{ __('Where enquiries can come from') }}</a>
            </div>
            <div class="media pv-reveal"><x-site.frame image="sources" :bar="__('Lead sources')" :alt="__('The HizFlow lead sources page: each source with its own address, secret and the time of its last enquiry')"/></div>
        </div>

        <div class="feature flip fsec" id="scoring">
            <div class="copy pv-reveal">
                <p class="label">{{ __('Scoring') }} <span class="mark mark-available">{{ __('Available') }}</span></p>
                <h2>{{ __('A score a salesperson can argue with') }}</h2>
                <ul class="checks">
                    <li><b>{{ __('Rules with points') }}.</b> {{ __('Company email, senior title, named company, valid phone, buying words and priority markets add points. Personal and disposable emails subtract them.') }}</li>
                    <li><b>{{ __('A tier with thresholds') }}.</b> {{ __('Hot from 70, warm from 35. Spam signals override the tier.') }}</li>
                    <li><b>{{ __('The breakdown on every enquiry') }}.</b> {{ __('Each rule that fired, with the value it matched, stays attached to the enquiry.') }}</li>
                </ul>
                <p class="fine">{{ __('A rule-based reader also pulls team size, timing and intent from the message. The product labels it "not AI". An optional AI provider, using your own key, is built but has never run against a live provider; see') }} <a href="{{ route('site.availability') }}">{{ __('availability') }}</a>.</p>
            </div>
            <div class="media pv-reveal"><x-site.frame image="scoring" :bar="__('Scoring rules')" :alt="__('The HizFlow scoring rules page with point values, switches and a simulator that lists the rules that fired for a sample lead')"/></div>
        </div>

        <div class="feature fsec" id="routing">
            <div class="copy pv-reveal">
                <p class="label">{{ __('Routing and the clock') }} <span class="mark mark-available">{{ __('Available') }}</span></p>
                <h2>{{ __('An owner, a deadline, and a record of misses') }}</h2>
                <ul class="checks">
                    <li><b>{{ __('Routed by region, segment and capacity') }}.</b> {{ __('Owners declare where and what they cover and how many enquiries a day they can take. The reason for the choice is kept on the enquiry.') }}</li>
                    <li><b>{{ __('Deadlines per tier') }}.</b> {{ __('Minutes allowed for first contact, with a shorter fast track for strong buying intent and a second window after a reassignment.') }}</li>
                    <li><b>{{ __('Working hours') }}.</b> {{ __('Optionally count only the minutes the office is open, so the team is measured fairly.') }}</li>
                </ul>
                <p class="fine">{{ __('An automatic instant reply never stops the clock; only a recorded human contact does.') }}</p>
            </div>
            <div class="media pv-reveal"><x-site.frame image="sla" :bar="__('Response time')" :alt="__('The HizFlow response SLA settings with deadlines per tier, an explanation of how escalation works and a business-hours switch')"/></div>
        </div>
    </div>
</section>

{{-- The escalation path, step by step, on the dark band --}}
<section class="section clockband" style="padding-top:0">
    <div class="wrap">
        <div class="band on-dark">
            <div class="sec-intro">
                <p class="label">{{ __('Escalation, in order') }}</p>
                <h2>{{ __('What happens when a deadline is missed') }}</h2>
            </div>
            <ol class="clock-path">
                <li><span class="tt">1</span><span><b>{{ __('Missed once') }}</b><span class="d">{{ __('Missed once: reassigned to the next best owner when one has capacity, and the managers you chose are alerted by email or Slack when those are connected, otherwise in the outbox.') }}</span></span></li>
                <li class="late"><span class="tt">2</span><span><b>{{ __('Missed again') }}</b><span class="d">{{ __('Missed again: a second alert goes the same way, and both misses stay on the enquiry.') }}</span></span></li>
                <li><span class="tt">3</span><span><b>{{ __('A late contact still counts') }}</b><span class="d">{{ __('A late contact still counts, but the miss stays on the record.') }}</span></span></li>
            </ol>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <div class="feature fsec" id="visibility">
            <div class="copy pv-reveal">
                <p class="label">{{ __('Dashboard') }} <span class="mark mark-available">{{ __('Available') }}</span></p>
                <h2>{{ __('See where enquiries wait') }}</h2>
                <ul class="checks">
                    <li><b>{{ __('Speed to lead') }}.</b> {{ __('Median time to first contact and the share answered within the deadline.') }}</li>
                    <li><b>{{ __('Needs attention') }}.</b> {{ __('Enquiries that failed to sync, are retrying or are held, in one count.') }}</li>
                    <li><b>{{ __('The funnel') }}.</b> {{ __('Received, qualified, routed and saved in the CRM, so a drop is visible where it happens.') }}</li>
                </ul>
                <p class="fine">{{ __('The figures in these screens come from seeded demo data. They are not results from customers.') }}</p>
            </div>
            <div class="media pv-reveal"><x-site.frame image="dashboard" :bar="__('Dashboard')" :alt="__('The HizFlow dashboard with lead counts, speed-to-lead figures, a lead flow chart by tier and a funnel from received to saved in the CRM')"/></div>
        </div>

        <div class="feature flip fsec" id="crm">
            <div class="copy pv-reveal">
                <p class="label">{{ __('Built-in CRM') }} <span class="mark mark-available">{{ __('Available') }}</span></p>
                <h2>{{ __('Enquiries land in a CRM that is already built in') }}</h2>
                <p class="lede">{{ __('An enquiry becomes a contact, a company and a deal inside your workspace, once, with no duplicates. No outside CRM is needed.') }}</p>
                <ul class="checks">
                    <li><b>{{ __('Totals per stage') }}.</b> {{ __('Deal count and value for each stage, summed per currency and never converted.') }}</li>
                    <li><b>{{ __('Move a deal') }}.</b> {{ __('A menu on every card moves it. Won and Lost close the deal, and moving it back reopens it; each move leaves a note.') }}</li>
                    <li><b>{{ __('Weighted value') }}.</b> {{ __('Each open stage multiplies its value by a win probability that you set under Pipeline settings.') }}</li>
                </ul>
            </div>
            <div class="media pv-reveal"><x-site.frame image="deals" :bar="__('Pipeline')" :alt="__('The HizFlow deals board with columns for New, Qualified, Proposal, Negotiation and Won, each showing its deal count, total value and weighted value, and cards with a stage menu')"/></div>
        </div>

        <ul class="cards four pv-reveal" style="margin-top:clamp(2.5rem,5vw,3.5rem)">
            <li><h3>{{ __('Records') }}</h3><p>{{ __('Contacts, companies and deals, with notes, calls, meetings and tasks that have due dates and show when overdue.') }}</p></li>
            <li><h3>{{ __('Pipeline') }}</h3><p>{{ __('A default pipeline per workspace. Admins rename, add, reorder and delete stages; a stage with deals cannot be deleted.') }}</p></li>
            <li><h3>{{ __('CSV') }}</h3><p>{{ __('Export contacts, and import them by email address: existing contacts are updated, new ones created, and any row that fails is reported by line number.') }}</p></li>
            <li><h3>{{ __('Still early') }}</h3><p>{{ __('Customer emails are logged through a workspace inbound address, not a two-way mailbox sync. The phone app installs from the browser; there is no app-store app yet.') }}</p></li>
        </ul>

        <div class="feature fsec" id="reports" style="margin-top:clamp(4.5rem,9vw,7.5rem)">
            <div class="copy pv-reveal">
                <p class="label">{{ __('Pipeline report') }} <span class="mark mark-available">{{ __('Available') }}</span></p>
                <h2>{{ __('Read the pipeline you have entered') }}</h2>
                <ul class="checks">
                    <li><b>{{ __('Weighted value') }}.</b> {{ __('A way to read the shape of the pipeline. The probabilities are your own estimates, so it is not a prediction.') }}</li>
                    <li><b>{{ __('Forecast by month') }}.</b> {{ __('Open deals grouped by the month they are expected to close; overdue and undated deals are kept apart.') }}</li>
                    <li><b>{{ __('Sources that convert') }}.</b> {{ __('Win rate and won value by the source on each deal\'s contact.') }}</li>
                    <li><b>{{ __('Owners and stalled deals') }}.</b> {{ __('Deals by owner, and open deals nobody has touched for 14 days.') }}</li>
                </ul>
                <p class="fine">{{ __('The figures shown are synthetic demo data.') }}</p>
            </div>
            <div class="media pv-reveal"><x-site.frame image="pipeline-report" :bar="__('Pipeline report')" :alt="__('The HizFlow pipeline report with open deals, weighted value, win rate, an open pipeline table by stage, a forecast by expected close month and which sources become won deals')"/></div>
        </div>

        <div class="feature flip fsec" id="automations">
            <div class="copy pv-reveal">
                <p class="label">{{ __('Automations') }} <span class="mark mark-available">{{ __('Available') }}</span></p>
                <h2>{{ __('Let the follow-up create itself') }}</h2>
                <p class="lede">{{ __('Rule-based: when an enquiry is saved, misses its deadline or a deal changes stage, create a task, add a note, assign an owner or move the deal.') }}</p>
                <ul class="checks">
                    <li><b>{{ __('Where they act') }}.</b> {{ __('Only inside your CRM.') }}</li>
                    <li><b>{{ __('Recorded') }}.</b> {{ __('Every run is recorded, once per event.') }}</li>
                    <li><b>{{ __('Loop-safe') }}.</b> {{ __('One automation cannot trigger another.') }}</li>
                    <li><b>{{ __('Limits') }}.</b> {{ __('Up to three conditions and three actions each.') }}</li>
                </ul>
            </div>
            <div class="media pv-reveal"><x-site.frame image="automations" :bar="__('Automations')" :alt="__('The HizFlow automations page with rules that create a task, add a note, assign an owner or move a deal when an event happens')"/></div>
        </div>
    </div>
</section>

<section class="section on-tint">
    <div class="wrap">
        <div class="sec-intro fsec" id="teams">
            <p class="label">{{ __('Teams and workspaces') }} <span class="mark mark-available">{{ __('Available') }}</span></p>
            <h2>{{ __('Separate customers, clear roles') }}</h2>
        </div>
        <ul class="cards four pv-reveal">
            <li><span class="ic"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="4" width="18" height="16" rx="2"/><path d="M3 10h18"/></svg></span><h3>{{ __('Workspaces') }}</h3><p>{{ __('Each customer\'s enquiries, owners, rules, sources and settings are separate. Isolation is enforced in the data layer and covered by automated tests.') }}</p></li>
            <li><span class="ic"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="9" cy="8" r="3.5"/><path d="M3 20a6 6 0 0 1 12 0M16 4.5a3.5 3.5 0 0 1 0 7M21 20a6 6 0 0 0-4-5.7"/></svg></span><h3>{{ __('Roles') }}</h3><p>{{ __('Owner, admin, manager, member and viewer. Viewers read; members work enquiries; admins and owners manage settings and people.') }}</p></li>
            <li><span class="ic"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 6h16v12H4zM4 7l8 6 8-6"/></svg></span><h3>{{ __('Invitations') }}</h3><p>{{ __('Links work for seven days and only for the invited, verified email address.') }}</p></li>
            <li><span class="ic"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M8 6h12M8 12h12M8 18h12M4 6h.01M4 12h.01M4 18h.01"/></svg></span><h3>{{ __('Audit log') }}</h3><p>{{ __('Sign-ins, invitations, role changes and removals, with who and when.') }}</p></li>
        </ul>

        <div class="feature-article fsec pv-reveal" id="billing" style="margin-top:clamp(3rem,6vw,4.5rem);background:#fff;border:1px solid var(--line)">
            <div>
                <p class="label">{{ __('Plans and limits') }} <span class="mark mark-available">{{ __('Available') }}</span></p>
                <h2 style="margin-top:0.875rem">{{ __('Limits the system enforces') }}</h2>
            </div>
            <div>
                <p class="muted">{{ __('Team members, enquiry sources, contacts, automations and enquiries per month are limited by plan in the backend, and a limit never fails silently: you get a message, a skipped row with its reason, or a clear error to the sender. There is no online payment yet.') }}</p>
                <a class="hz-link" href="{{ route('site.pricing') }}">{{ __('See pricing') }}</a>
            </div>
        </div>
    </div>
</section>

@include('site.partials.closing')
@endsection
