<?php

namespace App\Site;

/**
 * The public pages: slug, view and search-engine text in one place, so navigation, sitemap and meta tags can never disagree.
 * Each entry: view, title (shown in the tab and results), description (about 150 characters), nav (header position or null).
 */
final class PageCatalog
{
    /** @return array<string,array{view:string,title:string,description:string,nav:?int,priority:string}> */
    public static function all(): array
    {
        return array_map(fn (array $p) => ['title' => __($p['title']), 'description' => __($p['description'])] + $p, self::raw());
    }

    /** @return array<string,array> the entries in English */
    public static function raw(): array
    {
        return [
            'platform' => ['view' => 'site.pages.platform', 'title' => 'Platform', 'description' => 'How HizFlow captures, scores, routes and times every enquiry: rules you can read, an owner and a reply deadline, escalation, a built-in CRM and reports.', 'nav' => 1, 'priority' => '0.9'],
            'solutions' => ['view' => 'site.pages.solutions', 'title' => 'Solutions', 'description' => 'How trades, clinics, salons and property teams use HizFlow, and what the person who replies, the manager and the person setting it up each get.', 'nav' => 2, 'priority' => '0.7'],
            'integrations' => ['view' => 'site.pages.integrations', 'title' => 'Integrations', 'description' => 'Connect website forms, Meta and Google lead ads, WhatsApp, Slack, Zoom Phone, n8n and your calendar to HizFlow, so every enquiry gets an owner and a deadline.', 'nav' => 3, 'priority' => '0.7'],
            'pricing' => ['view' => 'site.pages.pricing', 'title' => 'Pricing', 'description' => 'Plans priced per workspace, not per seat, from Starter to Growth and a custom plan for larger teams. Every plan starts with a 14-day free trial, no card needed.', 'nav' => 4, 'priority' => '0.8'],
            'security' => ['view' => 'site.pages.security', 'title' => 'Security', 'description' => 'How HizFlow keeps your data safe: separate workspaces, signed requests, encrypted secrets, two-factor sign-in, an audit log and hosting in Frankfurt.', 'nav' => 5, 'priority' => '0.7'],
            'about' => ['view' => 'site.pages.about', 'title' => 'About', 'description' => 'Why HizFlow exists, the five principles behind the product, and the founder who designs and builds it. Lead response software for service businesses.', 'nav' => null, 'priority' => '0.4'],
            'terms' => ['view' => 'site.pages.terms', 'title' => \App\Site\LegalFacts::final() ? 'Terms of service' : 'Terms of service (draft)', 'description' => 'Terms of service for '.config('app.name').': what the service does and does not do, trials and plans, your data, acceptable use, support, liability and how either side can end it.', 'nav' => null, 'priority' => '0.2'],
            'privacy' => ['view' => 'site.pages.privacy', 'title' => \App\Site\LegalFacts::final() ? 'Privacy policy' : 'Privacy policy (draft)', 'description' => 'Privacy policy for '.config('app.name').': what personal data we collect, why, who helps us process it, where it is stored, how long we keep it and your rights.', 'nav' => null, 'priority' => '0.2'],
            'dpa' => ['view' => 'site.pages.dpa', 'title' => \App\Site\LegalFacts::final() ? 'Data processing terms' : 'Data processing terms (draft)', 'description' => 'Data processing terms for '.config('app.name').': what the service does with the personal data of a business\'s own customers, and what it promises.', 'nav' => null, 'priority' => '0.2'],
            'subprocessors' => ['view' => 'site.pages.subprocessors', 'title' => 'Sub-processors', 'description' => 'The companies '.config('app.name').' uses to run the service, what each does with customers\' data, and where. Changes are announced 30 days ahead.', 'nav' => null, 'priority' => '0.2'],
            'cookies' => ['view' => 'site.pages.cookies', 'title' => 'Cookies', 'description' => 'HizFlow sets only the cookies it needs to keep you signed in and safe. No advertising, analytics or tracking cookies, so there is no cookie banner.', 'nav' => null, 'priority' => '0.2'],
        ];
    }

    public static function find(string $slug): ?array
    {
        return self::all()[$slug] ?? null;
    }

    /** @return array<string,array> pages that appear in the header, in order */
    public static function nav(): array
    {
        $pages = array_filter(self::all(), fn ($p) => $p['nav'] !== null);
        uasort($pages, fn ($a, $b) => $a['nav'] <=> $b['nav']);

        return $pages;
    }
}
