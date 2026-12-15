<?php

namespace App\Support;

use Illuminate\Validation\Validator;

/**
 * The framework validator with one stricter rule: an email address must have a real-looking domain (a dot and a top-level
 * part of at least two letters), so "a@b" or "name@localhost" is refused everywhere the "email" rule is used.
 */
class AppValidator extends Validator
{
    public function validateEmail($attribute, $value, $parameters)
    {
        if (! parent::validateEmail($attribute, $value, $parameters)) {
            return false;
        }

        return is_string($value) && (bool) preg_match('/@[^@\s]+\.[\p{L}]{2,}$/u', $value);
    }
}
