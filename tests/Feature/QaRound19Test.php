<?php

namespace Tests\Feature;

use App\Rules\NotCommonPassword;
use Illuminate\Support\Facades\Validator;
use Tests\TestCase;

/** QA round 19: stricter email rule, common passwords, and no raw validation keys. */
class QaRound19Test extends TestCase
{
    public function test_email_needs_a_real_domain(): void
    {
        $v = Validator::make(['a' => 'a@b', 'b' => 'x@localhost', 'c' => 'name@shop.co.uk', 'd' => 'ali@karachi.pk'], ['a' => 'email', 'b' => 'email:rfc', 'c' => 'email', 'd' => 'email:rfc']);
        $this->assertSame(['a', 'b'], $v->errors()->keys());
    }

    public function test_common_passwords_are_refused(): void
    {
        foreach (['password1234', 'Qwerty123456', '1234567890ab', 'Hizflow2026!'] as $bad) {
            $this->assertTrue(Validator::make(['p' => $bad], ['p' => [new NotCommonPassword]])->fails(), $bad);
        }
        $this->assertFalse(Validator::make(['p' => 'blue lamp river 42'], ['p' => [new NotCommonPassword]])->fails());
    }

    public function test_no_rule_shows_a_raw_key(): void
    {
        $v = Validator::make(['tz' => 'Mars/Base', 'd' => 'soon', 'n' => 'x'], ['tz' => 'timezone', 'd' => 'date_format:Y-m-d', 'n' => 'digits:3']);
        foreach ($v->errors()->all() as $m) {
            $this->assertStringNotContainsString('validation.', $m);
        }
        $this->assertCount(3, $v->errors()->all());
    }
}
