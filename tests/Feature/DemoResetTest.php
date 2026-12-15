<?php

namespace Tests\Feature;

use App\Models\Contact;
use App\Models\Deal;
use App\Models\Lead;
use App\Models\Message;
use App\Models\MockCrmContact;
use App\Models\User;
use App\Models\Workspace;
use App\Support\CurrentWorkspace;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

/** Not using RefreshDatabase: migrate:fresh cannot run inside its wrapping transaction. */
class DemoResetTest extends TestCase
{
    /** On a real database (not the in-memory SQLite) the reset leaves seeded rows behind that would break every later test, so wipe them. */
    protected function tearDown(): void
    {
        if (DB::connection()->getDriverName() !== 'sqlite') {
            Artisan::call('migrate:fresh', ['--force' => true]);
        }
        parent::tearDown();
    }

    public function test_reset_rebuilds_and_seeds_a_realistic_workspace(): void
    {
        config(['hizflow.public_demo' => true]);

        $this->artisan('hizflow:demo-reset')->assertSuccessful();

        $agent = User::where('email', 'agent@hizflow.test')->firstOrFail();
        $demo = Workspace::where('slug', 'hizflow-demo')->firstOrFail();
        $this->assertTrue($demo->is_demo);
        $this->assertSame('member', $agent->roleIn($demo), 'The demo login is a plain member, never an admin');
        app(CurrentWorkspace::class)->set($demo);
        $this->assertSame(36, Lead::count());
        $this->assertSame(['dead', 'duplicate', 'held', 'retrying', 'spam', 'synced'], Lead::distinct()->orderBy('status')->pluck('status')->all());
        $this->assertGreaterThan(20, Contact::count(), 'Leads are saved into the own CRM of the workspace');
        $this->assertGreaterThan(0, Deal::count());
        $this->assertGreaterThan(0, MockCrmContact::count(), 'The deliberate failures go through the Mock CRM');

        // The speed-to-lead demo data: qualified leads, instant replies with a few customer answers, and a live escalation.
        $this->assertGreaterThan(25, Lead::whereNotNull('ai')->count());
        $this->assertGreaterThan(20, Message::where('direction', 'out')->count());
        $this->assertGreaterThan(0, Message::where('direction', 'in')->count());
        $this->assertGreaterThanOrEqual(1, Lead::where('escalation_level', '>=', 1)->count());
        $this->assertGreaterThan(0, Lead::where('sla_status', 'met')->count());
    }
}
