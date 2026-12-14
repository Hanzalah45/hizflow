<?php

namespace Tests\Feature;

use App\Models\FollowUp;
use App\Models\Lead;
use App\Services\Leads\NextAction;
use Tests\TestCase;

/** The "Next" line on an enquiry: plain rules over the enquiry's own data, nothing predicted. */
class NextActionTest extends TestCase
{
    private function lead(array $attrs = []): Lead
    {
        return (new Lead())->forceFill($attrs + ['status' => 'routed', 'owner_id' => 7, 'sla_status' => 'met', 'first_response_at' => now()->subHour()]);
    }

    private function followUp(string $due, string $kind = 'call'): FollowUp
    {
        return (new FollowUp())->forceFill(['kind' => $kind, 'due_at' => now()->modify($due), 'status' => 'open']);
    }

    public function test_an_enquiry_with_no_owner_is_asked_for_one_first(): void
    {
        $next = NextAction::for($this->lead(['owner_id' => null]), collect());
        $this->assertTrue($next['urgent']);
        $this->assertStringContainsString('owner', $next['text']);
    }

    public function test_a_missed_reply_deadline_is_urgent(): void
    {
        $next = NextAction::for($this->lead(['first_response_at' => null, 'sla_status' => 'breached', 'first_response_due_at' => now()->subMinutes(20)]), collect());
        $this->assertTrue($next['urgent']);
        $this->assertStringContainsString('Reply now', $next['text']);
    }

    public function test_a_reply_still_inside_its_deadline_is_not_urgent(): void
    {
        $next = NextAction::for($this->lead(['first_response_at' => null, 'sla_status' => 'pending', 'first_response_due_at' => now()->addMinutes(3)]), collect());
        $this->assertFalse($next['urgent']);
        $this->assertStringContainsString('before the deadline', $next['text']);
    }

    public function test_after_the_first_reply_the_next_follow_up_is_shown_and_an_overdue_one_is_urgent(): void
    {
        $soon = NextAction::for($this->lead(), collect([$this->followUp('+2 days', 'email'), $this->followUp('+1 day', 'call')]));
        $this->assertFalse($soon['urgent']);
        $this->assertStringContainsString('Call', $soon['text']);

        $late = NextAction::for($this->lead(), collect([$this->followUp('-3 hours', 'whatsapp')]));
        $this->assertTrue($late['urgent']);
        $this->assertStringContainsString('overdue', $late['text']);
    }

    public function test_an_answered_enquiry_with_nothing_scheduled_asks_for_a_follow_up(): void
    {
        $next = NextAction::for($this->lead(), collect());
        $this->assertFalse($next['urgent']);
        $this->assertStringContainsString('follow-up', $next['text']);
    }

    public function test_finished_enquiries_show_nothing(): void
    {
        $this->assertNull(NextAction::for($this->lead(['closed_at' => now()]), collect()));
        $this->assertNull(NextAction::for($this->lead(['status' => 'spam']), collect()));
        $this->assertNull(NextAction::for($this->lead(['status' => 'duplicate']), collect()));
        $this->assertNull(NextAction::for($this->lead(['erased_at' => now()]), collect()));
    }
}
