<?php

namespace Tests\Feature;

use App\Models\Lead;
use App\Models\LeadParty;
use App\Models\User;
use App\Services\Privacy\PersonData;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Support\SetsUpHizFlow;
use Tests\TestCase;

/** Letting agents: tenant, landlord and contractor kept on one enquiry, with the property address. */
class LeadPartiesTest extends TestCase
{
    use RefreshDatabase, SetsUpHizFlow;

    private function lead(): Lead
    {
        $this->seedScoring();
        $this->owner('Sam Turner');
        $this->webhook($this->source(), $this->goodLead())->assertCreated();

        return Lead::latest('id')->first();
    }

    public function test_people_are_added_shown_and_removed(): void
    {
        $lead = $this->lead();
        $u = User::factory()->admin()->create();

        $this->actingAs($u)->post(route('leads.parties.store', $lead->uuid), ['role' => 'landlord', 'name' => 'Priya Shah', 'email' => 'Priya@Example.com', 'note' => 'Approves jobs over £200'])
            ->assertRedirect()->assertSessionHas('status');
        $this->actingAs($u)->post(route('leads.parties.store', $lead->uuid), ['role' => 'contractor', 'name' => 'Fix-It Plumbing', 'phone' => '+44 7700 900123'])->assertRedirect();
        $this->actingAs($u)->post(route('leads.property', $lead->uuid), ['property_address' => '  14  Elm Road, Leeds LS6 2AB ', 'enquirer_role' => 'tenant'])->assertSessionHas('status');

        $lead->refresh();
        $this->assertSame('14 Elm Road, Leeds LS6 2AB', $lead->property_address);
        $this->assertSame('tenant', $lead->enquirer_role);
        $this->assertSame(['landlord', 'contractor'], $lead->parties->pluck('role')->all());
        $this->assertSame('priya@example.com', $lead->parties->first()->email);

        $page = $this->actingAs($u)->get(route('leads.focus', $lead->uuid))->assertOk();
        $page->assertSee('People on this job')->assertSee('Priya Shah')->assertSee('tel:+447700900123', false)->assertSee('14 Elm Road, Leeds LS6 2AB');
        $this->actingAs($u)->get(route('leads.show', $lead->uuid))->assertOk()->assertSee('Fix-It Plumbing');

        $party = $lead->parties->first();
        $this->actingAs($u)->delete(route('leads.parties.destroy', [$lead->uuid, $party->uuid]))->assertSessionHas('status');
        $this->assertSame(1, LeadParty::count());
        $this->assertTrue($lead->events()->where('type', 'party_removed')->exists());
    }

    public function test_bad_input_shows_errors_under_each_field(): void
    {
        $lead = $this->lead();
        $u = User::factory()->admin()->create();

        $this->actingAs($u)->post(route('leads.parties.store', $lead->uuid), ['role' => 'boss', 'name' => 'A', 'email' => 'not-an-email', 'phone' => 'abc'])
            ->assertSessionHasErrors(['role', 'name', 'email', 'phone'], null, 'party');
        $this->actingAs($u)->post(route('leads.parties.store', $lead->uuid), ['role' => 'tenant', 'name' => 'Tom <b>'])->assertSessionHasErrors(['name'], null, 'party');
        $this->actingAs($u)->post(route('leads.parties.store', $lead->uuid), ['role' => 'tenant', 'name' => 'Tom Reed'])
            ->assertSessionHasErrors(['phone'], null, 'party');   // a way to reach them is needed
        $this->actingAs($u)->post(route('leads.property', $lead->uuid), ['property_address' => str_repeat('a', 201)])->assertSessionHasErrors(['property_address'], null, 'property');
        $this->assertSame(0, LeadParty::count());

        $this->actingAs($u)->from(route('leads.focus', $lead->uuid))->followingRedirects()
            ->post(route('leads.parties.store', $lead->uuid), ['role' => 'tenant', 'name' => 'Tom Reed', 'email' => 'nope'])
            ->assertSee('Enter a valid email address, like name@example.com.')->assertSee('aria-invalid="true"', false);
    }

    public function test_viewers_cannot_change_and_parties_stay_in_their_workspace(): void
    {
        $lead = $this->lead();
        $viewer = User::factory()->viewer()->create();
        $this->actingAs($viewer)->post(route('leads.parties.store', $lead->uuid), ['role' => 'tenant', 'name' => 'Tom Reed', 'phone' => '07700900123'])->assertForbidden();
        $this->assertSame(0, LeadParty::count());
    }

    public function test_erasing_the_person_removes_the_people_on_their_job(): void
    {
        $lead = $this->lead();
        $u = User::factory()->admin()->create();
        $this->actingAs($u)->post(route('leads.parties.store', $lead->uuid), ['role' => 'landlord', 'name' => 'Priya Shah', 'phone' => '07700 900456']);
        $this->actingAs($u)->post(route('leads.property', $lead->uuid), ['property_address' => '14 Elm Road', 'enquirer_role' => 'landlord']);

        $svc = app(PersonData::class);
        $id = $svc->parse($lead->email);
        $found = $svc->find($id);
        $this->assertSame(1, $found['counts']['parties']);
        $this->assertSame('Priya Shah', $svc->export($id, $found)['people_on_the_job'][0]['name']);
        $this->assertSame('14 Elm Road', $svc->export($id, $found)['leads'][0]['property_address']);
        $svc->erase($id, $found, $u);

        $this->assertSame(0, LeadParty::count());
        $this->assertNull($lead->fresh()->property_address);
        $this->assertNull($lead->fresh()->enquirer_role);
    }
}
