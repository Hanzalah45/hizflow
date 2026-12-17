<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Support\SetsUpHizFlow;
use Tests\TestCase;

class WebsiteLinkTest extends TestCase
{
    use RefreshDatabase, SetsUpHizFlow;

    public function test_signed_in_person_can_reach_the_website_from_the_app(): void
    {
        $user = User::factory()->admin()->create();

        $this->actingAs($user)->get('/')->assertRedirect(route('today'));
        $this->actingAs($user)->get('/today')->assertOk()->assertSee(route('site.home', ['site' => 1]), false);
        $this->actingAs($user)->get('/?site=1')->assertOk()->assertSee(__('Open app'));
    }

    public function test_guest_still_sees_the_home_page(): void
    {
        $this->get('/')->assertOk();
    }
}
