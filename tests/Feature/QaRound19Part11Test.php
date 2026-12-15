<?php

namespace Tests\Feature;

use App\Mail\NotificationEmail;
use App\Models\User;
use App\Support\ReservedAddress;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/** QA round 19 part 11: no mail to practice addresses, the alert email card, and the time zone that follows the country. */
class QaRound19Part11Test extends TestCase
{
    use RefreshDatabase;

    public function test_practice_addresses_are_recognised_and_real_ones_are_not(): void
    {
        $this->assertTrue(ReservedAddress::is('three@sample.hizflow.example'));
        $this->assertTrue(ReservedAddress::is('tom@becker.sample.example'));
        $this->assertFalse(ReservedAddress::is('jo@northway.co.uk'));
        $this->assertFalse(ReservedAddress::is('owner@clinic.example'));
        $this->assertFalse(ReservedAddress::is(null));
    }

    public function test_the_alert_email_is_a_card_with_a_details_table_and_one_button(): void
    {
        $uuid = '1b4e28ba-2fa1-11d2-883f-0016d3cca427';
        $body = "Water leaking under the sink. Jo Harris has it now.\n\nLead: Tom Becker\nPhone: +44 7700 900123\nEmail: tom@example.com\nOpen: ".rtrim(config('app.url'), '/').'/leads/'.$uuid;
        $html = (new NotificationEmail('Emergency: New lead: Tom Becker', $body, $uuid))->render();

        $this->assertStringContainsString('>Emergency</span>', $html);
        $this->assertStringContainsString('New lead: Tom Becker</h1>', $html);
        $this->assertStringContainsString('href="tel:+447700900123"', $html);
        $this->assertStringContainsString('href="mailto:tom@example.com"', $html);
        $this->assertStringNotContainsString('Open: ', $html, 'the raw link row is replaced by the button');
        $this->assertStringContainsString('Open the lead', $html);
    }

    public function test_choosing_a_country_offers_its_main_time_zone(): void
    {
        $this->actingAs(User::factory()->create())->get('/onboarding')->assertOk()
            ->assertSee('value="PK" data-tz="Asia/Karachi"', false)
            ->assertSee('value="US" data-tz="America/New_York"', false);
    }

    public function test_a_verified_person_without_a_workspace_is_sent_to_create_one(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user)->get('/today')->assertRedirect();
        $this->actingAs($user)->followingRedirects()->get('/today')->assertOk()->assertSee('name="timezone"', false);
    }
}
