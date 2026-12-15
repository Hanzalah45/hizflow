<?php

namespace App\Services\Leads;

use App\Services\Engage\EngageSettings;

/**
 * Reads an enquiry's message for the emergency words the workspace keeps under Response time ("burst pipe", "locked out").
 * Whole words only ("burst" does not match "bursting"), and the longest phrase wins, so the history says "burst pipe" rather than
 * "burst". Plain rules, no AI: a person can read why it fired, and change the list.
 */
class EmergencyDetector
{
    public function __construct(private readonly EngageSettings $settings) {}

    /** @return string|null the matched word or phrase, or null when the message is not an emergency (or the feature is off) */
    public function detect(?string $message): ?string
    {
        $text = mb_strtolower(trim((string) $message));
        if ($text === '' || ! $this->settings->emergencyEnabled()) {
            return null;
        }
        // A message that says it is not urgent is not an emergency, whatever else it mentions ("no heating problem, just a quote").
        if (preg_match('/\b(not urgent|non-urgent|no rush|no hurry|not an emergency|no emergency|just a quote|only a quote|no problem)\b/u', $text)) {
            return null;
        }
        $words = $this->settings->emergencyWords();
        usort($words, fn ($a, $b) => mb_strlen($b) <=> mb_strlen($a));
        foreach ($words as $word) {
            $pattern = '/(?<![\p{L}\p{N}])'.str_replace(' ', '\\s+', preg_quote($word, '/')).'(?![\p{L}\p{N}])/u';
            if (preg_match_all($pattern, $text, $hits, PREG_OFFSET_CAPTURE)) {
                foreach ($hits[0] as [, $at]) {
                    // "not a burst pipe", "no flooding": a word just before it says the opposite
                    if (! preg_match("/\\b(not|no|never|isn't|wasn't|isn’t|wasn’t)\\s+(a\\s+|an\\s+|any\\s+)?$/u", substr($text, 0, $at))) {
                        return $word;
                    }
                }
            }
        }

        return null;
    }
}
