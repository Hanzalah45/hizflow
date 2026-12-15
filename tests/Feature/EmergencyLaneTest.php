<?php

namespace Tests\Feature;

use App\Models\Lead;
use App\Models\OutboxMessage;
use App\Models\Setting;
use App\Models\User;
use App\Services\Engage\SlaService;
use App\Services\Leads\EmergencyDetector;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Tests\Support\SetsUpHizFlow;
use Tests\TestCase;

/** Emergency fast lane: words in the message shorten the deadline, run the clock around the clock, pick the on-duty person and tell the manager. */
class EmergencyLaneTest extends TestCase
{
    use RefreshDatabase, SetsUpHizFlow;

    protected function setUp(): void
    {
        parent::setUp();
        Carbon::setTestNow('2026-12-19 23:10:00');   // a Saturday night
        $this->seedScoring();
    }

    protected function tearDown(): void
    {
        Carbon::setTestNow();
        parent::tearDown();
    }

    private function lead(array $override = []): Lead
    {
        $this->webhook($this->source(), $this->goodLead($override))->assertCreated();

        return Lead::latest('id')->firstOrFail();
    }

    private function form(array $extra = []): array
    {
        return $extra + ['minutes_hot' => 5, 'minutes_warm' => 30, 'minutes_cold' => 240, 'fast_track_minutes' => 5, 'second_level_minutes' => 15,
            'manager_email' => 'boss@acme.example', 'hours_start' => '09:00', 'hours_end' => '18:00', 'hours_timezone' => 'UTC', 'brand' => 'Acme'];
    }

    public function test_the_detector_matches_whole_words_and_prefers_the_longest_phrase(): void
    {
        $d = app(EmergencyDetector::class);

        $this->assertSame('burst pipe', $d->detect('Help, we have a BURST   pipe in the kitchen'));
        $this->assertSame('locked out', $d->detect("I'm locked out of my flat"));
        $this->assertNull($d->detect('We are bursting with ideas for a new bathroom'));
        $this->assertNull($d->detect('Quote for a new kitchen please'));
        $this->assertNull($d->detect(null));
        $this->assertNull($d->detect('No heating problem, just a quote for a new boiler'));
        $this->assertNull($d->detect('It is not a burst pipe, only a slow drain'));
        $this->assertSame('no heating', $d->detect('We have had no heating since last night'));

        Setting::put('emergency.enabled', '0');
        $this->assertNull($d->detect('burst pipe'));
    }

    public function test_an_emergency_goes_to_the_on_duty_person_with_the_short_round_the_clock_deadline(): void
    {
        $this->owner('Sam Turner');
        $onDuty = $this->owner('Ola Night', capacity: 1);
        Setting::put('emergency.on_duty_owner_id', (string) $onDuty->id);
        Setting::put('emergency.minutes', '3');
        Setting::put('sla.hours.enabled', '1');   // business hours on (Mon-Fri 9-18): an emergency must still be timed around the clock

        $lead = $this->lead(['message' => 'Water everywhere, burst pipe under the sink!']);

        $this->assertTrue($lead->emergency);
        $this->assertSame('burst pipe', $lead->emergency_reason);
        $this->assertSame($onDuty->id, $lead->owner_id);
        $this->assertSame(3, app(SlaService::class)->minutesFor($lead));
        $this->assertSame('2026-12-19 23:13:00', $lead->first_response_due_at->format('Y-m-d H:i:s'));

        $mails = OutboxMessage::where('lead_id', $lead->id)->where('channel', 'email')->get();
        $this->assertSame(1, $mails->where('recipient', $onDuty->email)->count(), 'the on-duty person gets one email, not two');
        $this->assertStringStartsWith('Emergency enquiry', $mails->firstWhere('recipient', $onDuty->email)->subject);
        $this->assertTrue($mails->contains(fn ($m) => $m->recipient !== $onDuty->email && str_starts_with($m->subject, 'Emergency enquiry')), 'the manager is told');

        // Nobody answers: the escalation alerts say "Emergency" first.
        Carbon::setTestNow('2026-12-19 23:14:00');
        $before = (int) OutboxMessage::max('id');
        app(SlaService::class)->checkDue();
        $escalated = OutboxMessage::where('lead_id', $lead->id)->where('id', '>', $before)->get();
        $this->assertNotEmpty($escalated);
        $this->assertTrue($escalated->every(fn ($m) => str_starts_with($m->subject, 'Emergency')), $escalated->pluck('subject')->implode(' | '));
    }

