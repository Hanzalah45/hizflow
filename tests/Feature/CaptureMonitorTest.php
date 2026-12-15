<?php

namespace Tests\Feature;

use App\Models\Lead;
use App\Models\OutboxMessage;
use App\Models\User;
use App\Services\Leads\FormPageCheck;
use App\Services\Leads\SourceHealth;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use Tests\Support\SetsUpHizFlow;
use Tests\TestCase;

/** Lead-capture monitor: the form's page is checked, a missing form is a problem with a plain reason, and a busy source going quiet is caught sooner. */
class CaptureMonitorTest extends TestCase
{
    use RefreshDatabase, SetsUpHizFlow;

    protected function tearDown(): void
    {
        Carbon::setTestNow();
        parent::tearDown();
    }

    private function formSource()
    {
        $s = $this->source('contact-form');
        $s->update(['form_enabled' => true, 'form_page_url' => 'https://www.plumber.example/contact']);

        return $s->fresh();
    }

    public function test_the_page_check_finds_the_form_or_says_why_not(): void
    {
        $s = $this->formSource();
        Http::fake(['www.plumber.example/contact' => Http::sequence()
            ->push('<form action="https://hizflow.tech/api/v1/forms/contact-form" method="post"></form>')
            ->push('<h1>New website</h1>')
            ->push('gone', 404)]);
        $this->assertTrue(app(FormPageCheck::class)->check($s)['ok']);
        $this->assertNotSame('broken', app(SourceHealth::class)->status($s->fresh())['state']);

        $r = app(FormPageCheck::class)->check($s);
        $this->assertFalse($r['ok']);
        $health = app(SourceHealth::class)->status($s->fresh());
        $this->assertSame('broken', $health['state']);
        $this->assertStringContainsString('your HizFlow form is no longer on it', $health['text']);

        $this->assertStringContainsString('answered 404', app(FormPageCheck::class)->check($s)['error']);
    }

    public function test_private_and_local_addresses_are_never_opened(): void
    {
        $this->assertFalse(FormPageCheck::isPublicUrl('http://127.0.0.1/admin'));
        $this->assertFalse(FormPageCheck::isPublicUrl('http://10.0.0.5/'));
        $this->assertFalse(FormPageCheck::isPublicUrl('http://169.254.169.254/latest/meta-data'));
        $this->assertFalse(FormPageCheck::isPublicUrl('file:///etc/passwd'));
        $this->assertFalse(FormPageCheck::isPublicUrl('https://user:pw@www.plumber.example/'));
        $this->assertTrue(FormPageCheck::isPublicUrl('https://www.plumber.example/contact'));

        $s = $this->formSource();
        Http::fake(['www.plumber.example/contact' => Http::response('', 302, ['Location' => 'http://127.0.0.1/secret'])]);
        $this->assertSame('The address is not a public web page.', app(FormPageCheck::class)->check($s)['error'], 'a redirect to a private address is not followed');
    }

    public function test_the_settings_save_the_page_and_refuse_bad_addresses_under_the_field(): void
    {
        $s = $this->source('contact-form');
        $admin = User::factory()->admin()->create();
        $this->actingAs($admin)->put(route('sources.form.save', $s), ['form_enabled' => '1', 'form_page_url' => 'https://www.plumber.example/contact'])->assertRedirect();
        $this->assertSame('https://www.plumber.example/contact', $s->fresh()->form_page_url);

        $this->actingAs($admin)->put(route('sources.form.save', $s), ['form_enabled' => '1', 'form_page_url' => 'not a page'])->assertSessionHasErrors('form_page_url');
        $this->actingAs($admin)->put(route('sources.form.save', $s), ['form_enabled' => '1', 'form_page_url' => 'http://localhost/contact'])->assertSessionHasErrors('form_page_url');

        Http::fake(['www.plumber.example/contact' => Http::response('/api/v1/forms/contact-form')]);
        $this->actingAs($admin)->post(route('sources.form.page-check', $s))->assertRedirect()->assertSessionHas('status');
        $this->actingAs($admin)->get(route('sources.connect', $s))->assertOk()->assertSee('Form found on the page');
    }

    public function test_a_busy_source_is_called_quiet_after_a_day_and_the_admins_are_emailed(): void
    {
        $s = $this->source('website');
        Carbon::setTestNow('2026-12-10 12:00:00');
        foreach (range(1, 28) as $i) {   // 4 a day for a week: the last at 06:00 on 10 December
            Lead::forceCreate(['uuid' => (string) Str::uuid(), 'lead_source_id' => $s->id, 'status' => 'routed', 'received_at' => now()->subHours($i * 6), 'first_name' => 'L'.$i, 'tier' => 'warm', 'score' => 40]);
        }
        Carbon::setTestNow('2026-12-11 04:00:00');   // 22 hours of silence: not yet
        $this->assertSame('ok', app(SourceHealth::class)->status($s)['state']);
        Carbon::setTestNow('2026-12-11 07:00:00');   // 25 hours: a source that brings 4 a day has gone quiet
        $this->assertSame('quiet', app(SourceHealth::class)->status($s)['state']);

        User::factory()->admin()->create(['email' => 'boss@plumber.example']);
        $this->artisan('sources:watch')->assertSuccessful();
        $this->assertTrue(OutboxMessage::where('recipient', 'boss@plumber.example')->where('subject', 'like', 'Lead source needs attention%')->exists());
    }
}
