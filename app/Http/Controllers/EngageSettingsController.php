<?php

namespace App\Http\Controllers;

use App\Models\Owner;
use App\Models\Setting;
use App\Services\Engage\EngageSettings;
use App\Support\CurrentWorkspace;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

/** Response SLA (deadlines, business hours, escalation) and instant-reply settings. Only admins can change them. */
class EngageSettingsController extends Controller
{
    public function edit(EngageSettings $settings): View
    {
        return view('engage.settings', [
            'tiers' => ['hot', 'warm', 'cold'],
            'minutes' => collect(['hot', 'warm', 'cold'])->mapWithKeys(fn ($t) => [$t => $settings->slaMinutes($t)])->all(),
            'fast' => $settings->fastTrackMinutes(),
            'second' => $settings->secondLevelMinutes(),
            'manager' => $settings->managerEmail(),
            'hours' => $settings->businessHours(),
            'closed' => implode("\n", $settings->closedDates()),
            'autoReply' => $settings->autoReplyEnabled(),
            'brand' => $settings->brand(),
            'emergency' => [
                'enabled' => $settings->emergencyEnabled(), 'minutes' => $settings->emergencyMinutes(),
                'words' => implode("\n", $settings->emergencyWords()), 'on_duty' => $settings->onDutyOwnerId(),
            ],
            'areaDeadlines' => (string) Setting::get('sla.area_deadlines'),
            'owners' => Owner::where('active', true)->orderBy('name')->get(['id', 'name']),
        ]);
    }

