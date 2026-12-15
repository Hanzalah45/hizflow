<?php

namespace Tests\Feature;

use App\Models\FollowUp;
use App\Models\Lead;
use App\Models\Meeting;
use App\Models\OutboxMessage;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Tests\Support\SetsUpHizFlow;
use Tests\TestCase;

/** The morning list: one email per person with waiting enquiries, follow-ups due and today's meetings; never empty, never twice. */
class MorningDigestTest extends TestCase
{
    use RefreshDatabase, SetsUpHizFlow;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seedScoring();
        User::factory()->admin()->create();   // a workspace with members, like a real one
    }

    protected function tearDown(): void
    {
        Carbon::setTestNow();
        parent::tearDown();
    }

    public function test_each_person_gets_one_list_with_what_needs_them_today(): void
    {
        Carbon::setTestNow('2026-12-16 06:30:00');   // UTC workspace: before the morning window
        $sam = $this->owner('Sam Turner');
        $dan = $this->owner('Dan Cole', capacity: 0);   // nothing for Dan
        $this->webhook($this->source(), $this->goodLead(['message' => 'Burst pipe in the kitchen']))->assertCreated();
        $lead = Lead::latest('id')->first();
        $this->assertSame($sam->id, $lead->owner_id);
        FollowUp::forceCreate(['uuid' => (string) \Illuminate\Support\Str::uuid(), 'lead_id' => $lead->id, 'owner_id' => $sam->id, 'kind' => 'call', 'due_at' => '2026-12-15 15:00:00', 'status' => 'open']);
        Meeting::forceCreate(['uuid' => (string) \Illuminate\Support\Str::uuid(), 'lead_id' => $lead->id, 'owner_id' => $sam->id, 'title' => 'Boiler visit', 'starts_at' => '2026-12-16 14:00:00', 'ends_at' => '2026-12-16 15:00:00', 'status' => 'scheduled']);

        $this->artisan('leads:morning-digest')->assertSuccessful();
        $this->assertSame(0, OutboxMessage::where('kind', 'digest')->count(), 'not before 07:00');

        Carbon::setTestNow('2026-12-16 07:30:00');
        $this->artisan('leads:morning-digest')->assertSuccessful();
        $this->artisan('leads:morning-digest')->assertSuccessful();
        $mails = OutboxMessage::where('kind', 'digest')->get();
        $this->assertCount(1, $mails, 'one for Sam, none for Dan, and never twice a day');
        $m = $mails->first();
        $this->assertSame($sam->email, $m->recipient);
        $this->assertSame('Your morning list: 1 waiting (1 overdue), 1 follow-up, 1 meeting', $m->subject);
        $this->assertStringContainsString('[EMERGENCY]', $m->body);
        $this->assertStringContainsString('late since', $m->body);
        $this->assertStringContainsString('Boiler visit', $m->body);
    }

    public function test_admins_can_switch_it_off(): void
    {
        Carbon::setTestNow('2026-12-16 08:00:00');
        $this->owner('Sam Turner');
        $this->webhook($this->source(), $this->goodLead())->assertCreated();
        Setting::put('digest.enabled', '0');

        $this->artisan('leads:morning-digest')->assertSuccessful();
        $this->assertSame(0, OutboxMessage::where('kind', 'digest')->count());
    }
}
