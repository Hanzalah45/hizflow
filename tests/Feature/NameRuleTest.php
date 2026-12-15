<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class NameRuleTest extends TestCase
{
    use RefreshDatabase;

    public function test_a_sign_up_name_with_markup_characters_is_refused_and_a_normal_name_passes(): void
    {
        $base = ['email' => 'rule@example.test', 'password' => 'abcdefghij1', 'password_confirmation' => 'abcdefghij1', 'terms' => '1'];
        $this->from('/register')->post('/register', $base + ['name' => '<script>x</script>'])->assertSessionHasErrors('name');
        $this->from('/register')->post('/register', $base + ['name' => 'A'])->assertSessionHasErrors('name');
        $this->from('/register')->post('/register', $base + ['name' => str_repeat('a', 121)])->assertSessionHasErrors('name');
        $this->post('/register', $base + ['name' => "Ana-Maria O'Neil"])->assertSessionHasNoErrors();
    }
}
