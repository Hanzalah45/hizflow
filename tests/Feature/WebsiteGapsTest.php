<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Tests\TestCase;

/** Website gaps from the QA brief of 17 Dec 2026: facts that match the product, the rest of the features, dates, contact email, plan clarity and phone icons. */
class WebsiteGapsTest extends TestCase
{
    use RefreshDatabase;

    public function test_the_platform_sample_score_matches_the_hot_threshold_and_lists_the_other_features(): void
    {
        $html = $this->get('/platform')->assertOk()->getContent();
        $this->assertStringContainsString('Hot from 70', $html);
        $this->assertStringContainsString('data-v="0,45,60,70,70">70<', $html);
        $this->assertStringNotContainsString('Negotiation', $html);
        foreach (['Saved replies', 'Tags and saved views', 'Trash and undo', 'Custom fields', 'Booking page', 'Calendar feed', 'Calls', 'Inbox', 'Meetings', 'Files', 'Bulk reassign and close', 'CSV import', 'API tokens', 'Privacy tools', 'Two-step sign-in', 'Eight languages'] as $feature) {
            $this->assertStringContainsString('<h3>'.e($feature).'</h3>', $html, $feature);
        }
    }

    public function test_legal_pages_show_the_last_updated_date(): void
    {
        $date = Carbon::parse(config('site.legal_updated'))->translatedFormat('j F Y');
        foreach (['/privacy', '/terms', '/dpa', '/cookies'] as $url) {
            $this->get($url)->assertOk()->assertSee('Last updated: '.$date);
        }
    }

    public function test_security_mentions_backups_and_contact_shows_the_public_email(): void
    {
        $this->get('/security')->assertOk()->assertSee('point-in-time recovery for the last 3 days');
        $this->get('/contact')->assertOk()->assertSee('mailto:hello@hizflow.tech', false);
        $this->get('/about')->assertOk()->assertSee('mailto:hello@hizflow.tech', false);
    }

    public function test_pricing_says_card_payment_is_not_on_yet_and_names_the_growth_only_features(): void
    {
        $html = $this->get('/pricing')->assertOk()->getContent();
        $this->assertStringContainsString('Card payment online is not switched on yet.', $html);
        $this->assertStringContainsString('WhatsApp alerts and custom roles', $html);
        $this->assertStringNotContainsString('with everything switched on', $html);
    }

    public function test_integrations_show_a_status_on_every_item_and_examples_are_labelled(): void
    {
        $html = $this->get('/integrations')->assertOk()->getContent();
        $this->assertSame(count(config('site.integrations')), substr_count($html, 'class="mark mark-'));
        $this->assertStringContainsString('Example data', $html);
        $this->assertStringContainsString('id="credentials"', $html);
        $this->get('/resources/signing-webhooks')->assertOk()->assertSee(route('site.integrations').'#credentials', false);
    }

    public function test_the_marketing_head_has_phone_icons_and_a_theme_colour(): void
    {
        $html = $this->get('/')->getContent();
        $this->assertStringContainsString('rel="apple-touch-icon"', $html);
        $this->assertStringContainsString('rel="manifest"', $html);
        $this->assertStringContainsString('name="theme-color"', $html);
        $this->assertFileExists(public_path('apple-touch-icon.png'));
    }

    public function test_the_home_page_reads_in_german_and_estonian(): void
    {
        foreach (['de', 'et'] as $code) {
            $html = $this->withCookie(config('locales.cookie'), $code)->get('/')->assertOk()->getContent();
            $this->assertStringContainsString(e(__('Every enquiry gets an owner and a deadline', [], $code)), $html, $code);
            $this->assertStringNotContainsString('>Every enquiry gets an owner and a deadline<', $html, $code);
        }
    }
}
