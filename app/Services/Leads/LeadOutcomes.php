<?php

namespace App\Services\Leads;

use App\Models\CallRecord;
use App\Models\Lead;
use App\Models\Meeting;
use App\Models\Message;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;

/**
 * Honest outcome tracking: what really happened after an enquiry arrived, as four separate steps that are never mixed up.
 *   auto      an automatic first message went out (never counts as contact)
 *   person    a person made first contact (the reply clock's first contact)
 *   answered  the customer answered: a message from them after our first message, or a call a person marked as a real conversation
 *   booked    a visit or meeting was booked (not cancelled), or a call was marked "Meeting agreed"
 * Every step has the time it happened, from records that already exist; nothing here is guessed or typed again.
 */
class LeadOutcomes
{
    public const STEPS = ['auto' => 'Automatic reply sent', 'person' => 'A person made contact', 'answered' => 'Customer answered', 'booked' => 'Visit or meeting booked'];

    private const TALKED = ['spoke', 'callback', 'not_interested', 'meeting_booked'];

    /** @return array{auto:?Carbon,person:?Carbon,answered:?Carbon,booked:?Carbon} */
    public function forLead(Lead $lead): array
    {
        return $this->forLeads(collect([$lead]))[$lead->id];
    }

    /**
     * @param  Collection<int,Lead>  $leads
     * @return array<int,array{auto:?Carbon,person:?Carbon,answered:?Carbon,booked:?Carbon}>  by lead id
     */
    public function forLeads(Collection $leads): array
    {
        $ids = $leads->pluck('id')->all();
        $out = [];
        foreach ($leads as $l) {
            $out[$l->id] = ['auto' => null, 'person' => $l->first_response_at, 'answered' => null, 'booked' => null];
        }
        if ($ids === []) {
            return $out;
        }

        $messages = Message::whereIn('lead_id', $ids)->orderBy('created_at')->get(['lead_id', 'direction', 'kind', 'status', 'created_at']);
        $firstOut = [];
        foreach ($messages as $m) {
            if ($m->direction === 'out' && $m->status !== 'failed') {
                $firstOut[$m->lead_id] ??= $m->created_at;
                if ($m->kind === 'auto') {
                    $out[$m->lead_id]['auto'] ??= $m->created_at;
                }
            }
        }
        foreach ($messages as $m) {
            $since = $this->earliest($firstOut[$m->lead_id] ?? null, $out[$m->lead_id]['person']);
            if ($m->direction === 'in' && $since && $m->created_at->gt($since)) {
                $out[$m->lead_id]['answered'] ??= $m->created_at;
            }
        }

        $calls = CallRecord::whereIn('lead_id', $ids)->whereIn('outcome', [...self::TALKED])->get(['lead_id', 'outcome', 'outcome_at', 'started_at']);
        foreach ($calls as $c) {
            $at = $c->outcome_at ?? $c->started_at;
            if ($at) {
                $out[$c->lead_id]['answered'] = $this->earliest($out[$c->lead_id]['answered'], $at);
                if ($c->outcome === 'meeting_booked') {
                    $out[$c->lead_id]['booked'] = $this->earliest($out[$c->lead_id]['booked'], $at);
                }
            }
        }

        foreach (Meeting::whereIn('lead_id', $ids)->where('status', '!=', 'cancelled')->get(['lead_id', 'created_at']) as $m) {
            $out[$m->lead_id]['booked'] = $this->earliest($out[$m->lead_id]['booked'], $m->created_at);
        }
        foreach ($out as $id => $s) {   // a booking is also the customer answering
            if ($s['booked'] && ! $s['answered']) {
                $out[$id]['answered'] = $s['booked'];
            }
        }

        return $out;
    }

    /**
     * Counts for a set of enquiries, in total and per source.
     *
     * @param  Collection<int,Lead>  $leads  with "source" loaded
     * @return array{total:array<string,int>,sources:list<array{name:string,counts:array<string,int>}>}
     */
    public function summary(Collection $leads): array
    {
        $steps = $this->forLeads($leads);
        $blank = ['received' => 0, 'auto' => 0, 'person' => 0, 'answered' => 0, 'booked' => 0];
        $total = $blank;
        $bySource = [];
        foreach ($leads as $l) {
            $key = $l->source?->name ?? 'Other';
            $bySource[$key] ??= $blank;
            foreach (['received' => true] + array_map(fn ($v) => $v !== null, $steps[$l->id]) as $step => $done) {
                if ($done) {
                    $total[$step]++;
                    $bySource[$key][$step]++;
                }
            }
        }
        arsort($bySource);
        uasort($bySource, fn ($a, $b) => $b['received'] <=> $a['received']);

        return ['total' => $total, 'sources' => collect($bySource)->map(fn ($c, $name) => ['name' => $name, 'counts' => $c])->values()->all()];
    }

    private function earliest(?Carbon $a, ?Carbon $b): ?Carbon
    {
        return $a && $b ? ($a->lt($b) ? $a : $b) : ($a ?? $b);
    }
}
