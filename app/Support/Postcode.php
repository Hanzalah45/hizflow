<?php

namespace App\Support;

/**
 * Postcodes for area rules, kept simple and readable:
 *  - stored upper case without spaces ("m14 5rt" becomes "M145RT");
 *  - an area written with letters only ("M", "SK") covers every UK postcode in that area: M1, M14 and M60 are all "M", but MK is not;
 *  - any other area is a start: "SK4" covers SK4 1AA but not SK41, because a full UK postcode is compared by its first half
 *    (the district); outside the UK the digits are compared from the start, so "101" covers Berlin 10115.
 */
final class Postcode
{
    private const UK = '/^([A-Z]{1,2})(\d[A-Z\d]?)(\d[A-Z]{2})$/';

    public static function normalise(mixed $value): ?string
    {
        if (! is_string($value) && ! is_int($value)) {
            return null;
        }
        $p = strtoupper(preg_replace('/[^A-Za-z0-9]/', '', (string) $value));

        return strlen($p) >= 2 && strlen($p) <= 10 ? $p : null;
    }

    /** For people: a full UK postcode gets its space back ("SK41AA" reads "SK4 1AA"); anything else is shown as stored. */
    public static function display(?string $postcode): string
    {
        $p = (string) $postcode;

        return preg_match(self::UK, $p, $m) ? $m[1].$m[2].' '.$m[3] : $p;
    }

    /** A full UK postcode written in a message ("... at M14 5RT, can you come today?"), or null. */
    public static function fromText(?string $text): ?string
    {
        if ($text && preg_match('/\b([A-Z]{1,2}\d[A-Z\d]?)\s*(\d[A-Z]{2})\b/i', $text, $m)) {
            return strtoupper($m[1].$m[2]);
        }

        return null;
    }

    /** Whether the postcode falls inside the area written by a person ("M", "SK4", "101"). */
    public static function inArea(?string $postcode, string $area): bool
    {
        $p = self::normalise($postcode);
        $a = self::normalise($area) ?? (preg_match('/^[A-Za-z]$/', trim($area)) ? strtoupper(trim($area)) : null);
        if ($p === null || $a === null) {
            return false;
        }
        if (preg_match(self::UK, $p, $m)) {
            $letters = $m[1];
            $district = $m[1].$m[2];
            if (ctype_alpha($a)) {
                return $letters === $a;
            }

            return $district === $a || (strlen($a) > strlen($district) && str_starts_with($p, $a));
        }
        if (ctype_alpha($a)) {   // letters only, and the postcode is a short UK form ("M14") or not UK at all
            return preg_match('/^([A-Z]{1,2})\d/', $p, $m) === 1 && $m[1] === $a;
        }
        // A short UK district typed in a form ("SK4"), or a postcode from another country: compare from the start.
        return $p === $a || (str_starts_with($p, $a) && (ctype_digit($a) || ! ctype_digit(substr($p, strlen($a), 1)) || ctype_digit($p)));
    }
}
