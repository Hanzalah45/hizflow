<?php

/*
 * Plans and what each one allows. Limits are enforced by the backend (App\Services\Billing\Entitlements), not by hiding buttons.
 * A limit of null means unlimited. Prices are the published list prices in pounds (GBP), with the euro price shown on the website.
 * A plan is bought online once a payment provider is connected (HIZFLOW_BILLING_PROVIDER=stripe and the price ids are set); until then
 * the in-app upgrade sends a request and the plan is switched on by the HizFlow team.
 */
return [
    // none (default: online purchase unavailable). A real provider is added by implementing App\Services\Billing\BillingProvider.
    'provider' => env('HIZFLOW_BILLING_PROVIDER', 'none'),
    'currency' => ['code' => 'GBP', 'symbol' => '£', 'eur_symbol' => '€'],

    // Stripe (only used when the provider above is "stripe"). The operator's keys and price ids come from the server environment, never the repository.
    'stripe' => [
        'secret' => env('STRIPE_SECRET'),
        'webhook_secret' => env('STRIPE_WEBHOOK_SECRET'),
        'prices' => ['starter' => env('STRIPE_PRICE_STARTER'), 'growth' => env('STRIPE_PRICE_GROWTH')],
        // The yearly prices (created in Stripe as yearly recurring prices). Without one, that plan cannot be bought yearly online.
        'prices_annual' => ['starter' => env('STRIPE_PRICE_STARTER_ANNUAL'), 'growth' => env('STRIPE_PRICE_GROWTH_ANNUAL')],
        'api' => env('STRIPE_API_URL', 'https://api.stripe.com/v1'),
    ],

    'plans' => [
        'trial' => [
            'name' => 'Free trial', 'purchasable' => false, 'draft' => false,
            'features' => ['custom_roles' => true, 'whatsapp_alerts' => true],   // a trial shows everything, so a customer can judge it
            'limits' => ['members' => 5, 'leads_per_month' => 500, 'sources' => 3, 'contacts' => 2000, 'automations' => 3],
        ],
        'starter' => [
            'name' => 'Starter', 'purchasable' => false, 'draft' => false,
            'price' => ['month' => 39, 'year' => 390], 'price_eur' => ['month' => 45, 'year' => 450],   // must match the Stripe prices
            'features' => ['custom_roles' => false, 'whatsapp_alerts' => false],
            'limits' => ['members' => 5, 'leads_per_month' => 1000, 'sources' => 5, 'contacts' => 10000, 'automations' => 10],
        ],
        'growth' => [
            'name' => 'Growth', 'purchasable' => false, 'draft' => false,
            'price' => ['month' => 99, 'year' => 990], 'price_eur' => ['month' => 115, 'year' => 1150],
            'features' => ['custom_roles' => true, 'whatsapp_alerts' => true],
            'limits' => ['members' => 25, 'leads_per_month' => 10000, 'sources' => 20, 'contacts' => 100000, 'automations' => 50],
        ],
        // The company running HizFlow for itself, and the public demo: no limits.
        'internal' => ['name' => 'Internal', 'purchasable' => false, 'draft' => false, 'features' => ['custom_roles' => true, 'whatsapp_alerts' => true], 'limits' => ['members' => null, 'leads_per_month' => null, 'sources' => null, 'contacts' => null, 'automations' => null]],
        'demo' => ['name' => 'Public demo', 'purchasable' => false, 'draft' => false, 'features' => ['custom_roles' => true, 'whatsapp_alerts' => true], 'limits' => ['members' => null, 'leads_per_month' => null, 'sources' => null, 'contacts' => null, 'automations' => null]],
        // A paid period or trial that ended: everything stays visible, nothing can be changed.
        'expired' => ['name' => 'Expired', 'purchasable' => false, 'draft' => false, 'read_only' => true, 'limits' => ['members' => 0, 'leads_per_month' => 0, 'sources' => 0, 'contacts' => 0, 'automations' => 0]],
    ],

    // Features a plan can include. A plan without an entry for a feature does not include it.
    'feature_labels' => [
        'custom_roles' => 'Custom roles',
        'whatsapp_alerts' => 'WhatsApp alerts to your team',
    ],

    'limit_labels' => [
        'members' => 'Team members (including pending invitations)',
        'leads_per_month' => 'Leads received this month',
        'sources' => 'Lead sources',
        'contacts' => 'Contacts in the CRM',
        'automations' => 'Automations',
    ],
];
