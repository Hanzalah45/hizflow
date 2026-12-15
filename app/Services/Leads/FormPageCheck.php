<?php

namespace App\Services\Leads;

use App\Models\LeadSource;
use Illuminate\Support\Facades\Http;

/**
 * Lead-capture monitor for the website form: opens the page the business says the form is on and checks that the form still points
 * at this source. A form deleted in a website redesign, or a page that now answers "not found", is silent otherwise: no lead arrives,
 * and nobody knows why. Only public web addresses are opened (no private or local network), at most 2 redirects, 10 seconds, 2 MB.
 */
class FormPageCheck
{
    /** @return array{ok:bool,error:?string} and stores the result on the source */
    public function check(LeadSource $source): array
    {
        $result = $this->run($source);
        $source->forceFill(['page_checked_at' => now(), 'page_check_ok' => $result['ok'], 'page_check_error' => $result['error'] ? mb_substr($result['error'], 0, 200) : null])->save();

        return $result;
    }

    /** @return array{ok:bool,error:?string} */
    private function run(LeadSource $source): array
    {
        $url = (string) $source->form_page_url;
        for ($hop = 0; $hop <= 2; $hop++) {
            if (! self::isPublicUrl($url)) {
                return ['ok' => false, 'error' => 'The address is not a public web page.'];
            }
            try {
                $response = Http::withoutRedirecting()->timeout(10)->withHeaders(['User-Agent' => 'HizFlow form check (+https://hizflow.tech/security)', 'Accept' => 'text/html'])->get($url);
            } catch (\Throwable $e) {
                return ['ok' => false, 'error' => 'The page could not be opened (no answer from the website).'];
            }
            if ($response->redirect() && ($next = $response->header('Location'))) {
                $url = str_starts_with($next, 'http') ? $next : rtrim((string) preg_replace('#^(https?://[^/]+).*$#', '$1', $url), '/').'/'.ltrim($next, '/');

                continue;
            }
            if (! $response->successful()) {
                return ['ok' => false, 'error' => "The page answered {$response->status()} instead of showing the form."];
            }
            $html = substr($response->body(), 0, 2 * 1024 * 1024);

            return str_contains($html, '/api/v1/forms/'.$source->slug)
                ? ['ok' => true, 'error' => null]
                : ['ok' => false, 'error' => 'The page opens, but your HizFlow form is no longer on it.'];
        }

        return ['ok' => false, 'error' => 'The page redirects too many times.'];
    }

    /** http or https, a real host name, and every address it resolves to is public (never localhost or a private network). */
    public static function isPublicUrl(string $url): bool
    {
        $parts = parse_url($url);
        if (! in_array($parts['scheme'] ?? '', ['http', 'https'], true) || empty($parts['host']) || isset($parts['user'])) {
            return false;
        }
        $host = trim($parts['host'], '[]');
        $ips = filter_var($host, FILTER_VALIDATE_IP) ? [$host] : (app()->runningUnitTests() && str_ends_with($host, '.example') ? ['93.184.216.34'] : (gethostbynamel($host) ?: []));
        if ($ips === []) {
            return false;
        }
        foreach ($ips as $ip) {
            if (! filter_var($ip, FILTER_VALIDATE_IP, FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE)) {
                return false;
            }
        }

        return true;
    }
}
