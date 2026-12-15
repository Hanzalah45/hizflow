<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Socialite\Facades\Socialite;
use Laravel\Socialite\Two\GoogleProvider;
use Laravel\Socialite\Two\User as GoogleUser;
use Mockery;
use Tests\TestCase;

/** Sign in and sign up with Google: hidden until configured, verified addresses only, existing accounts linked, two-step sign-in kept. */
class GoogleSignInTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        config(['services.google.client_id' => 'id.apps.googleusercontent.com', 'services.google.client_secret' => 'secret', 'hizflow.signup_enabled' => true, 'hizflow.public_demo' => false]);
    }

    private function fakeGoogle(string $id, string $email, bool $verified = true, string $name = 'Sara Ali'): void
    {
        $user = (new GoogleUser)->setRaw(['sub' => $id, 'email' => $email, 'email_verified' => $verified])->map(['id' => $id, 'email' => $email, 'name' => $name]);
        $provider = Mockery::mock(GoogleProvider::class);
        $provider->shouldReceive('user')->andReturn($user);
        Socialite::shouldReceive('driver')->with('google')->andReturn($provider);
    }

    public function test_the_button_shows_only_when_configured(): void
    {
        $this->get('/login')->assertSee('Continue with Google');
        $this->get('/register')->assertSee('Sign up with Google');
        config(['services.google.client_id' => null]);
        $this->get('/login')->assertDontSee('Continue with Google');
        $this->get('/auth/google')->assertNotFound();
    }

    public function test_a_new_person_gets_a_verified_account_and_is_signed_in(): void
    {
        $this->fakeGoogle('g-1', 'Sara.Ali@Gmail.com');
        $this->withSession(['google_intent' => 'signup'])->get('/auth/google/callback?code=x&state=y')->assertRedirect(route('today'));
        $user = User::where('email', 'sara.ali@gmail.com')->firstOrFail();
        $this->assertSame('g-1', $user->google_id);
        $this->assertNotNull($user->email_verified_at);
        $this->assertSame('Sara Ali', $user->name);
        $this->assertAuthenticatedAs($user);
    }

    public function test_an_existing_account_is_linked_not_duplicated(): void
    {
        $existing = User::factory()->create(['email' => 'jo@northway.co.uk']);
        $this->fakeGoogle('g-2', 'jo@northway.co.uk');
        $this->get('/auth/google/callback?code=x')->assertRedirect();
        $this->assertSame(1, User::where('email', 'jo@northway.co.uk')->count());
        $this->assertSame('g-2', $existing->refresh()->google_id);
        $this->assertAuthenticatedAs($existing);
    }

    public function test_an_unconfirmed_google_address_is_refused(): void
    {
        $this->fakeGoogle('g-3', 'new@example.com', false);
        $this->get('/auth/google/callback?code=x')->assertRedirect(route('login'))->assertSessionHas('error');
        $this->assertGuest();
        $this->assertDatabaseMissing('users', ['email' => 'new@example.com']);
    }

    public function test_no_new_accounts_when_signup_is_closed(): void
    {
        config(['hizflow.signup_enabled' => false]);
        $this->fakeGoogle('g-4', 'stranger@example.com');
        $this->get('/auth/google/callback?code=x')->assertRedirect(route('login'))->assertSessionHas('error');
        $this->assertGuest();
    }

    public function test_cancelling_at_google_shows_a_message(): void
    {
        $this->get('/auth/google/callback?error=access_denied')->assertRedirect(route('login'))->assertSessionHas('error');
    }

    public function test_two_step_sign_in_still_applies(): void
    {
        $user = User::factory()->create(['email' => 'mia@northway.co.uk']);
        $user->forceFill(['two_factor_secret' => 'JBSWY3DPEHPK3PXP', 'two_factor_confirmed_at' => now()])->save();
        $this->fakeGoogle('g-5', 'mia@northway.co.uk');
        $this->get('/auth/google/callback?code=x')->assertRedirect(route('two-factor.challenge'));
        $this->assertGuest();
    }
}