    public function test_a_paused_on_duty_person_is_skipped_and_an_ordinary_enquiry_is_untouched(): void
    {
        $sam = $this->owner('Sam Turner');
        $paused = $this->owner('Ola Night', active: false);
        Setting::put('emergency.on_duty_owner_id', (string) $paused->id);

        $urgent = $this->lead(['message' => 'Gas leak in the hallway, please come now']);
        $this->assertTrue($urgent->emergency);
        $this->assertSame($sam->id, $urgent->owner_id);

        $normal = $this->lead(['message' => 'Could you quote for a new boiler next month?', 'email' => 'someone.else@example.test', 'phone' => '+44 20 7946 0001']);
        $this->assertFalse($normal->emergency);
        $this->assertNull($normal->emergency_reason);
    }

    public function test_admins_save_the_emergency_settings_and_bad_input_is_refused_under_the_field(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)->put('/response-sla', $this->form(['emergency_enabled' => '1', 'emergency_minutes' => '7', 'emergency_words' => "Burst Pipe\n\n no   heating \nlocked out"]))
            ->assertRedirect('/response-sla');
        $this->assertSame("burst pipe\nno heating\nlocked out", Setting::get('emergency.words'));
        $this->assertSame('7', Setting::get('emergency.minutes'));
        $this->actingAs($admin)->get('/response-sla')->assertOk()->assertSee('Emergencies')->assertSee('no heating');

        $this->actingAs($admin)->put('/response-sla', $this->form(['emergency_enabled' => '1', 'emergency_minutes' => '7', 'emergency_words' => '<script>']))->assertSessionHasErrors('emergency_words');
        $this->actingAs($admin)->put('/response-sla', $this->form(['emergency_enabled' => '1', 'emergency_minutes' => '0', 'emergency_words' => 'leak']))->assertSessionHasErrors('emergency_minutes');
        $this->actingAs($admin)->put('/response-sla', $this->form(['emergency_enabled' => '1', 'emergency_minutes' => '5', 'emergency_words' => '']))->assertSessionHasErrors('emergency_words');
        $this->actingAs($admin)->put('/response-sla', $this->form(['emergency_minutes' => '5', 'on_duty_owner_id' => '999999', 'emergency_words' => 'leak']))->assertSessionHasErrors('on_duty_owner_id');

        // Two mistakes at once are both shown, each under its own field.
        $this->actingAs($admin)->put('/response-sla', $this->form(['emergency_enabled' => '1', 'emergency_minutes' => '0', 'emergency_words' => '<script>']))->assertSessionHasErrors(['emergency_minutes', 'emergency_words']);

        // A client that does not send the emergency fields leaves them alone.
        $this->actingAs($admin)->put('/response-sla', $this->form())->assertRedirect('/response-sla');
        $this->assertSame('7', Setting::get('emergency.minutes'));
    }

    public function test_the_lead_list_and_lead_page_show_the_emergency_badge(): void
    {
        $this->owner('Sam Turner');
        $admin = User::factory()->admin()->create();
        $lead = $this->lead(['message' => 'Locked out of the house with the kids']);

        $this->actingAs($admin)->get('/leads/list')->assertOk()->assertSee('Emergency');
        $this->actingAs($admin)->get('/leads/'.$lead->uuid)->assertOk()->assertSee('Emergency · “locked out”', false);
    }
}
