@extends('layouts.site')
@section('title', $meta['title'])
@section('description', $meta['description'])

@section('content')
@include('site.partials.page-hero', [
    'label' => __('Platform'),
    'title' => __('One path for every enquiry, with the working shown'),
    'lede' => __('HizFlow sits between where enquiries come from and where your team works. It captures each one, scores it, gives it an owner and a deadline, and keeps the whole story on one record.'),
    'motion' => 'activity',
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
            <li><a href="#more">{{ __('Also included') }}</a></li><li><a href="#teams">{{ __('Teams and workspaces') }}</a></li>
            <li><a href="#billing">{{ __('Plans and limits') }}</a></li>
        </ul>
    </div>
</nav>

<section class="section">
    <div class="wrap">
        <div class="feature fsec" id="intake">
            <div class="copy pv-reveal">
                <p class="label">{{ __('Intake') }}</p>
                <h2>{{ __('Only your own forms can create enquiries') }}</h2>
                <p class="lede">{{ __('Each source has its own endpoint and secret. A request must carry a signature over its body and a fresh timestamp, so a leaked address cannot be used to plant or replay enquiries.') }}</p>
                <p>{{ __('Repeats are recognised by an external id and answered “already received”. The same person arriving twice is linked, not doubled, and throwaway domains and spam phrases are held for review.') }}</p>
                <a class="hz-link" href="{{ route('site.integrations') }}">{{ __('Where enquiries can come from') }}</a>
            </div>
            <div class="media pv-reveal">@include('site.partials.motion.sources')</div>
        </div>

        <div class="feature flip fsec" id="scoring">
            <div class="copy pv-reveal">
                <p class="label">{{ __('Scoring') }}</p>
                <h2>{{ __('A score a salesperson can argue with') }}</h2>
                <ul class="checks">
                    <li><b>{{ __('Rules with points') }}.</b> {{ __('Company email, senior title, named company, valid phone, buying words and priority markets add points. Personal and disposable emails subtract them.') }}</li>
                    <li><b>{{ __('A tier with thresholds') }}.</b> {{ __('Hot from 70, warm from 35. Spam signals override the tier.') }}</li>
                    <li><b>{{ __('The breakdown on every enquiry') }}.</b> {{ __('Each rule that fired, with the value it matched, stays attached to the enquiry.') }}</li>
                </ul>
                <p class="fine">{{ __('A rule-based reader also pulls team size, timing and intent from the message. You can also connect an AI provider with your own key to read messages and suggest replies.') }}</p>
            </div>
            <div class="media pv-reveal">@include('site.partials.motion.scoring')</div>
        </div>

        <div class="feature fsec" id="routing">
            <div class="copy pv-reveal">
                <p class="label">{{ __('Routing and the clock') }}</p>
                <h2>{{ __('An owner, a deadline, and a record of misses') }}</h2>
                <ul class="checks">
                    <li><b>{{ __('Routed by region, segment and capacity') }}.</b> {{ __('Owners declare where and what they cover and how many enquiries a day they can take. The reason for the choice is kept on the enquiry.') }}</li>
                    <li><b>{{ __('Deadlines per tier') }}.</b> {{ __('Minutes allowed for first contact, with a shorter fast track for strong buying intent and a second window after a reassignment.') }}</li>
                    <li><b>{{ __('Areas') }}.</b> {{ __('Give each person the postcode areas they cover, and give an area a shorter deadline. The postcode comes from the form, or from a UK postcode in the message.') }}</li>
                    <li><b>{{ __('Emergencies') }}.</b> {{ __('Words you choose, like “burst pipe” or “locked out”, give an enquiry a shorter deadline that runs day and night, send it to the on-duty person first and tell the manager.') }}</li>
                    <li><b>{{ __('Working hours') }}.</b> {{ __('Optionally count only the minutes the office is open, so the team is measured fairly.') }}</li>
                </ul>
                <p class="fine">{{ __('An automatic instant reply never stops the clock; only a recorded human contact does.') }}</p>
            </div>
            <div class="media pv-reveal">@include('site.partials.motion.sla')</div>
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
                <li><span class="tt">1</span><span><b>{{ __('Missed once') }}</b><span class="d">{{ __('Reassigned to the next best owner when one has capacity, and the managers you chose are alerted by email or Slack when those are connected, otherwise in the outbox.') }}</span></span></li>
                <li class="late"><span class="tt">2</span><span><b>{{ __('Missed again') }}</b><span class="d">{{ __('A second alert goes the same way, and both misses stay on the enquiry.') }}</span></span></li>
                <li><span class="tt">3</span><span><b>{{ __('A late contact still counts') }}</b><span class="d">{{ __('The reply is recorded, and the miss stays on the record for reports.') }}</span></span></li>
            </ol>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <div class="feature fsec" id="visibility">
            <div class="copy pv-reveal">
                <p class="label">{{ __('Dashboard') }}</p>
                <h2>{{ __('See where enquiries wait') }}</h2>
                <ul class="checks">
                    <li><b>{{ __('Speed to lead') }}.</b> {{ __('Median time to first contact and the share answered within the deadline.') }}</li>
                    <li><b>{{ __('Morning list') }}.</b> {{ __('Each person gets one short email each morning with the enquiries still waiting for them, follow-ups due and today’s visits.') }}</li>
                    <li><b>{{ __('Source watch') }}.</b> {{ __('A source that goes quiet for longer than usual, starts refusing enquiries, or whose website form disappears from its page is flagged, and the admins are emailed.') }}</li>
                    <li><b>{{ __('Needs attention') }}.</b> {{ __('Enquiries that failed to sync, are retrying or are held, in one count.') }}</li>
                    <li><b>{{ __('The funnel') }}.</b> {{ __('Received, qualified, routed and saved in the CRM, so a drop is visible where it happens.') }}</li>
                </ul>
            </div>
            <div class="media pv-reveal">@include('site.partials.motion.dashboard')</div>
        </div>

        <div class="feature flip fsec" id="crm">
            <div class="copy pv-reveal">
                <p class="label">{{ __('Built-in CRM') }}</p>
                <h2>{{ __('Enquiries land in a CRM that is already built in') }}</h2>
                <p class="lede">{{ __('An enquiry becomes a contact, a company and a deal inside your workspace, once, with no duplicates. No outside CRM is needed.') }}</p>
                <ul class="checks">
                    <li><b>{{ __('Totals per stage') }}.</b> {{ __('Deal count and value for each stage, summed per currency and never converted.') }}</li>
                    <li><b>{{ __('Move a deal') }}.</b> {{ __('A menu on every card moves it. Won and Lost close the deal, and moving it back reopens it; each move leaves a note.') }}</li>
                    <li><b>{{ __('Weighted value') }}.</b> {{ __('Each open stage multiplies its value by a win probability that you set under Pipeline settings.') }}</li>
                </ul>
            </div>
            <div class="media pv-reveal">@include('site.partials.motion.pipeline')</div>
        </div>

        <ul class="cards four pv-reveal" style="margin-top:clamp(2.5rem,5vw,3.5rem)">
            <li><h3>{{ __('Records') }}</h3><p>{{ __('Contacts, companies and deals, with notes, calls, meetings and tasks that have due dates and show when overdue.') }}</p></li>
            <li><h3>{{ __('Pipeline') }}</h3><p>{{ __('A default pipeline per workspace. Admins rename, add, reorder and delete stages; a stage with deals cannot be deleted.') }}</p></li>
            <li><h3>{{ __('CSV') }}</h3><p>{{ __('Export contacts, and import them by email address: existing contacts are updated, new ones created, and any row that fails is reported by line number.') }}</p></li>
            <li><h3>{{ __('On your phone') }}</h3><p>{{ __('HizFlow installs on your phone from the browser, with alerts, so the person on call can answer from the van or the front desk.') }}</p></li>
        </ul>

        <div class="feature fsec" id="reports" style="margin-top:clamp(4.5rem,9vw,7.5rem)">
            <div class="copy pv-reveal">
                <p class="label">{{ __('Pipeline report') }}</p>
                <h2>{{ __('Read the pipeline you have entered') }}</h2>
                <ul class="checks">
                    <li><b>{{ __('Weighted value') }}.</b> {{ __('A way to read the shape of the pipeline. The probabilities are your own estimates, so it is not a prediction.') }}</li>
                    <li><b>{{ __('Forecast by month') }}.</b> {{ __('Open deals grouped by the month they are expected to close; overdue and undated deals are kept apart.') }}</li>
                    <li><b>{{ __('Sources that convert') }}.</b> {{ __('Win rate and won value by the source on each deal\'s contact.') }}</li>
                    <li><b>{{ __('Owners and stalled deals') }}.</b> {{ __('Deals by owner, and open deals nobody has touched for 14 days.') }}</li>
                </ul>
            </div>
            <div class="media pv-reveal">@include('site.partials.motion.forecast')</div>
        </div>

        <div class="feature flip fsec" id="automations">
            <div class="copy pv-reveal">
                <p class="label">{{ __('Automations') }}</p>
                <h2>{{ __('Let the follow-up create itself') }}</h2>
                <p class="lede">{{ __('Rule-based: when an enquiry is saved, misses its deadline or a deal changes stage, create a task, add a note, assign an owner or move the deal.') }}</p>
                <ul class="checks">
                    <li><b>{{ __('Where they act') }}.</b> {{ __('Only inside your CRM.') }}</li>
                    <li><b>{{ __('Recorded') }}.</b> {{ __('Every run is recorded, once per event.') }}</li>
                    <li><b>{{ __('Loop-safe') }}.</b> {{ __('One automation cannot trigger another.') }}</li>
                    <li><b>{{ __('Limits') }}.</b> {{ __('Up to three conditions and three actions each.') }}</li>
                </ul>
            </div>
            <div class="media pv-reveal">@include('site.partials.motion.automations')</div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <div class="sec-intro fsec" id="more">
            <p class="label">{{ __('Also included') }}</p>
            <h2>{{ __('The rest of the daily work') }}</h2>
            <p class="muted">{{ __('Each of these is in the app today. Some need a connection first, such as Zoom Phone, Slack or WhatsApp, and a few depend on the plan.') }}</p>
        </div>
        <ul class="cards pv-reveal">
            <li><h3>{{ __('Inbox') }}</h3><p>{{ __('Email and WhatsApp replies land next to the lead they belong to. Messages from unknown senders wait until someone matches them.') }}</p></li>
            <li><h3>{{ __('Calls') }}</h3><p>{{ __('Zoom Phone calls are logged on the lead, with the recording, the transcript and an optional AI summary.') }}</p></li>
            <li><h3>{{ __('Call reviews') }}</h3><p>{{ __('Managers score calls against a scorecard and leave notes the caller can read.') }}</p></li>
            <li><h3>{{ __('Meetings') }}</h3><p>{{ __('Plan a meeting on a lead, move it or cancel it, and record what came of it.') }}</p></li>
            <li><h3>{{ __('Booking page') }}</h3><p>{{ __('A public page where a customer picks a free time. The meeting lands on the right lead.') }}</p></li>
            <li><h3>{{ __('Calendar feed') }}</h3><p>{{ __('Each person gets a private calendar address that shows their meetings in Google Calendar, Outlook or Apple Calendar.') }}</p></li>
            <li><h3>{{ __('Saved replies') }}</h3><p>{{ __('Write a reply once and reuse it. Placeholders fill in the lead\'s name and details.') }}</p></li>
            <li><h3>{{ __('Tags and saved views') }}</h3><p>{{ __('Tag leads, filter the list, and save a filter as a view your team can open in one click.') }}</p></li>
            <li><h3>{{ __('Custom fields') }}</h3><p>{{ __('Add your own fields, such as job type or postcode. They appear on every lead.') }}</p></li>
            <li><h3>{{ __('Files') }}</h3><p>{{ __('Attach quotes, photos and plans to a lead: up to 10 MB per file.') }}</p></li>
            <li><h3>{{ __('Bulk reassign and close') }}</h3><p>{{ __('Tick several leads and give them to someone else, or close them, in one step.') }}</p></li>
            <li><h3>{{ __('CSV import') }}</h3><p>{{ __('Map the columns, review the rows that will be skipped and why, then import.') }}</p></li>
            <li><h3>{{ __('Trash and undo') }}</h3><p>{{ __('Deleted contacts, companies and deals stay in the trash for 30 days. A merge of two leads can be undone.') }}</p></li>
            <li><h3>{{ __('Alerts') }}</h3><p>{{ __('Email, Slack or WhatsApp alerts when a lead arrives or a deadline is missed.') }}</p></li>
            <li><h3>{{ __('Works beside your CRM') }}</h3><p>{{ __('Keep HubSpot or Pipedrive, or send each lead to a webhook. HizFlow copies the lead there and shows what was sent.') }}</p></li>
            <li><h3>{{ __('Customer reviews') }}</h3><p>{{ __('Ask a won customer for a review with your saved review link.') }}</p></li>
            <li><h3>{{ __('Two-step sign-in') }}</h3><p>{{ __('Protect each account with an authenticator app and one-time recovery codes.') }}</p></li>
            <li><h3>{{ __('API tokens') }}</h3><p>{{ __('Read and write leads, contacts and deals from your own tools, with a token per tool.') }}</p></li>
            <li><h3>{{ __('Privacy tools') }}</h3><p>{{ __('Find everything held about one person, download it, or erase it.') }}</p></li>
            <li><h3>{{ __('Eight languages') }}</h3><p>{{ __('English, German, French, Spanish, Estonian, Urdu, Arabic and Hindi, including right-to-left layout.') }}</p></li>
        </ul>
    </div>
</section>

<section class="section on-tint">
    <div class="wrap">
        <div class="sec-intro fsec" id="teams">
            <p class="label">{{ __('Teams and workspaces') }}</p>
            <h2>{{ __('Your own workspace, clear roles') }}</h2>
        </div>
        <ul class="cards four pv-reveal">
            <li><span class="ic"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="4" width="18" height="16" rx="2"/><path d="M3 10h18"/></svg></span><h3>{{ __('Workspaces') }}</h3><p>{{ __('Each customer\'s enquiries, owners, rules, sources and settings are separate. Isolation is enforced in the data layer and covered by automated tests.') }}</p></li>
            <li><span class="ic"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="9" cy="8" r="3.5"/><path d="M3 20a6 6 0 0 1 12 0M16 4.5a3.5 3.5 0 0 1 0 7M21 20a6 6 0 0 0-4-5.7"/></svg></span><h3>{{ __('Roles') }}</h3><p>{{ __('Owner, admin, manager, member and viewer. Viewers read; members work enquiries; admins and owners manage settings and people.') }}</p></li>
            <li><span class="ic"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 6h16v12H4zM4 7l8 6 8-6"/></svg></span><h3>{{ __('Invitations') }}</h3><p>{{ __('Links work for seven days and only for the invited, verified email address.') }}</p></li>
            <li><span class="ic"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M8 6h12M8 12h12M8 18h12M4 6h.01M4 12h.01M4 18h.01"/></svg></span><h3>{{ __('Audit log') }}</h3><p>{{ __('Sign-ins, invitations, role changes and removals, with who and when.') }}</p></li>
        </ul>

        <div class="feature-article fsec pv-reveal" id="billing" style="margin-top:clamp(3rem,6vw,4.5rem);background:var(--card-on-tint, #fff);border:1px solid var(--line)">
            <div>
                <p class="label">{{ __('Plans and limits') }}</p>
                <h2 style="margin-top:0.875rem">{{ __('Limits the system enforces') }}</h2>
            </div>
            <div>
                <p class="muted">{{ __('Each plan sets how many people, enquiry sources, contacts, automations and enquiries a month a workspace can have. Usage is always visible on the Billing page, and a limit never fails silently: you get a message, a skipped row with its reason, or a clear error to the sender.') }}</p>
                <a class="hz-link" href="{{ route('site.pricing') }}">{{ __('See pricing') }}</a>
            </div>
        </div>
    </div>
</section>

@include('site.partials.closing')
@endsection
