@extends('layouts.site')
@section('title', $meta['title'])
@section('description', $meta['description'])

@php
    $product = config('app.name');
    $L = fn (string $k) => \App\Site\LegalFacts::html($k);
@endphp

@section('content')
@include('site.partials.draft-banner')
<header class="article-head">
    <div class="wrap">
        <div class="inner">
            <p class="label">{{ __('Legal') }}</p>
            <h1>{{ \App\Site\LegalFacts::final() ? __('Privacy policy') : __('Privacy policy (draft)') }}</h1>
            <p class="muted" style="margin-top:0.75rem">{{ __('Last updated: :date', ['date' => \Illuminate\Support\Carbon::parse(config('site.legal_updated'))->translatedFormat('j F Y')]) }}</p>
        </div>
    </div>
</header>
<div class="wrap">
    <div class="legal-wrap">
        <nav aria-label="{{ __('On this page') }}"><ul class="legal-nav"><li class="h">{{ __('On this page') }}</li><li><a href="#part-1">{{ __('1. Two roles, and why they matter') }}</a></li><li><a href="#part-2">{{ __('2. What we handle') }}</a></li><li><a href="#part-3">{{ __('3. Our legal bases (UK and EU)') }}</a></li><li><a href="#part-4">{{ __('4. Who else sees the data (our service providers)') }}</a></li><li><a href="#part-5">{{ __('5. Where the data is stored, and transfers') }}</a></li><li><a href="#part-6">{{ __('6. How long we keep it') }}</a></li><li><a href="#part-7">{{ __('7. How we protect it') }}</a></li><li><a href="#part-8">{{ __('8. Your rights, and how to use them') }}</a></li><li><a href="#part-9">{{ __('9. Automated decisions') }}</a></li><li><a href="#part-10">{{ __('10. Changes') }}</a></li></ul></nav>
        <section class="legal-text"><div class="wrap prose">
        <p>{!! __('This policy explains what personal data :product handles, why, who sees it, how long it is kept and how to use your rights. It is run by :entity, an individual trading as :product and based in :address. Privacy questions and requests: :email.', ['product' => $product, 'entity' => $L('entity'), 'address' => $L('address'), 'email' => $L('email')]) !!}</p>

        <h2 id="part-1">{{ __('1. Two roles, and why they matter') }}</h2>
        <ul>
            <li><strong>{{ __('Our customers\' own customers.') }}</strong> {!! __(':product is a tool that a business uses to answer the people who contact it. For those people\'s data (names, contact details, messages, bookings), the', ['product' => $product]) !!} <strong>{{ __('business') }}</strong> {!! __('decides the purpose and we process it for them. If you contacted a business that uses :product, that business is who to ask first about your data; see section 8. Our', ['product' => $product]) !!} <a href="{{ route('site.dpa') }}">{{ __('data processing terms') }}</a> {{ __('set out what we promise to businesses.') }}</li>
            <li><strong>{{ __('Our own users and visitors.') }}</strong> {!! __('For the people who sign up for :product, use our website or write to us, we decide how the data is used, and this policy is our notice to you.', ['product' => $product]) !!}</li>
        </ul>

        <h2 id="part-2">{{ __('2. What we handle') }}</h2>
        <div class="table-wrap" tabindex="0">
        <table class="tbl">
            <thead><tr><th scope="col">{{ __('Whose data') }}</th><th scope="col">{{ __('What') }}</th><th scope="col">{{ __('Why') }}</th></tr></thead>
            <tbody>
                <tr><td>{{ __('People who use a workspace') }}</td><td>{{ __('Name, email address, a hashed password, role, optional two-factor details, sign-in and security events, and the actions recorded in the audit log (including IP address and time).') }}</td><td>{{ __('To run the account, keep it secure and show who did what.') }}</td></tr>
                <tr><td>{!! __('People who contact a business using :product', ['product' => $product]) !!}</td><td>{{ __('What the business\'s form or channel passes in: name, email, phone, company, message, source and the consent reported. Then what the business\'s team records: notes, calls, messages, meetings, tags, custom fields, deals. Phone numbers are stored in a standard form.') }}</td><td>{{ __('So the business can answer, follow up and keep a record. Rule-based scoring (visible and editable by the business) sorts enquiries; it makes no decision with legal or similar effect on a person.') }}</td></tr>
                <tr><td>{{ __('People who book on a business\'s booking page') }}</td><td>{{ __('Name, email, optional phone and note, the time chosen, and that they agreed to be contacted about the booking.') }}</td><td>{{ __('To make the booking, confirm it, remind them and let them cancel with a private link.') }}</td></tr>
                <tr><td>{{ __('People who write to us through our website') }}</td><td>{{ __('The details typed, the time they agreed to our use of them, and a keyed hash of the IP address (not the address itself) used only to spot abuse.') }}</td><td>{{ __('To reply, and to prevent abuse.') }}</td></tr>
                <tr><td>{{ __('Visitors to our website and app') }}</td><td>{{ __('Only the cookies needed to sign in and stay safe (see') }} <a href="{{ route('site.cookies') }}">{{ __('Cookies') }}</a>{{ __('). No advertising or analytics cookies, no tracking pixels. Servers keep ordinary technical logs.') }}</td><td>{{ __('To work securely.') }}</td></tr>
            </tbody>
        </table>
        </div>
        <p>{!! __('We do not knowingly handle data of children. :product is for businesses and is not offered to anyone under 18.', ['product' => $product]) !!}</p>

        <h2 id="part-3">{{ __('3. Our legal bases (UK and EU)') }}</h2>
        <p>{{ __('For our own users: performing our contract with you (running the account), our legitimate interest in keeping the service secure and preventing abuse, our legal obligations (for example tax records), and your consent where we ask for it (for example the contact form). For the data of a business\'s own customers: the business\'s own basis, such as its legitimate interest in replying to an enquiry, a contract, or the person\'s consent. We do not decide that for the business.') }}</p>

        <h2 id="part-4">{{ __('4. Who else sees the data (our service providers)') }}</h2>
        <p>{{ __('We do not sell personal data and do not use it for advertising. We share it only with the providers that run the service for us, under contracts that limit them to doing so, and with the outside tools a business chooses to connect.') }}</p>
        <div class="table-wrap" tabindex="0">
        <table class="tbl">
            <thead><tr><th scope="col">{{ __('Who') }}</th><th scope="col">{{ __('For what') }}</th><th scope="col">{{ __('When') }}</th></tr></thead>
            <tbody>
                <tr><td>{!! $L('hosting') !!}</td><td>{!! __('Hosting and storing the data. The company is in the USA; the data is stored in :hosting_country.', ['hosting_country' => $L('hosting_country')]) !!}</td><td>{{ __('Always.') }}</td></tr>
                <tr><td>{!! $L('mail_provider') !!}</td><td>{{ __('Sending emails: sign-up and security messages, alerts, and emails written by a business\'s team or sent for a booking.') }}</td><td>{{ __('Always.') }}</td></tr>
                <tr><td>Cloudflare, Inc. ({{ __('USA') }})</td><td>{{ __('Domain name, secure connection and protection against attacks for our website and app. It sees the traffic that passes through, such as IP addresses and the pages requested.') }}</td><td>{{ __('Always.') }}</td></tr>
                <tr><td>{{ __('A payment provider (for example Stripe)') }}</td><td>{{ __('Taking payment and issuing invoices. We do not see full card numbers.') }}</td><td>{{ __('Only once paid plans are switched on for you.') }}</td></tr>
                <tr><td>{{ __('WhatsApp Business (Meta), Zoom, Slack') }}</td><td>{{ __('Messages, calls or alerts, using the business\'s own account with that service.') }}</td><td>{{ __('Only if the business connects them.') }}</td></tr>
                <tr><td>{{ __('An AI reader (OpenAI or Anthropic)') }}</td><td>{{ __('Reading the text of an enquiry to suggest a category or a reply draft.') }}</td><td>{{ __('Off by default. If a workspace uses our AI account, the AI company is our sub-processor and we tell you first. If a business connects its own AI key, that company is the business\'s own provider. Drafts are never sent without a person pressing Send.') }}</td></tr>
                <tr><td>{{ __('A business\'s own tools: HubSpot, Pipedrive, a spreadsheet or web address, a calendar app') }}</td><td>{{ __('Receiving a copy of enquiries or meetings, using keys the business supplied.') }}</td><td>{{ __('Only if the business connects them. Once there, that tool\'s rules apply.') }}</td></tr>
            </tbody>
        </table>
        </div>
        <p>{{ __('We may also disclose data when the law requires it, or to protect people from serious harm; where allowed we tell the business first.') }}</p>

        <h2 id="part-5">{{ __('5. Where the data is stored, and transfers') }}</h2>
        <p>{!! __('The data is stored in :hosting_country. :product is run from Pakistan, which has no UK or EU adequacy decision, so when we reach the data from there to support or maintain the service, that is an international transfer. For it we use the EU standard contractual clauses and the UK addendum to them, which are part of our data processing terms. Some providers are companies in the USA (Render and Cloudflare) and rely on the EU-US Data Privacy Framework, its UK extension or standard contractual clauses. A tool a business connects itself follows that tool\'s own terms.', ['hosting_country' => $L('hosting_country'), 'product' => $product]) !!}</p>

        <h2 id="part-6">{{ __('6. How long we keep it') }}</h2>
        <ul>
            <li><strong>{{ __('While the workspace exists:') }}</strong> {{ __('enquiries and their history, contacts, meetings, messages and the audit log, so the business keeps its record.') }}</li>
            <li><strong>{{ __('When something is deleted:') }}</strong> {{ __('a contact, company or deal that a person deletes is held in a trash for 30 days so a mistake can be undone, then removed.') }}</li>
            <li><strong>{{ __('When a person asks to be erased:') }}</strong> {{ __('their personal details are removed from the enquiry and its messages, calls and notes, and what is held about them in custom fields. The enquiry stays in the business\'s reports as “Erased person” with no way back to who it was, so counts and response times remain true.') }}</li>
            <li><strong>{{ __('Technical logs:') }}</strong> {{ __('intake delivery logs 30 days; CRM and outside-tool sync logs 90 days; finished alert records 90 days.') }}</li>
            <li><strong>{{ __('After the account ends:') }}</strong> {{ __('30 days to export, then deleted. Encrypted backup copies expire within about 7 days after that.') }}</li>
            <li><strong>{{ __('Website messages:') }}</strong> {{ __('kept for 24 months after the message came in, then deleted.') }}</li>
        </ul>

        <h2 id="part-7">{{ __('7. How we protect it') }}</h2>
        <p>{{ __('Each business\'s data is kept apart from every other business\'s, and inside a business people see only what their role allows. Connections use HTTPS. Passwords are hashed. Keys and tokens for outside tools are stored encrypted and never shown again. Sign-in has optional two-factor protection. Changes are recorded in an audit log. The database is backed up continuously, encrypted, and can be restored to any point in the last 3 days. Public booking and calendar links are secret and revocable. If we confirm a breach that affects personal data, we tell the affected business without undue delay, and within 72 hours of confirming it. No system is perfectly secure.') }}</p>

        <h2 id="part-8">{{ __('8. Your rights, and how to use them') }}</h2>
        <ul>
            <li><strong>{!! __('If you contacted a business that uses :product:', ['product' => $product]) !!}</strong> {{ __('ask that business to see, correct, export or delete what it holds about you, or to stop contacting you. It has tools to do this in minutes. If you write to us, we pass your request to the business and tell you we did, unless the law says otherwise.') }}</li>
            <li><strong>{!! __('If you use or visited :product yourself:', ['product' => $product]) !!}</strong> {!! __('you may ask us for access, correction, a copy, deletion, restriction or to object to our use of your data, and to withdraw consent. Write to :email. We reply within 30 days (one month in the UK and EU).', ['email' => $L('email')]) !!}</li>
            <li>{{ __('You may complain to your data protection authority, for example the ICO in the UK, your national authority in the EU, your state attorney general in the USA, or the data protection authority where you live. We would like the chance to put it right first.') }}</li>
            <li><strong>{{ __('California and other US states:') }}</strong> {{ __('we do not sell personal information and do not share it for cross-context advertising. For businesses\' customer data we act as a service provider.') }}</li>
        </ul>

        <h2 id="part-9">{{ __('9. Automated decisions') }}</h2>
        <p>{{ __('Scoring and routing of enquiries follow rules that the business can see and change. They help order a list; a person makes every decision about whether and how to answer someone. We do not make decisions that have legal or similarly significant effects on anyone.') }}</p>

        <h2 id="part-10">{{ __('10. Changes') }}</h2>
        <p>{{ __('If we change this policy in a way that matters, we update the date above and tell workspace owners by email. Earlier versions are available on request.') }}</p>
    
        </div></section>
    </div>
</div>
@endsection
