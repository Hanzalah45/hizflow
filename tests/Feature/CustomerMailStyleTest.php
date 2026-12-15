<?php

namespace Tests\Feature;

use App\Mail\BookingEmail;
use App\Mail\LeadEmail;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Support\SetsUpHizFlow;
use Tests\TestCase;

/** Emails to customers: plain text by default, a styled version when the workspace turns it on, and an optional signature in both. */
class CustomerMailStyleTest extends TestCase
{
    use RefreshDatabase, SetsUpHizFlow;

    public function test_plain_by_default_and_styled_when_chosen(): void
    {
        $admin = User::factory()->admin()->create();
        $mail = fn () => new LeadEmail('Your quote', "Hi Sam,\n\nThe quote is attached: https://shop.example/q/1\n<script>x</script>", 'Ana Agent', 'ana@acme.example', 'Acme Plumbing');

        $this->assertNull($mail()->content()->html);
        $this->assertStringContainsString('Ana Agent, Acme Plumbing', $mail()->render());

        $this->actingAs($admin)->put(route('workspace.customer-mail'), ['styled' => '1', 'signature' => 'Call 0161 555 0100 · acme.example'])
            ->assertRedirect(route('workspace.edit'))->assertSessionHas('status');
        $this->assertSame('1', Setting::get('mail.customer_styled'));

        $html = $mail()->render();
        $this->assertSame('emails.customer-html', $mail()->content()->html);
        $this->assertStringContainsString('Acme Plumbing', $html);
        $this->assertStringContainsString('Call 0161 555 0100', $html);
        $this->assertStringContainsString('<a href="https://shop.example/q/1"', $html);
        $this->assertStringNotContainsString('<script>x</script>', $html);
        $this->assertStringContainsString('&lt;script&gt;', $html);

        $booking = new BookingEmail('Your visit', 'See you on Monday at 10:00.', 'Acme Plumbing');
        $this->assertSame('emails.customer-html', $booking->content()->html);
        $this->assertStringContainsString('You are getting this because you booked a time with Acme Plumbing.', $booking->render());
    }

    public function test_the_signature_is_checked_and_errors_show_under_the_field(): void
    {
        $admin = User::factory()->admin()->create();
        $this->actingAs($admin)->from(route('workspace.edit'))->put(route('workspace.customer-mail'), ['signature' => str_repeat('a', 301)])->assertSessionHasErrors('signature');
        $this->actingAs($admin)->from(route('workspace.edit'))->put(route('workspace.customer-mail'), ['signature' => '<b>Hi</b>'])->assertSessionHasErrors('signature');
        $this->actingAs($admin)->get(route('workspace.edit'))->assertOk()->assertSee('Emails to customers');
    }
}
