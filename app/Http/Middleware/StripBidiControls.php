<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Hidden direction characters (U+202A to U+202E and U+2066 to U+2069) flip the text that follows them.
 * Saved in a name, one of them makes the words next to it read backwards, which can scramble or spoof a page.
 * Nobody types them on purpose, so they are dropped from every form field and JSON value before it is checked or saved.
 * Passwords are left exactly as typed.
 */
class StripBidiControls
{
    private const PATTERN = '/[\x{202A}-\x{202E}\x{2066}-\x{2069}]/u';

    public function handle(Request $request, Closure $next): Response
    {
        if ($request->request->count() > 0) {
            $request->request->replace($this->clean($request->request->all()));
        }
        if ($request->isJson() && $request->json()->count() > 0) {
            $request->json()->replace($this->clean($request->json()->all()));
        }

        return $next($request);
    }

    /** @param array<mixed> $values @return array<mixed> */
    private function clean(array $values): array
    {
        foreach ($values as $key => $value) {
            if (is_string($key) && str_contains(strtolower($key), 'password')) {
                continue;
            }
            if (is_array($value)) {
                $values[$key] = $this->clean($value);
            } elseif (is_string($value)) {
                $values[$key] = self::strip($value);
            }
        }

        return $values;
    }

    public static function strip(string $value): string
    {
        return preg_replace(self::PATTERN, '', $value) ?? $value;
    }
}
