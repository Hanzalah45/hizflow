<?php

namespace App\Services\Leads;

use App\Models\Lead;
use App\Models\LeadSource;
use App\Models\WebhookDelivery;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;

/**
 * "Connection watch": is each place leads come from still working? A broken form or a Facebook token that expired is silent, and the Monday
 * report would then say "no missed leads" while customers wait. So every source gets one of five states, in words an owner understands:
 *   ok       a lead arrived recently, or nothing is wrong
 *   waiting  set up but no lead yet (information, not a problem)
 *   quiet    it normally brings leads and none came for a few days
 *   broken   its latest attempts were refused (wrong secret, expired token, plan limit...)
 *   paused   the owner paused it on purpose
 */
class SourceHealth
{
    public const QUIET_HOURS = 72;

    /** A source must have brought at least this many leads in the 4 weeks before the quiet spell to count as "normally busy". */
    public const BUSY_LEADS = 6;

    /** @return Collection<int,array{source:LeadSource,state:string,text:string,problem:bool}> */
    public function all(): Collection
    {
        return LeadSource::where('kind', 'webhook')->orderBy('name')->get()->map(fn (LeadSource $s) => ['source' => $s] + $this->status($s));
    }

    /** @return Collection<int,array{source:LeadSource,state:string,text:string,problem:bool}> */
    public function problems(): Collection
    {
        return $this->all()->where('problem', true)->values();
    }

    /** @return array{state:string,text:string,problem:bool} */
    public function status(LeadSource $s): array
    {
        if (! $s->active) {
            return ['state' => 'paused', 'text' => __('Paused. New leads are refused.'), 'problem' => false];
        }

        $lastLead = Lead::where('lead_source_id', $s->id)->max('received_at');
        $lastLead = $lastLead ? Carbon::parse($lastLead) : null;

        if ($s->last_failed_at && $s->last_failed_at->gt(now()->subDays(7)) && (! $s->last_used_at || $s->last_failed_at->gt($s->last_used_at))) {
            return ['state' => 'broken', 'text' => $this->failureText($s), 'problem' => true];
        }

        // The website form's own page no longer shows the form (checked every six hours when the page is set): no lead can arrive from it.
        if ($s->form_enabled && $s->form_page_url && $s->page_check_ok === false && $s->page_checked_at?->gt(now()->subDays(2))) {
            return ['state' => 'broken', 'text' => __('Website form not found: :error Checked :ago.', ['error' => $s->page_check_error, 'ago' => $s->page_checked_at->diffForHumans()]), 'problem' => true];
        }

        // Refused by the sender's own mistake or by a stranger (wrong key, wrong website): shown as a notice, never as an alarm, because anyone can cause it.
        $refused = WebhookDelivery::where('lead_source_id', $s->id)->where('created_at', '>=', now()->subDay())->where(fn ($q) => $q->where('outcome', 'like', '%wrong_key')->orWhere('outcome', 'like', '%wrong_site'))->count();
        if ($refused > 0) {
            return ['state' => 'notice', 'text' => trans_choice(':count request was refused in the last day because of a wrong key or a website that is not on the list.|:count requests were refused in the last day because of a wrong key or a website that is not on the list.', $refused).($lastLead ? ' '.__('Last lead :ago.', ['ago' => $lastLead->diffForHumans()]) : '').' '.__('If a real sender should be getting through, copy the key or the website again.'), 'problem' => false];
        }

        if (! $lastLead) {
            return $s->created_at && $s->created_at->lt(now()->subDay())
                ? ['state' => 'waiting', 'text' => __('No lead has arrived yet.'), 'problem' => false]
                : ['state' => 'waiting', 'text' => __('Ready. Waiting for the first lead.'), 'problem' => false];
        }

        // Quiet for longer than this source's own rhythm: a busy source (several a day) is flagged after 24 hours, a slower one after up to
        // 72 hours. "Usual" is three times the average gap between leads over the four weeks before.
        $usual = Lead::where('lead_source_id', $s->id)->where('received_at', '>=', $lastLead->copy()->subDays(28))->where('received_at', '<=', $lastLead)->count();
        if ($usual >= self::BUSY_LEADS) {
            // the span the leads really cover (at least a week), so a source that started two weeks ago is not read as half as busy
            $first = Carbon::parse(Lead::where('lead_source_id', $s->id)->where('received_at', '>=', $lastLead->copy()->subDays(28))->min('received_at'));
            $gapHours = max(7 * 24, $first->diffInHours($lastLead)) / $usual;
            $quietHours = (int) min(self::QUIET_HOURS, max(24, ceil($gapHours * 3)));
            if ($lastLead->lt(now()->subHours($quietHours))) {
                $perWeek = max(1, (int) round($usual / 4));

                return ['state' => 'quiet', 'text' => __('No lead for :time. It usually brings about :count a week.', ['time' => $this->days($lastLead), 'count' => $perWeek]), 'problem' => true];
            }
        }

        return ['state' => 'ok', 'text' => __('Last lead :ago.', ['ago' => $lastLead->diffForHumans()]), 'problem' => false];
    }

    private function days($since): string
    {
        $d = (int) floor($since->diffInHours(now()) / 24);

        return $d >= 2 ? __(':count days', ['count' => $d]) : __(':count hours', ['count' => $since->diffInHours(now())]);
    }

    /** What went wrong, from the latest refused attempt, in plain words. */
    private function failureText(LeadSource $s): string
    {
        $d = WebhookDelivery::where('lead_source_id', $s->id)->where('outcome', 'not like', '%accepted')->where('outcome', 'not like', '%duplicate%')->latest('id')->first();
        $why = match (true) {
            ! $d => __('Its latest attempts were refused.'),
            str_contains($d->outcome, 'wrong_key') => __('Google Ads is sending the wrong key. Copy the key from this source into Google Ads again.'),
            str_contains($d->outcome, 'invalid_signature') || str_contains($d->outcome, 'expired') => __('The sender is signing its requests wrongly. Check the secret it uses.'),
            str_contains($d->outcome, 'wrong_site') => __('A website that is not on the allowed list tried to use the form.'),
            str_contains($d->outcome, 'needs_connection'), str_contains($d->outcome, 'fetch_failed') => $d->error ?: __('The Facebook connection needs attention. Paste a new access token.'),
            str_contains($d->outcome, 'plan_limit') => __('The monthly lead limit of your plan is reached, so new leads are refused.'),
            str_contains($d->outcome, 'read_only') || str_contains($d->outcome, 'trial_ended') => __('Your trial or plan has ended, so new leads are refused.'),
            str_contains($d->outcome, 'invalid') || str_contains($d->outcome, 'validation') => __('Leads are arriving without an email address or phone number.'),
            default => __('Its latest attempts were refused.'),
        };

        return __('Not working: :why :ago.', ['why' => $why, 'ago' => $s->last_failed_at->diffForHumans()]);
    }
}
