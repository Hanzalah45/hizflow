<?php

/*
 * Content and facts shown on the public marketing website. Nothing here may claim more than the product does:
 * statuses are "available", "built" (written and tested against faked responses, not yet run on a live account) or "planned".
 */
return [
    'company' => env('SITE_COMPANY', 'HizFlow'),

    // Where contact and demo requests are emailed. Requests are always stored; leave empty to only store them.
    'contact_email' => env('SITE_CONTACT_EMAIL'),

    // The address shown to the public on Contact and About.
    'public_email' => env('SITE_PUBLIC_EMAIL', 'hello@hizflow.tech'),

    'legal_updated' => '2026-12-17',   // the date the legal pages last changed; shown on each of them

    // Facts only the owner can supply. Empty ones show as "to be confirmed" on the legal pages. Set SITE_LEGAL_FINAL=true only after a lawyer has reviewed the texts
    // and every fact below is filled in: until then the pages carry a draft banner.
    'legal' => [
        'entity' => env('SITE_LEGAL_ENTITY', 'Hanzalah Sohail'),
        'address' => env('SITE_LEGAL_ADDRESS', 'Karachi, Pakistan'),
        'email' => env('SITE_LEGAL_EMAIL'),
        'hosting' => env('SITE_HOSTING_PROVIDER', 'Render Services, Inc.'),
        'hosting_country' => env('SITE_HOSTING_COUNTRY', 'Germany (Frankfurt)'),
        'mail_provider' => env('SITE_MAIL_PROVIDER'),
        'law' => env('SITE_GOVERNING_LAW', 'These terms are governed by the laws of Pakistan. The courts of Karachi, Pakistan have exclusive jurisdiction over disputes arising from or relating to these terms, subject to any mandatory rights, protections or regulatory powers under UK or EU law that cannot legally be excluded.'),
        'price' => env('SITE_PLAN_PRICES', 'The current plans and prices are listed on our pricing page: Starter at GBP 39 a month or GBP 390 a year, and Growth at GBP 99 a month or GBP 990 a year, per workspace. Larger teams may agree a price with us in writing.'),
        'refund' => env('SITE_REFUND_RULE', 'Cancelling stops the next renewal; the plan stays on until the end of the period you have paid for. Payments for a period that has started are not refunded, except where the law requires it. If we end your plan without cause, or fail to provide the service and do not fix a material failure within a reasonable time after you tell us in writing, you receive a pro-rata refund for the unused part of the period.'),
        'final' => (bool) env('SITE_LEGAL_FINAL', false),
    ],

    // Companies that handle customer data on our behalf, shown on /subprocessors. Hosting and email come from the legal facts above; list the rest here.
    // Only list a provider that is actually switched on for the live service (a payment provider once billing is open, for example).
    // Each: name, purpose, data (what it sees), location (where it processes it).
    'subprocessors' => [],

    // null: indexable only when APP_ENV is production. Set SITE_INDEXABLE=false to keep a production-like copy out of search engines.
    'indexable' => env('SITE_INDEXABLE'),

    // The domain shown in the address bar of the animated hero demo. Change with SITE_APP_DOMAIN when the final domain is bought.
    'app_domain' => env('SITE_APP_DOMAIN', 'hizflow.com'),

    // Old domains whose web pages redirect to the APP_URL host, comma separated (for example "hizflow.com,www.hizflow.com").
    'redirect_hosts' => array_values(array_filter(array_map(fn ($h) => strtolower(trim($h)), explode(',', (string) env('SITE_REDIRECT_HOSTS', ''))))),

    // Real customers only. Both lists are empty on purpose: the sections appear on the home page by themselves once a real, approved entry is added.
    // Never add a logo or a quote that a real customer has not agreed to in writing, and never write one for them.
    //   customer_logos: ['name' => 'Acme Dental', 'logo' => 'images/customers/acme.svg', 'url' => 'https://acme.example']
    //   testimonials:   ['quote' => '...', 'name' => 'Dr Sara Williams', 'role' => 'Owner', 'business' => 'Acme Dental', 'approved' => true]
    'customer_logos' => [],
    'testimonials' => [],

    // status: available | built | planned
    // Review profiles. A platform shows on the site only once its link is set. Rating and count are typed in from the real
    // profile page (never estimated); leave them empty and only the link shows. Example: SITE_REVIEW_TRUSTPILOT_URL=https://...
    'reviews' => array_values(array_filter(array_map(fn ($p) => $p + [
        'url' => env('SITE_REVIEW_'.$p['key'].'_URL'),
        'rating' => env('SITE_REVIEW_'.$p['key'].'_RATING'),
        'count' => env('SITE_REVIEW_'.$p['key'].'_COUNT'),
    ], [
        ['key' => 'TRUSTPILOT', 'name' => 'Trustpilot'],
        ['key' => 'G2', 'name' => 'G2'],
        ['key' => 'CAPTERRA', 'name' => 'Capterra'],
        ['key' => 'GOOGLE', 'name' => 'Google'],
        ['key' => 'PRODUCTHUNT', 'name' => 'Product Hunt'],
    ]), fn ($p) => filled($p['url']))),

    'integrations' => [
        ['name' => 'Website forms', 'group' => 'Enquiries in', 'status' => 'available', 'note' => 'A ready-made form for your site, or send your own form to a signed address. Each source gets its own address and secret.'],
        ['name' => 'Meta lead ads', 'group' => 'Enquiries in', 'status' => 'available', 'note' => 'Facebook and Instagram lead ad forms arrive as enquiries the moment someone submits them.'],
        ['name' => 'Google lead ads', 'group' => 'Enquiries in', 'status' => 'available', 'note' => 'Lead form extensions from Google Ads arrive as enquiries with the campaign they came from.'],
        ['name' => 'WhatsApp Business', 'group' => 'Enquiries in', 'status' => 'available', 'note' => 'Connect your own WhatsApp Business number. New chats become enquiries, and replies are logged on the record.'],
        ['name' => 'Signed web requests', 'group' => 'Enquiries in', 'status' => 'available', 'note' => 'Any tool that can send a POST request. Requests are signed with HMAC-SHA256 and a timestamp, so nobody can fake an enquiry.'],
        ['name' => 'n8n', 'group' => 'Enquiries in', 'status' => 'available', 'note' => 'Ready-made example workflows to send enquiries from any app n8n connects to.'],
        ['name' => 'CSV import', 'group' => 'Enquiries in', 'status' => 'available', 'note' => 'Bring an existing spreadsheet. You see what will happen before anything is saved, and every skipped row has a reason.'],
        ['name' => 'Zapier and Make', 'group' => 'Enquiries in', 'status' => 'planned', 'note' => 'A dedicated app is on the way. Until then a webhook step that signs the request works.'],
        ['name' => 'HizFlow CRM', 'group' => 'CRM and calendar', 'status' => 'available', 'note' => 'Built in. Enquiries become contacts, companies and deals, with a pipeline board, tasks, notes and CSV export.'],
        ['name' => 'Calendar feed', 'group' => 'CRM and calendar', 'status' => 'available', 'note' => 'Each person gets a private calendar address for Google Calendar, Outlook or Apple Calendar, with their meetings and tasks.'],
        ['name' => 'Zoom Phone', 'group' => 'CRM and calendar', 'status' => 'available', 'note' => 'Connect your own Zoom Phone account. Calls are logged on the matching enquiry, and an answered call counts as first contact.'],
        ['name' => 'Email alerts', 'group' => 'Alerts', 'status' => 'available', 'note' => 'Owners and managers are emailed about new enquiries and missed deadlines.'],
        ['name' => 'Slack', 'group' => 'Alerts', 'status' => 'available', 'note' => 'A channel message for hot enquiries and missed deadlines, with a button to send a test message.'],
        ['name' => 'WhatsApp alerts', 'group' => 'Alerts', 'status' => 'available', 'note' => 'Alerts to your team on WhatsApp, on the Growth plan.'],
        ['name' => 'AI assistance', 'group' => 'Replies', 'status' => 'available', 'note' => 'Connect OpenAI or Anthropic with your own key to read messages and suggest reply wording. A person always sends the reply.'],
        ['name' => 'Google Sheets', 'group' => 'Alerts', 'status' => 'planned', 'note' => 'Send enquiries to a spreadsheet automatically.'],
    ],

    'resources' => [
        ['slug' => 'speed-to-lead', 'title' => 'What “speed to lead” means, and how to measure it', 'summary' => 'Why the first response matters, what to count, and a simple way to set a deadline your team can keep.', 'minutes' => 4, 'published' => '2026-10-29', 'modified' => '2026-10-29'],
        ['slug' => 'lead-scoring-basics', 'title' => 'Enquiry scoring without a data science team', 'summary' => 'A short set of rules you can explain to a salesperson, and how to check they work.', 'minutes' => 5, 'published' => '2026-10-29', 'modified' => '2026-10-29'],
        ['slug' => 'signing-webhooks', 'title' => 'Signing webhooks so nobody can fake an enquiry', 'summary' => 'Why a shared secret is not enough, and how a signature plus a timestamp stops replays.', 'minutes' => 4, 'published' => '2026-10-29', 'modified' => '2026-10-29'],
        ['slug' => 'lead-routing-methods', 'title' => 'Round robin, capacity or region: how to route enquiries', 'summary' => 'Three ways to decide who gets a new enquiry, what each one gets wrong, and how to combine them.', 'minutes' => 5, 'published' => '2026-10-29', 'modified' => '2026-10-29'],
        ['slug' => 'pipeline-report-basics', 'title' => 'Reading a pipeline report without fooling yourself', 'summary' => 'What weighted value, win rate and stalled deals can and cannot tell you, especially with few deals.', 'minutes' => 5, 'published' => '2026-10-29', 'modified' => '2026-10-29'],
    ],
];
