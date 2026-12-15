<?php

namespace Tests\Feature;

use App\Mail\NotificationEmail;
use App\Models\Lead;
use App\Models\LeadSource;
use App\Models\Owner;
use App\Models\User;
use App\Models\Workspace;
use App\Services\Leads\LeadPipeline;
use App\Support\CurrentWorkspace;
use App\Support\HumanEvent;
use App\Support\ReservedAddress;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\URL;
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

    public function test_real_leads_never_go_to_sample_owners_and_old_ones_are_moved_back(): void
    {
        $user = User::factory()->create(['name' => 'Simran']);
        $input = ['name' => 'Simran Salon', 'country' => 'PK', 'timezone' => 'Asia/Karachi', 'business_type' => 'agency', 'team_size' => '2-5', 'primary_use_case' => 'lead_routing', 'sample_data' => '1'];
        $this->actingAs($user)->post('/onboarding', $input);
        $workspace = Workspace::firstOrFail();
        $run = fn (callable $f) => app(CurrentWorkspace::class)->runAs($workspace, $f);

        $real = $run(function () {
            $source = LeadSource::firstOrFail();
            foreach (range(1, 6) as $i) {
                app(LeadPipeline::class)->ingest($source, ['name' => "Real Person {$i}", 'email' => "real{$i}@clinic.co.uk", 'message' => 'Need a quote', 'consent' => true], "real-{$i}");
            }

            return Lead::where('external_id', 'like', 'real-%')->with('owner')->get();
        });
        $this->assertTrue($real->every(fn (Lead $l) => $l->owner && ! str_ends_with($l->owner->email, '@sample.hizflow.example')), 'no real lead goes to a sample owner');

        // An old lead that a sample owner got before the fix moves to the real person.
        $run(function () {
            $sampleOwner = Owner::where('email', 'like', '%@sample.hizflow.example')->firstOrFail();
            Lead::where('external_id', 'real-1')->update(['owner_id' => $sampleOwner->id]);
        });
        $migration = require database_path('migrations/2026_12_21_000002_move_real_work_off_sample_owners.php');
        $migration->down();   // the test database already ran it once; run it again on the new data
        $migration->up();
        $owner = $run(fn () => Lead::where('external_id', 'real-1')->firstOrFail()->owner);
        $this->assertSame('Simran', $owner->name);

        // And it can be undone exactly.
        $migration->down();
        $this->assertStringEndsWith('@sample.hizflow.example', $run(fn () => Lead::where('external_id', 'real-1')->firstOrFail()->owner->email));
        $migration->up();
    }

    public function test_history_line_for_a_move_reads_once_with_one_full_stop(): void
    {
        $this->assertSame('Moved from Sample: Mia Clarke to Areeb Malik by Areeb Malik.', HumanEvent::text('Reassigned from Sample: Mia Clarke to Areeb Malik by Areeb Malik.'));
    }

    public function test_after_verifying_the_email_a_person_without_a_workspace_goes_to_create_one(): void
    {
        $user = User::factory()->unverified()->create();
        $url = URL::temporarySignedRoute('verification.verify', now()->addHour(), ['id' => $user->id, 'hash' => sha1($user->email)]);
        $this->actingAs($user)->get($url)->assertRedirect(route('onboarding.create'));
    }

    public function test_a_one_reminder_chase_shows_one_date(): void
    {
        $this->assertStringContainsString('(:on)', json_decode(file_get_contents(base_path('lang/_source.json')), true)[':name planned a chase: 1 :kind reminder (:on).']);
    }
}
