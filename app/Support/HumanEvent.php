<?php

namespace App\Support;

/**
 * The activity list is history for a person, not a log for an engineer. This turns the system's event sentences into plain ones
 * and drops internal ids. The original event stays in the database and on the classic lead page.
 */
class HumanEvent
{
    /** A CRM error with the web-status numbers taken out: "(503)" and "(422: ...)" mean nothing to a business owner. */
    public static function crmError(?string $message): string
    {
        $m = trim((string) $message);
        $rules = [
            '/CRM server error \(\d+\) while saving the (\w+)\.?/i' => fn ($x) => __('Your CRM had a problem while saving the :what. We will try again.', ['what' => __($x[1])]),
            '/CRM rate limit reached while saving the (\w+)\.?/i' => fn ($x) => __('Your CRM asked us to slow down. We will try again.'),
            '/CRM rejected the credentials \(\d+\)\.?/i' => fn ($x) => __('Your CRM did not accept the saved login. Reconnect it in Settings.'),
            '/CRM answered \d+ without an id for the (\w+)\.?/i' => fn ($x) => __('Your CRM replied without confirming it saved the :what.', ['what' => __($x[1])]),
            '/CRM rejected the (\w+) \(\d+(?:: (.*?))?\)\.?/i' => fn ($x) => __('Your CRM did not accept the :what.', ['what' => __($x[1])]).(isset($x[2]) && $x[2] !== '' ? ' '.$x[2] : ''),
        ];

        return trim((string) preg_replace_callback_array($rules, $m));
    }

    public static function text(string $message): string
    {
        $m = trim($message);

        $rules = [
            '/^Still no first contact after the second deadline.*$/i' => fn ($m) => __('Still nobody has contacted them. The manager was alerted again.'),
            '/^CRM contact owner updated.*$/i' => fn ($m) => __('The owner was updated in your CRM.'),
            '/^Reassigned from (.+?) to (.+?) by ([^.(]+)\.(.*)$/i' => fn ($m) => __('Moved from :from to :to by :by.', ['from' => $m[1], 'to' => $m[2], 'by' => $m[3]]).$m[4],
            '/^Reassigned from (.+?) to (.+?)(?: \(.*)?$/i' => fn ($m) => __('Moved from :from to :to.', ['from' => $m[1], 'to' => $m[2]]),
            '/^Saved to the CRM.*$/i' => fn ($m) => __('Saved to your CRM.'),
            '/^Another submission arrived from the same person.*$/i' => fn ($m) => __('They wrote again.'),
            '/^(.+?): covers .+, handles .+, no leads yet today\.?$/i' => fn ($m) => __('Routed to :name, who covers this region and customer type.', ['name' => $m[1]]),
            '/^Scored \d+ \(hot\)\.?$/i' => fn ($m) => __('Rated high priority.'),
            '/^Scored \d+ \(warm\)\.?$/i' => fn ($m) => __('Rated medium priority.'),
            '/^Scored \d+ \(cold\)\.?$/i' => fn ($m) => __('Rated low priority.'),
        ];
        foreach ($rules as $pattern => $replacement) {
            if (preg_match($pattern, $m, $match)) {
                return $replacement($match);
            }
        }

        // Any internal id such as ct_abc123 or dl_xyz in brackets is noise for a person.
        return trim(preg_replace('/\s*\((?:[^)]*\b(?:ct|dl)_[a-z0-9]+[^)]*)\)/i', '', $m));
    }
}
