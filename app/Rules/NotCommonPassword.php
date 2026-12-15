<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

/** Refuses passwords that are a common word with digits added, such as "password1234" or "qwerty2026", and runs of one character. */
class NotCommonPassword implements ValidationRule
{
    private const WORDS = ['password', 'passw0rd', 'qwerty', 'qwertyuiop', 'asdfgh', 'letmein', 'welcome', 'admin', 'administrator', 'iloveyou', 'abc', 'abcd', 'abcdef',
        'abcdefg', 'monkey', 'dragon', 'football', 'baseball', 'cricket', 'sunshine', 'princess', 'master', 'hello', 'login', 'user', 'test', 'secret', 'changeme',
        'hizflow', 'pakistan', 'karachi', 'london', 'starwars', 'trustno', 'whatever', 'freedom', 'shadow', 'superman', 'batman', 'computer', 'internet'];

    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        if (! is_string($value) || $value === '') {
            return;
        }
        $letters = strtolower(preg_replace('/[^a-z]/i', '', $value));
        $common = in_array($letters, self::WORDS, true)
            || preg_match('/^(.)\1+$/', $value)
            || preg_match('/^(0123456789|1234567890|9876543210)/', $value);
        if ($common) {
            $fail(__('This password is too common and easy to guess. Use a longer phrase or mix several words.'));
        }
    }
}