    public function update(Request $request, EngageSettings $settings): RedirectResponse
    {

        $extra = [];   // errors found by the checks below, shown together with the field rules, each under its own field

        if ($request->boolean('hours_enabled') && empty($request->input('hours_days'))) {
            $extra['hours_days'] ??= 'Pick at least one working day, or switch business hours off.';
        }

        // Closed days: one date per line (commas and spaces also work), each as YYYY-MM-DD and a real calendar day.
        $closed = [];
        foreach (preg_split('/[\s,;]+/', trim((string) $request->input('closed_dates', '')), -1, PREG_SPLIT_NO_EMPTY) as $day) {
            if (! preg_match('/^(\d{4})-(\d{2})-(\d{2})$/', $day, $m) || ! checkdate((int) $m[2], (int) $m[3], (int) $m[1])) {
                $extra['closed_dates'] ??= "“{$day}” is not a date. Write each closed day as YYYY-MM-DD, for example 2026-12-25.";

                continue;
            }
            $closed[$day] = $day;
        }
        if (count($closed) > 120) {
            $extra['closed_dates'] ??= 'That is more than 120 closed days. Keep this list to the days that matter this year.';
        }
        ksort($closed);

        // Emergency words: one word or short phrase per line, letters, numbers, spaces, hyphens and apostrophes, 2 to 40 characters each.
        $words = [];
        foreach (preg_split('/\R/u', (string) $request->input('emergency_words', '')) as $line) {
            $word = mb_strtolower(trim(preg_replace('/\s+/u', ' ', $line)));
            if ($word === '') {
                continue;
            }
            if (mb_strlen($word) < 2 || mb_strlen($word) > 40 || ! preg_match("/^[\\p{L}\\p{N}][\\p{L}\\p{N} '’-]*$/u", $word)) {
                $extra['emergency_words'] ??= "“{$word}” cannot be used. Write one word or short phrase per line, 2 to 40 letters, numbers, spaces, hyphens or apostrophes.";

                continue;
            }
            $words[$word] = $word;
        }
        if (count($words) > 100) {
            $extra['emergency_words'] ??= 'Keep the list to 100 words or phrases.';
        }
        // Area deadlines: one rule per line, "M, SK4 = 10". Areas are postcode areas or districts (letters and digits, up to 8), minutes 1 to 10,080.
        $areaRules = [];
        $seenAreas = [];
        foreach (preg_split('/\R/u', (string) $request->input('area_deadlines', '')) as $n => $line) {
            if (trim($line) === '') {
                continue;
            }
            if (! preg_match('/^\s*([A-Za-z0-9 ,]+?)\s*=\s*(\d{1,5})\s*$/', $line, $m)) {
                $extra['area_deadlines'] ??= 'Line '.($n + 1).' is not a rule. Write areas, then = and the minutes, for example: M, SK4 = 10';

                continue;
            }
            $areas = array_values(array_filter(array_map(fn ($a) => strtoupper(preg_replace('/\s+/', '', $a)), explode(',', $m[1]))));
            foreach ($areas as $a) {
                if (! preg_match('/^[A-Z0-9]{1,8}$/', $a)) {
                    $extra['area_deadlines'] ??= "“{$a}” on line ".($n + 1).' is not a postcode area. Use letters and digits only, up to 8, for example M or SK4.';

                    continue 2;
                }
            }
            $minutes = (int) $m[2];
            if ($areas === [] || $minutes < 1 || $minutes > 10080) {
                $extra['area_deadlines'] ??= 'Line '.($n + 1).' needs at least one area and 1 to 10,080 minutes.';

                continue;
            }
            foreach ($areas as $a) {
                if (isset($seenAreas[$a])) {
                    $extra['area_deadlines'] ??= "“{$a}” is in more than one rule (lines {$seenAreas[$a]} and ".($n + 1).'). Keep each area in one rule.';
                }
                $seenAreas[$a] ??= $n + 1;
            }
            $areaRules[] = implode(', ', $areas).' = '.$minutes;
        }
        if (count($areaRules) > 50) {
            $extra['area_deadlines'] ??= 'Keep the list to 50 rules.';
        }

        $withEmergency = $request->has('emergency_minutes');   // the form always sends it; an older client that does not leaves emergencies as they are
        if ($withEmergency && $request->boolean('emergency_enabled') && $words === []) {
            $extra['emergency_words'] ??= 'Add at least one word, or switch emergencies off.';
        }

        $validator = Validator::make($request->all(), [
            'minutes_hot' => ['required', 'integer', 'min:1', 'max:1440'], 'minutes_warm' => ['required', 'integer', 'min:1', 'max:2880', 'gte:minutes_hot'],
            'minutes_cold' => ['required', 'integer', 'min:1', 'max:10080', 'gte:minutes_warm'], 'fast_track_minutes' => ['required', 'integer', 'min:1', 'max:240', 'lte:minutes_hot'],
            'second_level_minutes' => ['required', 'integer', 'min:1', 'max:1440'], 'manager_email' => ['required', 'email', 'max:190'],
            'hours_start' => ['required', 'date_format:H:i'], 'hours_end' => ['required', 'date_format:H:i', 'after:hours_start'],
            'hours_days' => ['nullable', 'array'], 'hours_days.*' => ['integer', 'between:1,7'],
            'hours_timezone' => ['required', 'timezone'], 'brand' => ['required', 'string', 'max:60'],
            'closed_dates' => ['nullable', 'string', 'max:4000'],
            'emergency_minutes' => ['nullable', 'integer', 'min:1', 'max:60'],
            'area_deadlines' => ['nullable', 'string', 'max:3000'],
            'emergency_words' => ['nullable', 'string', 'max:3000'],
            'on_duty_owner_id' => ['nullable', 'integer', Rule::exists('owners', 'id')->where('workspace_id', app(CurrentWorkspace::class)->id())],
        ], [
            'hours_end.after' => 'The end of the working day must be after the start.',
            'minutes_warm.gte' => 'The warm deadline cannot be shorter than the hot one.',
            'minutes_cold.gte' => 'The cold deadline cannot be shorter than the warm one.',
            'fast_track_minutes.lte' => 'The fast-track deadline cannot be longer than the hot one.',
        ], [
            // what a person sees in an error is the name of the field they filled in, not the name of the setting
            'minutes_hot' => 'hot lead deadline (minutes)', 'minutes_warm' => 'warm lead deadline (minutes)', 'minutes_cold' => 'cold lead deadline (minutes)',
            'fast_track_minutes' => 'fast-track deadline (minutes)', 'second_level_minutes' => 'second deadline (minutes)', 'manager_email' => 'manager email address',
            'hours_start' => 'start of the working day', 'hours_end' => 'end of the working day', 'hours_timezone' => 'working hours time zone', 'brand' => 'name used in messages', 'closed_dates' => 'closed days',
            'emergency_minutes' => 'emergency deadline (minutes)', 'emergency_words' => 'emergency words', 'on_duty_owner_id' => 'on-duty person', 'area_deadlines' => 'area deadlines',
        ]);
        $validator->after(function ($v) use (&$extra) {
            foreach ($extra as $field => $message) {
                if (! $v->errors()->has($field)) {
                    $v->errors()->add($field, $message);
                }
            }
        });
        $data = $validator->validate();

        $settings->save([
            'sla.minutes.hot' => $data['minutes_hot'], 'sla.minutes.warm' => $data['minutes_warm'], 'sla.minutes.cold' => $data['minutes_cold'],
            'sla.fast_track_minutes' => $data['fast_track_minutes'], 'sla.second_level_minutes' => $data['second_level_minutes'],
            'sla.manager_email' => $data['manager_email'],
            'sla.hours.enabled' => $request->boolean('hours_enabled') ? 1 : 0,
            'sla.hours.start' => $data['hours_start'], 'sla.hours.end' => $data['hours_end'],
            'sla.hours.days' => implode(',', $data['hours_days'] ?? []), 'sla.hours.timezone' => $data['hours_timezone'],
            'sla.closed_dates' => implode(',', $closed),
            'messaging.auto_reply' => $request->boolean('auto_reply') ? 1 : 0, 'messaging.brand' => $data['brand'],
        ] + ($request->has('area_deadlines') ? ['sla.area_deadlines' => implode("\n", $areaRules)] : []) + ($withEmergency ? [
            'emergency.enabled' => $request->boolean('emergency_enabled') ? 1 : 0, 'emergency.minutes' => $data['emergency_minutes'] ?? $settings->emergencyMinutes(),
            'emergency.words' => implode("\n", $words), 'emergency.on_duty_owner_id' => $data['on_duty_owner_id'] ?? null,
        ] : []));

        return redirect()->route('engage.settings')->with('status', __('Response time settings saved. New leads use them straight away.'));
    }
}
