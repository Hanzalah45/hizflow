<?php

namespace App\Services\Crm\Native;

use App\Models\Company;

/** Finds the company a name or web domain refers to inside this workspace, or creates it, so one firm never appears twice. */
class ResolveCompany
{
    public function handle(?string $name, ?string $domain = null, ?int $ownerId = null): ?Company
    {
        $name = trim((string) $name);
        $domain = $domain ? strtolower(trim($domain)) : null;
        if (mb_strlen($name) < 2) {   // a company needs a real name (the Company form asks for at least 2 characters too)
            return null;
        }

        // A shared web domain (an agency, a landlord, a shared office) is only the same firm when the names agree too;
        // a different name on the same domain becomes its own company, without the domain (which stays with the first one).
        $byDomain = $domain ? Company::where('domain', $domain)->first() : null;
        if ($byDomain && ! $this->sameName($byDomain->name, $name)) {
            $byDomain = null;
            $domain = null;
        }
        $company = $byDomain ?? Company::visible()->whereRaw('lower(name) = ?', [mb_strtolower($name)])->first();

        return $company ?? Company::create(['name' => $name, 'domain' => $domain, 'owner_id' => $ownerId]);
    }

    private function sameName(string $a, string $b): bool
    {
        $norm = fn (string $s) => trim(preg_replace('/\b(ltd|limited|llc|inc|gmbh|plc|co|company|the)\b|[^a-z0-9]+/', ' ', mb_strtolower($s)));
        [$a, $b] = [$norm($a), $norm($b)];

        return $a === $b || ($a !== '' && $b !== '' && (str_contains($a, $b) || str_contains($b, $a)));
    }
}
