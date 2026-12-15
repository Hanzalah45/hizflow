<?php

namespace App\Support;

/**
 * The made-up addresses of practice data (sample leads end in ".sample.example", sample team members in
 * "sample.hizflow.example"). They can never receive mail, so nothing is sent there: a bounce would only hurt the sender's reputation.
 */
class ReservedAddress
{
    public static function is(?string $email): bool
    {
        $domain = mb_strtolower((string) substr(strrchr((string) $email, '@') ?: '', 1));

        return $domain !== '' && (bool) preg_match('/(^|\.)sample\.(example|hizflow\.example)$/', $domain);
    }
}
