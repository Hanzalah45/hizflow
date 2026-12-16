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
            <h1>{{ \App\Site\LegalFacts::final() ? __('Data processing terms') : __('Data processing terms (draft)') }}</h1>
            <p class="muted" style="margin-top:0.75rem">{{ __('Last updated: :date', ['date' => \Illuminate\Support\Carbon::parse(config('site.legal_updated'))->translatedFormat('j F Y')]) }}</p>
        </div>
    </div>
</header>
<div class="wrap">
    <div class="legal-wrap">
        <nav aria-label="{{ __('On this page') }}"><ul class="legal-nav"><li class="h">{{ __('On this page') }}</li><li><a href="#part-1">{{ __('1. What we process, and for what') }}</a></li><li><a href="#part-2">{{ __('2. Our promises') }}</a></li><li><a href="#part-3">{{ __('3. Other companies we use (sub-processors)') }}</a></li><li><a href="#part-4">{{ __('4. Security measures') }}</a></li><li><a href="#part-5">{{ __('5. Helping you with people\'s rights') }}</a></li><li><a href="#part-6">{{ __('6. Personal data breaches') }}</a></li><li><a href="#part-7">{{ __('7. International transfers') }}</a></li><li><a href="#part-8">{{ __('8. Return and deletion') }}</a></li><li><a href="#part-9">{{ __('9. Proof and audits') }}</a></li><li><a href="#part-10">{{ __('10. Your side') }}</a></li><li><a href="#part-11">{{ __('11. Liability, law and order of terms') }}</a></li><li><a href="#part-12">{{ __('12. Contact') }}</a></li></ul></nav>
        <section class="legal-text"><div class="wrap prose">
        <p><a href="{{ route('site.dpa.download') }}">{{ __('Download these terms') }}</a> · <a href="{{ route('site.subprocessors') }}">{{ __('Sub-processors') }}</a></p>
        <p>{!! __('These terms apply when :entity, an individual trading as :product and based in Pakistan (“we”, the processor), handles personal data for a business that uses :product (“you”, the controller) and form part of our', ['entity' => $L('entity'), 'product' => $product]) !!} <a href="{{ route('site.terms') }}">{{ __('terms of service') }}</a>{{ __('. They cover the personal data of the people who contact you, book with you, or are otherwise in your workspace. Where the law you are under uses other words (for example “business” and “service provider”), they mean the same roles.') }}</p>

        <h2 id="part-1">{{ __('1. What we process, and for what') }}</h2>
        <p><strong>{{ __('Purpose:') }}</strong> {!! __('providing :product to you: receiving enquiries, storing and showing them, timing and reminding replies, sending the messages and booking emails you or your team ask for, reporting, and copying data to the tools you connect.', ['product' => $product]) !!} <strong>{{ __('People:') }}</strong> {{ __('your customers, prospects, bookers and contacts, and your own team.') }} <strong>{{ __('Data:') }}</strong> {{ __('what you or your channels put in, as described in our') }} <a href="{{ route('site.privacy') }}">{{ __('privacy policy') }}</a>. <strong>{{ __('Duration:') }}</strong> {{ __('while your workspace exists, then as in section 8.') }}</p>

        <h2 id="part-2">{{ __('2. Our promises') }}</h2>
        <ul>
            <li>{{ __('We process the data only on your documented instructions, which are these terms and what you do in the product. If we believe an instruction breaks the law, we say so.') }}</li>
            <li>{{ __('People at our company who can reach the data are bound to confidentiality and have access only when needed to run or support the service.') }}</li>
            <li>{{ __('We do not sell the data, use it for advertising, or combine it with other customers\' data.') }}</li>
            <li>{{ __('We apply the security measures in section 4.') }}</li>
        </ul>

        <h2 id="part-3">{{ __('3. Other companies we use (sub-processors)') }}</h2>
        <p>{{ __('You agree that we may use the providers listed in our') }} <a href="{{ route('site.privacy') }}">{{ __('privacy policy') }}</a>{!! __(': hosting (:hosting, data stored in :hosting_country), website and app protection (Cloudflare, Inc., USA), email sending (:mail_provider), and, only when they apply to you, a payment provider. Services you connect yourself (WhatsApp, Zoom, Slack, HubSpot, Pipedrive, a web address, a calendar) are your own providers, not ours. We bind each sub-processor to terms no weaker than these, stay responsible for them, and tell you by email at least 30 days before adding or replacing one, so you may object. If you object for a good reason and we cannot resolve it, you may end the agreement without penalty.', ['hosting' => $L('hosting'), 'hosting_country' => $L('hosting_country'), 'mail_provider' => $L('mail_provider')]) !!}</p>

        <h2 id="part-4">{{ __('4. Security measures') }}</h2>
        <ul>
            <li>{{ __('Every business\'s data is separated from every other\'s, and inside a business access follows roles and visibility rules.') }}</li>
            <li>{{ __('Encryption in transit (HTTPS). Passwords hashed. Keys and tokens for outside tools encrypted at rest. Backups encrypted.') }}</li>
            <li>{{ __('Optional two-factor sign-in, sign-in throttling, and an audit log of changes with who made them.') }}</li>
            <li>{{ __('Public links (booking cancellation, calendar feeds) are secret, rate-limited and revocable. Outside addresses we call for you are checked so they cannot reach private networks.') }}</li>
            <li>{{ __('Continuous encrypted database backups with point-in-time recovery for the last 3 days, health checks and alerts to us when something fails.') }}</li>
            <li>{{ __('Software dependencies are checked for known vulnerabilities before each release.') }}</li>
        </ul>

        <h2 id="part-5">{{ __('5. Helping you with people\'s rights') }}</h2>
        <p>{!! __(':product lets you find, export and erase everything held about one person, undo a deletion within 30 days, and record who agreed to be contacted. If a person writes to us directly, we pass the request to you and do not answer it ourselves unless the law requires. We help you with impact assessments and consultations with authorities, within reason and on request.', ['product' => $product]) !!}</p>

        <h2 id="part-6">{{ __('6. Personal data breaches') }}</h2>
        <p>{{ __('If we become aware of a breach that affects your data, we tell you without undue delay, and at the latest within 72 hours, saying what happened, what data and how many people are affected as far as we know, what we have done and what we advise you to do. We send more details as we learn them, so you can meet your own duty to notify.') }}</p>

        <h2 id="part-7">{{ __('7. International transfers') }}</h2>
        <p>{!! __('The data is stored in :hosting_country. We run the service from Pakistan, which has no adequacy decision, and may reach the data from there for support, maintenance and security. For that, and for any other transfer we make out of the UK or the EEA, the EU standard contractual clauses (Commission Decision 2021/914, module 2, controller to processor) and, for UK data, the UK International Data Transfer Addendum to them, are part of these terms. The details in section 1 fill in their annexes, section 4 lists the security measures, and the laws of Ireland apply to the clauses. Our providers in the USA rely on the EU-US Data Privacy Framework, its UK extension or standard contractual clauses.', ['hosting_country' => $L('hosting_country')]) !!}</p>

        <h2 id="part-8">{{ __('8. Return and deletion') }}</h2>
        <p>{{ __('You can export your data yourself at any time. When the agreement ends we keep the data for 30 days so you can export it (or delete sooner if you ask in writing), then delete it. Copies in encrypted backups expire as they age, within about 7 days after that. We keep what the law requires us to keep, such as invoices, and nothing else.') }}</p>

        <h2 id="part-9">{{ __('9. Proof and audits') }}</h2>
        <p>{{ __('On request, and not more than once a year unless a breach has happened or an authority requires it, we give you the information needed to show we follow these terms, and we allow a reasonable review by you or an auditor you appoint, under confidentiality, during working hours, at your cost.') }}</p>

        <h2 id="part-10">{{ __('10. Your side') }}</h2>
        <p>{{ __('You promise that you have the right to give us the data and to have us process it as described, that people have been told what they must be told, and that you have a lawful basis, and consent where required, for contacting them. You remain responsible for your instructions and for what your team does in the workspace.') }}</p>

        <h2 id="part-11">{{ __('11. Liability, law and order of terms') }}</h2>
        <p>{!! __('The limits in our terms of service apply to these terms. If these terms and the terms of service differ about personal data, these terms win. :law', ['law' => $L('law')]) !!}</p>

        <h2 id="part-12">{{ __('12. Contact') }}</h2>
        <p>{!! __('Data protection questions and requests: :email.', ['email' => $L('email')]) !!}</p>
    
        </div></section>
    </div>
</div>
@endsection
