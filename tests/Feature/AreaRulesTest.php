<?php

namespace Tests\Feature;

use App\Models\Lead;
use App\Models\Owner;
use App\Models\Setting;
use App\Models\User;
use App\Services\Engage\EngageSettings;
use App\Services\Engage\SlaService;
use App\Support\Postcode;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Tests\Support\SetsUpHizFlow;
use Tests\TestCase;

/** Area rules: the postcode from the form or the message picks the owner who covers that area, and an area can have a shorter deadline. */
class AreaRulesTest extends TestCase
{
    use RefreshDatabase, SetsUpHizFlow;

    protected function setUp(): void
    {
        parent::setUp();
        Carbon::setTestNow('2026-12-16 10:00:00');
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

    public function test_postcode_areas_follow_the_uk_rules(): void
    {
        $this->assertTrue(Postcode::inArea('M14 5RT', 'M'));
        $this->assertFalse(Postcode::inArea('MK1 1AA', 'M'));
        $this->assertTrue(Postcode::inArea('SK4 1AA', 'SK4'));
        $this->assertFalse(Postcode::inArea('SK41 1AA', 'SK4'));
        $this->assertTrue(Postcode::inArea('10115', '101'));
        $this->assertSame('M145RT', Postcode::fromText('Leak at flat 2, m14 5rt, today please'));
        $this->assertNull(Postcode::fromText('Call me on 07700 900123'));
        $this->assertNull(Postcode::normalise('ZIP BAD <b>'), 'not cleaned into a postcode');
        $this->assertNull(Postcode::normalise('London'));
        $this->assertTrue(Postcode::inArea('SK4 1AA', 'SK'));
    }

    public function test_the_owner_who_covers_the_area_gets_the_enquiry_and_others_tied_to_areas_do_not(): void
    {
        $any = $this->owner('Sam Turner');
        $manchester = $this->owner('Mia Clarke');
        $manchester->update(['areas' => 'M, SK4']);
        $leeds = $this->owner('Leo Banks');
        $leeds->update(['areas' => 'LS']);

        $a = $this->lead(['postcode' => 'm14 5rt']);
        $this->assertSame('M145RT', $a->postcode);
        $this->assertSame($manchester->id, $a->owner_id);
        $this->assertTrue($a->events()->where('message', 'like', '%covers area M (postcode M14 5RT)%')->exists());
        $this->actingAs(User::factory()->admin()->create())->get('/leads/'.$a->uuid)->assertOk()->assertSee('M14 5RT');

        $b = $this->lead(['message' => 'Boiler service please, we are at SK4 1AA', 'email' => 'b@example.test', 'phone' => '+44 20 7946 0002']);
        $this->assertSame('SK41AA', $b->postcode);
        $this->assertSame($manchester->id, $b->owner_id);

        $c = $this->lead(['postcode' => 'B1 1AA', 'email' => 'c@example.test', 'phone' => '+44 20 7946 0003']);
        $this->assertSame($any->id, $c->owner_id, 'Birmingham is not Mia or Leo, so the owner with no areas takes it');

        $d = $this->lead(['email' => 'd@example.test', 'phone' => '+44 20 7946 0004', 'message' => 'Quote for a kitchen tap please']);
        $this->assertNull($d->postcode);
        $this->assertNotNull($d->owner_id, 'no postcode: the normal rules, area owners included');
    }

    public function test_an_area_deadline_shortens_the_clock_and_says_why(): void
    {
        $this->owner('Sam Turner');
        Setting::put('sla.area_deadlines', "M, SK4 = 2\nLS = 20");

        $lead = $this->lead(['postcode' => 'M1 4RT', 'message' => 'Could you quote for a boiler service next month?']);
        $this->assertSame(2, app(SlaService::class)->minutesFor($lead));
        $this->assertSame('2026-12-16 10:02:00', $lead->first_response_due_at->format('Y-m-d H:i:s'));
        $this->assertTrue($lead->events()->where('message', 'like', '%area M%')->exists());

        // An emergency whose area deadline is shorter: the history names the area, the rule that set the time.
        Setting::put('emergency.minutes', '5');
        $both = $this->lead(['postcode' => 'M2 3AB', 'message' => 'Burst pipe in the kitchen', 'email' => 'both@example.test', 'phone' => '+44 20 7946 0011']);
        $this->assertSame(2, app(SlaService::class)->minutesFor($both));
        $this->assertTrue($both->events()->where('type', 'sla_started')->where('message', 'like', '%area M%')->exists());

        $far = $this->lead(['postcode' => 'EH1 1AA', 'email' => 'far@example.test', 'phone' => '+44 20 7946 0009']);
        $this->assertSame(app(EngageSettings::class)->slaMinutes($far->tier), app(SlaService::class)->minutesFor($far));
    }

    public function test_settings_and_owner_forms_validate_areas_under_the_field(): void
    {
        $admin = User::factory()->admin()->create();
        $form = ['minutes_hot' => 5, 'minutes_warm' => 30, 'minutes_cold' => 240, 'fast_track_minutes' => 5, 'second_level_minutes' => 15,
            'manager_email' => 'boss@acme.example', 'hours_start' => '09:00', 'hours_end' => '18:00', 'hours_timezone' => 'UTC', 'brand' => 'Acme'];

        $this->actingAs($admin)->put('/response-sla', $form + ['area_deadlines' => "m , sk 4 = 10\n\nls=20"])->assertRedirect('/response-sla');
        $this->assertSame("M, SK4 = 10\nLS = 20", Setting::get('sla.area_deadlines'));
        $this->actingAs($admin)->put('/response-sla', $form + ['area_deadlines' => 'M = fast'])->assertSessionHasErrors('area_deadlines');
        $this->actingAs($admin)->put('/response-sla', $form + ['area_deadlines' => 'M = 0'])->assertSessionHasErrors('area_deadlines');
        $this->actingAs($admin)->put('/response-sla', $form + ['area_deadlines' => 'M<b> = 5'])->assertSessionHasErrors('area_deadlines');

        $this->actingAs($admin)->put('/response-sla', $form + ['area_deadlines' => "M = 5\nSK4, M = 9"])->assertSessionHasErrors('area_deadlines');

        $this->actingAs($admin)->post('/leads', ['name' => 'Pat Post', 'email' => 'pat@example.test', 'postcode' => 'M1 <b>'])
            ->assertSessionHasErrors(['postcode' => 'Use letters, numbers, spaces and hyphens only, for example M14 5RT.']);

        $this->actingAs($admin)->post('/owners', ['name' => 'Mia Clarke', 'email' => 'mia@acme.example', 'capacity_per_day' => 10, 'areas' => 'm, sk4 ,WA14'])->assertRedirect();
        $this->assertSame('M, SK4, WA14', Owner::where('email', 'mia@acme.example')->value('areas'));
        $this->actingAs($admin)->post('/owners', ['name' => 'Bad Area', 'email' => 'bad@acme.example', 'capacity_per_day' => 10, 'areas' => 'M; DROP'])->assertSessionHasErrors('areas');
    }
}
