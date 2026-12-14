<?php

namespace App\Services\Leads;

use App\Models\FollowUp;
use App\Models\Lead;
use Illuminate\Support\Collection;

/**
 * The one thing that should happen next on an enquiry, worked out from plain rules (owner, reply deadline, follow-ups). It is not AI and not a
 * prediction: it only restates what the enquiry's own data already says, so a person can see at a glance what is waiting.
 */
final class NextAction
{
    /**
     * @param  Collection<int, FollowUp>  $openFollowUps  the lead's open follow-ups
     * @return array{text: string, urgent: bool}|null  null when nothing is waiting (a closed, spam, duplicate or erased enquiry)
     */
    public static function for(Lead $lead, Collection $openFollowUps): ?array
    {
        if ($lead->closed_at !== null || $lead->erased_at !== null || in_array($lead->status, [Lead::STATUS_SPAM, Lead::STATUS_DUPLICATE, Lead::STATUS_HELD], true)) {
            return null;
        }
        if ($lead->owner_id === null) {
            return ['text' => __('Give this enquiry an owner, so someone is responsible for the reply.'), 'urgent' => true];
        }
        if ($lead->awaitingFirstResponse()) {
            $due = $lead->first_response_due_at;
            if ($lead->sla_status === 'breached' || ($due !== null && $due->isPast())) {
                return ['text' => $due ? __('Reply now. The reply was due :when.', ['when' => $due->diffForHumans()]) : __('Reply now. The reply deadline has passed.'), 'urgent' => true];
            }

            return ['text' => $due ? __('Reply :when, before the deadline.', ['when' => $due->diffForHumans()]) : __('Send the first reply.'), 'urgent' => false];
        }
        $next = $openFollowUps->filter(fn (FollowUp $f) => $f->due_at !== null)->sortBy('due_at')->first();
        if ($next !== null) {
            $kind = __(FollowUp::KINDS[$next->kind] ?? 'Follow-up');
            if ($next->due_at->isPast()) {
                return ['text' => __('Follow-up overdue: :kind was due :when.', ['kind' => $kind, 'when' => $next->due_at->diffForHumans()]), 'urgent' => true];
            }

            return ['text' => __('Next: :kind :when.', ['kind' => $kind, 'when' => $next->due_at->diffForHumans()]), 'urgent' => false];
        }

        return ['text' => __('Nothing is scheduled. Add a follow-up so this enquiry does not go quiet.'), 'urgent' => false];
    }
}
