<?php

namespace Tests\Feature;

use App\Models\CallRecord;
use App\Models\Lead;
use App\Models\Meeting;
use App\Models\Message;
use App\Models\User;
use App\Services\Engage\SlaService;
use App\Services\Leads\LeadOutcomes;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Tests\Support\SetsUpHizFlow;
use Tests\TestCase;

/** Honest outcomes: automatic reply, a person's contact, the customer's answer and a booking are four separate steps. */
class LeadOutcomesTest extends TestCase
{
    use RefreshDatabase, SetsUpHizFlow;

    protected function setUp(): void
    {
        parent::setUp();
        Carbon::setTestNow('2026-12-16 10:00:00');
        $this->seedScoring();
        $this->owner('Sam Turner');
    }

    protected function tearDown(): void
    {
        Carbon::setTestNow();
        parent::tearDown();
    }

    private function lead(array $o = []): Lead
    {
        $this->webhook($this->source(), $this->goodLead($o))->assertCreated();

        $lead = Lead::latest('id')->firstOrFail();
        Message::where('lead_id', $lead->id)->delete();   // each test writes the messages it needs

        return $lead;
    }

    private function message(Lead $lead, string $direction, string $kind, string $at): void
    {
        Message::forceCreate(['lead_id' => $lead->id, 'channel' => 'whatsapp', 'direction' => $direction, 'kind' => $kind, 'status' => $direction === 'in' ? 'received' : 'sent', 'body' => 'x', 'created_at' => $at, 'updated_at' => $at]);
    }

    public function test_an_automatic_reply_alone_is_not_contact_and_not_an_answer(): void
    {
        $lead = $this->lead();
        $this->message($lead, 'out', 'auto', '2026-12-16 10:00:05');

        $s = app(LeadOutcomes::class)->forLead($lead->fresh());
        $this->assertNotNull($s['auto']);
        $this->assertNull($s['person']);
        $this->assertNull($s['answered']);
        $this->assertNull($s['booked']);
    }

    public function test_the_four_steps_are_dated_from_real_records(): void
    {
        $lead = $this->lead();
        $this->message($lead, 'in', 'inbound', '2026-12-16 09:59:00');   // the enquiry itself, before anything was sent: not an answer
        $this->message($lead, 'out', 'auto', '2026-12-16 10:00:05');
        Carbon::setTestNow('2026-12-16 10:07:00');
        app(SlaService::class)->markContacted($lead->fresh(), 'Sam', 'call');
        $this->message($lead, 'in', 'inbound', '2026-12-16 10:20:00');
        Meeting::forceCreate(['uuid' => (string) \Illuminate\Support\Str::uuid(), 'lead_id' => $lead->id, 'title' => 'Visit', 'starts_at' => '2026-12-18 11:00:00', 'ends_at' => '2026-12-18 12:00:00', 'status' => 'scheduled', 'created_at' => '2026-12-16 10:25:00', 'updated_at' => '2026-12-16 10:25:00']);

        $s = app(LeadOutcomes::class)->forLead($lead->fresh());
        $this->assertSame('10:00:05', $s['auto']->format('H:i:s'));
        $this->assertSame('10:07', $s['person']->format('H:i'));
        $this->assertSame('10:20', $s['answered']->format('H:i'));
        $this->assertSame('10:25', $s['booked']->format('H:i'));
    }

    public function test_a_call_marked_as_a_real_conversation_counts_as_an_answer_and_meeting_agreed_as_booked(): void
    {
        $lead = $this->lead();
        CallRecord::forceCreate(['uuid' => (string) \Illuminate\Support\Str::uuid(), 'provider_call_id' => 'c1', 'lead_id' => $lead->id, 'direction' => 'outbound', 'status' => 'connected', 'outcome' => 'meeting_booked', 'outcome_at' => '2026-12-16 10:30:00', 'started_at' => '2026-12-16 10:28:00']);
        $connectedOnly = $this->lead(['email' => 'c@example.test', 'phone' => '+44 20 7946 0123']);
        CallRecord::forceCreate(['uuid' => (string) \Illuminate\Support\Str::uuid(), 'provider_call_id' => 'c2', 'lead_id' => $connectedOnly->id, 'direction' => 'outbound', 'status' => 'connected', 'started_at' => '2026-12-16 10:28:00']);

        $both = app(LeadOutcomes::class)->forLeads(collect([$lead->fresh(), $connectedOnly->fresh()]));
        $this->assertNotNull($both[$lead->id]['answered']);
        $this->assertNotNull($both[$lead->id]['booked']);
        $this->assertNull($both[$connectedOnly->id]['answered'], 'a connected call with no outcome is not proof of a conversation');
    }

    public function test_the_monday_report_and_the_lead_page_show_the_steps(): void
    {
        $lead = $this->lead();
        $this->message($lead, 'out', 'auto', '2026-12-16 10:00:05');
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)->get(route('reports.leakage'))->assertOk()->assertSee('What happened next')->assertSee('Automatic reply sent')->assertSee('Customer answered');
        $this->actingAs($admin)->get('/leads/'.$lead->uuid)->assertOk()->assertSee('A person made contact')->assertSee('Visit or meeting booked');
    }
}
