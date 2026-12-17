<?php

namespace Tests\Feature;

use App\Models\Lead;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Str;
use Illuminate\Testing\TestResponse;
use Tests\Support\SetsUpHizFlow;
use Tests\TestCase;

/** The lead page tells people they can write by email or WhatsApp from inside the app, and only offers what is really possible. */
class LeadWriteHereTest extends TestCase
{
    use RefreshDatabase, SetsUpHizFlow;

    private function lead(array $o = []): Lead
    {
        return Lead::create($o + ['uuid' => (string) Str::uuid(), 'lead_source_id' => $this->source()->id, 'first_name' => 'Emma', 'email' => 'p@x.example', 'email_normalized' => 'p@x.example',
            'phone' => '+14155550123', 'phone_e164' => '+14155550123', 'consent' => true, 'score' => 1, 'tier' => 'warm', 'status' => 'synced', 'received_at' => now(), 'sla_status' => 'pending']);
    }

    private function page(Lead $lead, ?User $as = null): TestResponse
    {
        return $this->actingAs($as ?? User::factory()->agent()->create())->get('/leads/'.$lead->uuid.'/focus')->assertOk();
    }

    public function test_a_lead_that_can_be_emailed_and_messaged_shows_both_links_to_the_right_places(): void
    {
        $lead = $this->lead();
        $this->page($lead)->assertSee('id="tab-email"', false)->assertSee('id="tab-whatsapp"', false)->assertSee('Open the WhatsApp conversation')
            ->assertSee(route('leads.email', $lead), false)->assertSee(route('leads.show', $lead->uuid).'#conversation', false);
    }

    public function test_only_what_is_possible_is_offered(): void
    {
        $this->page($this->lead(['phone' => null, 'phone_e164' => null, 'email' => 'a@x.example', 'email_normalized' => 'a@x.example']))->assertSee('id="tab-email"', false)->assertDontSee('id="tab-whatsapp"', false);
        $this->page($this->lead(['email' => null, 'email_normalized' => null]))->assertDontSee('id="tab-email"', false)->assertSee('id="tab-whatsapp"', false);
        $this->page($this->lead(['email' => 'b@x.example', 'email_normalized' => 'b@x.example', 'consent' => false]))->assertDontSee('id="tab-email"', false);
        $this->page($this->lead(['email' => 'c@x.example', 'email_normalized' => 'c@x.example', 'erased_at' => now()]))->assertDontSee('id="tab-email"', false);
        $this->page($this->lead(['email' => 'd@x.example', 'email_normalized' => 'd@x.example', 'status' => 'spam']))->assertDontSee('id="tab-email"', false);
    }

    public function test_viewers_do_not_see_it_and_a_missing_first_name_reads_naturally(): void
    {
        $lead = $this->lead(['first_name' => null, 'email' => 'e@x.example', 'email_normalized' => 'e@x.example']);
        $this->page($lead, User::factory()->viewer()->create())->assertDontSee('id="tab-note"', false);
        $this->page($lead)->assertSee('id="tab-note"', false);
    }

    public function test_html_in_the_name_is_shown_as_text(): void
    {
        $html = $this->page($this->lead(['first_name' => '<script>alert(1)</script>']))->getContent();
        $this->assertStringNotContainsString('<script>alert(1)</script>', $html);
    }
}
