<?php

namespace Tests\Feature;

use App\Http\Middleware\StripBidiControls;
use App\Models\Deal;
use App\Models\FollowUp;
use App\Models\Lead;
use App\Models\Pipeline;
use App\Models\User;
use App\Models\Workspace;
use App\Services\Leads\Import\LeadImportReader;
use App\Support\Money;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Tests\Support\SetsUpHizFlow;
use Tests\TestCase;

/** QA report rounds 1 to 4 (docs/qa/HizFlow-QA-Report.md): hidden direction characters, the duplicate warning, follow-up actions on the list, translations and the no-access page. */
class QaReportRounds1To4Test extends TestCase
{
    use RefreshDatabase, SetsUpHizFlow;

    private User $member;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seedScoring();
        $this->member = User::factory()->agent()->create(['name' => 'Mona Member']);
    }

    private function lead(string $first, array $extra = []): Lead
    {
        return Lead::create($extra + ['uuid' => (string) Str::uuid(), 'lead_source_id' => $this->source()->id, 'first_name' => $first, 'last_name' => 'Test', 'email' => strtolower($first).'@example.test',
            'score' => 50, 'tier' => 'warm', 'status' => 'synced', 'received_at' => now()]);
    }

    public function test_hidden_direction_characters_never_reach_a_saved_name(): void
    {
        $admin = User::factory()->admin()->create();
        $this->actingAs($admin)->post('/pipelines', ['name' => "Sales\u{202E}nepo llits"])->assertSessionHasNoErrors()->assertRedirect();
        $this->assertTrue(Pipeline::where('name', 'Salesnepo llits')->exists());
        $this->assertSame(0, Pipeline::where('name', 'like', "%\u{202E}%")->count());

        $this->actingAs($this->member)->post('/leads', ['name' => "Ann\u{2066}a\u{2069} Lee", 'email' => 'ann@lee.example', 'message' => "Hi \u{202B}there"])->assertRedirect();
        $lead = Lead::where('email', 'ann@lee.example')->firstOrFail();
        $this->assertSame('Anna Lee', $lead->fullName());
        $this->assertSame('Hi there', $lead->message);
    }

    public function test_passwords_are_left_exactly_as_typed(): void
    {
        $request = Request::create('/x', 'POST', ['name' => "A\u{202E}b", 'password' => "p\u{202E}w", 'new' => ['current_password' => "c\u{202E}d", 'note' => "n\u{2067}o"]]);
        (new StripBidiControls)->handle($request, fn () => new Response);
        $this->assertSame('Ab', $request->input('name'));
        $this->assertSame("p\u{202E}w", $request->input('password'));
        $this->assertSame("c\u{202E}d", $request->input('new.current_password'));
        $this->assertSame('no', $request->input('new.note'));
    }

    public function test_the_add_lead_form_warns_about_a_possible_duplicate_before_saving(): void
    {
        $first = $this->lead('Holly', ['email' => 'holly@davis.example', 'phone' => '+44 7700 900123', 'phone_e164' => '+447700900123', 'email_normalized' => 'holly@davis.example']);

        $page = $this->actingAs($this->member)->from('/leads/new')->followingRedirects()->post('/leads', ['name' => 'Holly D', 'email' => 'Holly@Davis.example']);
        $page->assertOk()->assertSee('This person may already be a lead.')->assertSee('Holly Test')->assertSee("/leads/{$first->uuid}/focus", false)->assertSee('Save it anyway');
        $this->assertSame(1, Lead::count());

        // The same person by phone only is caught too.
        $this->actingAs($this->member)->from('/leads/new')->post('/leads', ['name' => 'Someone', 'phone' => '+44 7700 900123'])->assertSessionHas('possibleDuplicates');
        $this->assertSame(1, Lead::count());

        // Saving anyway keeps the old behaviour: stored and linked to the earlier lead.
        $this->actingAs($this->member)->post('/leads', ['name' => 'Holly D', 'email' => 'holly@davis.example', 'save_duplicate' => '1'])->assertRedirect()->assertSessionHas('notice');
        $this->assertSame(Lead::STATUS_DUPLICATE, Lead::latest('id')->first()->status);

        // A different person is saved straight away, with no warning.
        $this->actingAs($this->member)->post('/leads', ['name' => 'New Person', 'email' => 'new@person.example'])->assertRedirect()->assertSessionMissing('possibleDuplicates');
    }

    public function test_follow_ups_can_be_moved_and_cancelled_from_the_list(): void
    {
        $lead = $this->lead('Emma');
        $f = FollowUp::create(['lead_id' => $lead->id, 'created_by' => $this->member->id, 'kind' => 'call', 'due_at' => now()->addDays(3), 'status' => 'open']);

        $list = $this->actingAs($this->member)->get('/follow-ups?tab=upcoming')->assertOk();
        $list->assertSee(route('followups.reschedule', $f), false)->assertSee(route('followups.cancel', $f), false)->assertSee('Move')->assertSee('Cancel follow-up');

        $this->actingAs($this->member)->from('/follow-ups?tab=upcoming')->post(route('followups.reschedule', $f), ['due_at' => now()->addDays(2)->format('Y-m-d\TH:i')])
            ->assertRedirect('/follow-ups?tab=upcoming');
        $this->assertSame(1, $f->refresh()->reschedules);

        $this->actingAs($this->member)->from('/follow-ups?tab=upcoming')->post(route('followups.cancel', $f))->assertRedirect('/follow-ups?tab=upcoming');
        $this->assertNotSame('open', $f->refresh()->status);
    }

    public function test_the_leads_list_filters_and_rows_are_translated(): void
    {
        $this->lead('Ali');
        $this->member->forceFill(['locale' => 'ur'])->save();
        $html = $this->actingAs($this->member)->get('/leads/list')->assertOk()->getContent();

        foreach (['Any status', 'Any score band', 'Any owner', 'Any source', 'Any time', 'Any reply status', 'Add lead', 'Export takes up to 500 leads.'] as $en) {
            $this->assertStringNotContainsString('>'.$en.'<', $html, "\"{$en}\" is still English");
        }
        $this->assertStringContainsString(__('Any status', [], 'ur'), $html);
        $this->assertStringContainsString('<bdi>1</bdi>', $html);   // numbers are kept apart from the Urdu sentence
    }

    public function test_billing_usage_rows_are_translated_and_no_limit_does_not_break(): void
    {
        $owner = User::factory()->owner()->create(['locale' => 'de']);
        $html = $this->actingAs($owner)->get('/billing')->assertOk()->getContent();
        $this->assertStringContainsString(__('Leads received this month', [], 'de'), $html);
        $this->assertStringContainsString('whitespace-nowrap', $html);
    }

    public function test_the_no_access_page_names_the_role_and_offers_a_way_back(): void
    {
        $viewer = User::factory()->viewer()->create();
        $page = $this->actingAs($viewer)->from('/leads/list')->get('/leads/new')->assertForbidden();
        $page->assertSee('You are signed in as Viewer.')->assertSee('Go back')->assertSee('/leads/list', false);
    }

    public function test_a_csv_import_drops_hidden_direction_characters(): void
    {
        $path = tempnam(sys_get_temp_dir(), 'csv');
        file_put_contents($path, "Full Name,Email\nBob\u{202E}evil,bob@x.example\n");
        $rows = iterator_to_array(app(LeadImportReader::class)->rows($path));
        $this->assertSame('Bobevil', array_values($rows)[0]['Full Name']);
        unlink($path);
    }

    public function test_old_saved_text_loses_its_hidden_direction_characters(): void
    {
        $workspace = Workspace::query()->firstOrFail();
        DB::table('workspaces')->where('id', $workspace->id)->update(['name' => "Acme\u{202E}gnimulp"]);
        $lead = $this->lead('Old');
        DB::table('leads')->where('id', $lead->id)->update(['message' => "Hi \u{2066}there\u{2069}"]);

        (require database_path('migrations/2026_12_17_000001_strip_bidi_controls_from_saved_text.php'))->up();

        $this->assertSame('Acmegnimulp', $workspace->refresh()->name);
        $this->assertSame('Hi there', $lead->refresh()->message);
    }

    public function test_contacts_filters_deal_cards_and_settings_buttons_are_translated(): void
    {
        $owner = User::factory()->owner()->create(['locale' => 'de']);
        $contacts = $this->actingAs($owner)->get('/contacts')->assertOk()->getContent();
        foreach (['Any owner', 'By name', 'Newest first'] as $en) {
            $this->assertStringNotContainsString('>'.$en.'<', $contacts, "\"{$en}\" is still English");
        }
        $this->assertStringContainsString(__('By name', [], 'de'), $contacts);

        app()->setLocale('de');
        $this->assertSame(__('Not set', [], 'de'), Money::format(null));
        $this->assertSame(__('Estimated', [], 'de'), (new Deal(['amount_cents' => 100, 'amount_status' => 'estimated']))->amountLabel());
        app()->setLocale('en');

        $fields = $this->actingAs($owner)->get('/settings/fields')->assertOk()->getContent();
        $this->assertStringNotContainsString('>Edit<', $fields);
    }
}
