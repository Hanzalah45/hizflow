<?php

namespace App\Support;

use App\Models\Lead;
use Carbon\CarbonInterface;

/**
 * The one plain sentence that tells a person what to do about a lead: who is waiting, how long, who owns it, what to do now.
 * Used on Today and on the lead page so the product speaks the same way in both places.
 */
class ActionLine
{
    public static function for(Lead $lead, ?CarbonInterface $due, ?CarbonInterface $now = null): string
    {
        $now ??= now();
        $first = trim((string) $lead->first_name) !== '' ? trim((string) $lead->first_name) : $lead->fullName();
        $owner = $lead->owner?->name;
        $action = $lead->phone ? __('Call') : __('Email');
        $ownership = $owner ? __(':name owns this lead.', ['name' => $owner]) : __('Nobody owns this lead yet.');

        if ($lead->isClosed()) {
            if ($lead->erased_at !== null) {
                return __('This person asked for their data to be erased. Nothing more to do here: it stays in your counts and reply times only.');
            }

            return __(':name is closed: :reason. Reopen it if the conversation starts again.', ['name' => $first, 'reason' => __(Lead::closeLabel($lead->closed_reason))]);
        }
        if ($lead->first_response_at !== null) {
            // "ago", never "before": a time measured against the moment of reading, not against some other event.
            return __(':name was answered :ago.', ['name' => $first, 'ago' => $lead->first_response_at->diffForHumans($now, ['syntax' => CarbonInterface::DIFF_RELATIVE_TO_NOW])]);
        }
        if ($due === null) {
            return __(':name has not been contacted yet.', ['name' => $first]).' '.$ownership.' '.__(':action when you can.', ['action' => $action]);
        }
        $span = $due->diffForHumans($now, ['syntax' => CarbonInterface::DIFF_ABSOLUTE, 'parts' => 2, 'join' => ' ']);

        return ($due->lt($now)
            ? __(':name is :span overdue.', ['name' => $first, 'span' => $span])
            : __(':name should hear back within :span.', ['name' => $first, 'span' => $span])).' '.$ownership.' '.__(':action now.', ['action' => $action]);
    }
}
