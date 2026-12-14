<?php

namespace Tests\Feature;

use Tests\TestCase;

class PrimaryHostTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        config(['app.url' => 'https://hizflow.tech', 'site.redirect_hosts' => ['hizflow.com', 'www.hizflow.com']]);
    }

    public function test_a_page_on_the_old_domain_moves_to_the_same_path_on_the_new_one(): void
    {
        $this->get('http://hizflow.com/pricing?x=1')->assertStatus(301)->assertRedirect('https://hizflow.tech/pricing?x=1');
    }

    public function test_the_new_domain_and_unlisted_hosts_are_left_alone(): void
    {
        $this->get('http://hizflow.tech/pricing')->assertOk();
        $this->get('http://localhost/pricing')->assertOk();
    }

    public function test_a_form_post_on_the_old_domain_is_not_redirected(): void
    {
        $this->assertNotSame('https://hizflow.tech/contact', $this->post('http://hizflow.com/contact', [])->headers->get('Location'));
    }

    public function test_nothing_moves_when_no_old_domain_is_set(): void
    {
        config(['site.redirect_hosts' => []]);
        $this->get('http://hizflow.com/pricing')->assertOk();
    }
}
