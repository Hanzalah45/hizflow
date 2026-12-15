<?php

namespace App\Services\Leads;

use App\Models\Lead;
use App\Models\Owner;
use App\Models\Setting;
use App\Services\Engage\EngageSettings;
use App\Support\Postcode;
use App\Support\ReservedAddress;
use App\Support\WorkspaceTime;

/**
 * Picks the owner for a lead.
 *   1. only active owners who are not away and have capacity left today
 *   1b. with a postcode: owners whose areas include it; owners tied to other areas are left out
 *   2. owners covering the lead's country (an owner with no regions covers anywhere); if none match, owners covering anywhere
 *   3. owners handling the lead's segment (hot leads and senior titles are "enterprise", the rest "smb"); if none match, keep step 2
 *   4. the owner with the fewest leads routed today, ties broken by id (even load, stable order)
 *   5. if nobody qualifies, the backup owner (set under Owners) if they are active and not away
 */
class LeadRouter
{
    /**
     * @param  list<int>  $exclude  owner ids that must not be picked (used when escalating a missed first response)
     * @return array{owner:?Owner,reason:string}
     */
    public function choose(Lead $lead, array $exclude = []): array
    {
        // An emergency goes to the on-duty person first, whatever their region or daily load, as long as they are working (active and
        // not away). If they miss the deadline they are excluded here, and the normal rules pick the next person.
        if ($lead->emergency && ($id = app(EngageSettings::class)->onDutyOwnerId()) && ! in_array($id, $exclude, true)) {
            $onDuty = Owner::find($id);
            if ($onDuty && $onDuty->active && ! $onDuty->isAway()) {
                return ['owner' => $onDuty, 'reason' => "Emergency, so it went to the on-duty person, {$onDuty->name}."];
            }
        }

        $choice = $this->chooseByRules($lead, $exclude);
        if ($choice['owner'] !== null) {
            return $choice;
        }

        // Nobody matched or everybody is busy: the backup owner, if one is set, so a lead is never left without a person. It ignores region,
        // customer type and the daily limit: its whole job is to take what nobody else can. A person who is paused or away is never chosen.
        $fallback = $this->catchAll();
        if ($fallback !== null && ! in_array($fallback->id, $exclude, true)) {
            return ['owner' => $fallback, 'reason' => "{$choice['reason']} The lead went to the backup owner, {$fallback->name}."];
        }

        return ['owner' => null, 'reason' => "{$choice['reason']} The lead is unassigned."];
    }

    /** The backup owner as chosen under Owners, whether or not they can take a lead right now. */
    public function configuredCatchAll(): ?Owner
    {
        $id = Setting::get('routing.fallback_owner_id');

        return filled($id) && ctype_digit((string) $id) ? Owner::find((int) $id) : null;
    }

    /** The backup owner, only if they can really take a lead now: active and not away. */
    public function catchAll(): ?Owner
    {
        $owner = $this->configuredCatchAll();

        return $owner && $owner->active && ! $owner->isAway() ? $owner : null;
    }

    /** @return array{owner:?Owner,reason:string} */
    private function chooseByRules(Lead $lead, array $exclude): array
    {
        $segment = $this->segment($lead);
        $practice = str_starts_with((string) $lead->external_id, 'sample-');

        $load = Lead::whereNotNull('owner_id')->where('routed_at', '>=', app(WorkspaceTime::class)->startOfToday())
            ->selectRaw('owner_id, count(*) as total')->groupBy('owner_id')->pluck('total', 'owner_id');

        $pool = Owner::where('active', true)->orderBy('id')->get()
            ->filter(fn (Owner $o) => ! in_array($o->id, $exclude, true) && ! $o->isAway() && ($load[$o->id] ?? 0) < $o->capacity_per_day)
            // The practice team (sample owners) only ever takes practice leads, never a real enquiry.
            ->filter(fn (Owner $o) => $practice || ! ReservedAddress::is($o->email));

        if ($pool->isEmpty()) {
            return ['owner' => null, 'reason' => 'Nobody is available right now (paused, away, or at the daily limit).'];
        }

        // Area rules come first: with a known postcode, owners whose areas include it are the candidates, and owners tied to other
        // areas are left out. Owners with no areas are the fallback, through the country and customer type steps below.
        if ($lead->postcode) {
            $byArea = $pool->filter(fn (Owner $o) => collect($o->areaList())->contains(fn ($a) => Postcode::inArea($lead->postcode, $a)));
            if ($byArea->isNotEmpty()) {
                $owner = $byArea->sort(fn (Owner $a, Owner $b) => [$load[$a->id] ?? 0, $a->id] <=> [$load[$b->id] ?? 0, $b->id])->first();
                $area = collect($owner->areaList())->first(fn ($a) => Postcode::inArea($lead->postcode, $a));

                return ['owner' => $owner, 'reason' => "{$owner->name}: covers area {$area} (postcode ".Postcode::display($lead->postcode)."), {$this->loadNote($load[$owner->id] ?? 0)}."];
            }
            $pool = $pool->filter(fn (Owner $o) => $o->areaList() === []);
            if ($pool->isEmpty()) {
                return ['owner' => null, 'reason' => 'No owner covers postcode '.Postcode::display($lead->postcode).'.'];
            }
        }

        $country = $lead->country;
        $byRegion = $pool->filter(fn (Owner $o) => $country !== null && in_array($country, $o->regionList(), true));
        $regionNote = 'covers '.($country ?? 'unknown country');
        if ($byRegion->isEmpty()) {
            $byRegion = $pool->filter(fn (Owner $o) => $o->regionList() === []);
            $regionNote = 'covers any region';
        }
        if ($byRegion->isEmpty()) {
            return ['owner' => null, 'reason' => 'No owner covers '.($country ?? 'an unknown country').'.'];
        }

        $bySegment = $byRegion->filter(fn (Owner $o) => $o->segmentList() === [] || in_array($segment, $o->segmentList(), true));
        $segmentNote = $bySegment->isEmpty() ? 'segment not matched, region only' : "handles {$segment}";
        $candidates = $bySegment->isEmpty() ? $byRegion : $bySegment;

        $owner = $candidates->sort(fn (Owner $a, Owner $b) => [$load[$a->id] ?? 0, $a->id] <=> [$load[$b->id] ?? 0, $b->id])->first();

        return ['owner' => $owner, 'reason' => "{$owner->name}: {$regionNote}, {$segmentNote}, {$this->loadNote($load[$owner->id] ?? 0)}."];
    }

    public function segment(Lead $lead): string
    {
        $title = strtolower((string) $lead->job_title);
        $senior = collect(config('hizflow.seniority_keywords'))->contains(fn ($k) => $title !== '' && str_contains($title, $k));

        return ($lead->tier === 'hot' || $senior) ? 'enterprise' : 'smb';
    }

    private function loadNote(int $today): string
    {
        return $today === 0 ? 'no leads yet today' : "{$today} lead".($today === 1 ? '' : 's').' today';
    }
}
