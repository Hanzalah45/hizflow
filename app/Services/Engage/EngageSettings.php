<?php

namespace App\Services\Engage;

use App\Models\Setting;
use App\Support\CurrentWorkspace;
use App\Support\Postcode;

/** Admin-editable response SLA, business hours and auto-reply settings; the config file supplies the defaults. */
class EngageSettings
{
    public function slaMinutes(string $tier): int
    {
        return $this->int("sla.minutes.{$tier}", (int) config("hizflow.sla.minutes.{$tier}", config('hizflow.sla.minutes.cold')));
    }

    public function fastTrackMinutes(): int
    {
        return $this->int('sla.fast_track_minutes', (int) config('hizflow.sla.fast_track_minutes'));
    }

    public function secondLevelMinutes(): int
    {
        return $this->int('sla.second_level_minutes', (int) config('hizflow.sla.second_level_minutes'));
    }

    /** At the first missed deadline, move the lead to the next best owner (the default), or leave it with its owner and only alert. */
    public function reassignOnMiss(): bool
    {
        return (bool) ((int) (Setting::get('sla.reassign_on_miss') ?? 1));
    }

    public function managerEmail(): string
    {
        return (string) (Setting::get('sla.manager_email') ?: config('hizflow.sla.manager_email'));
    }

    /** @return array{enabled:bool,start:string,end:string,days:list<int>,timezone:string} */
    public function businessHours(): array
    {
        $d = config('hizflow.sla.business_hours');
        $days = Setting::get('sla.hours.days');

        return [
            'enabled' => (bool) ((int) (Setting::get('sla.hours.enabled') ?? (int) $d['enabled'])),
            'start' => (string) (Setting::get('sla.hours.start') ?: $d['start']),
            'end' => (string) (Setting::get('sla.hours.end') ?: $d['end']),
            'days' => $days === null ? $d['days'] : ($days === '' ? [] : array_values(array_map('intval', explode(',', $days)))),
            'timezone' => (string) (Setting::get('sla.hours.timezone') ?: (app(CurrentWorkspace::class)->get()?->timezone ?: ($d['timezone'] ?: config('app.timezone')))),
        ];
    }

    /** @return list<string> days (Y-m-d) the business is closed (holidays): no working minutes count on them, even on a working weekday */
    public function closedDates(): array
    {
        return array_values(array_filter(array_map('trim', explode(',', (string) Setting::get('sla.closed_dates')))));
    }

    public function emergencyEnabled(): bool
    {
        return (bool) ((int) (Setting::get('emergency.enabled') ?? (int) config('hizflow.sla.emergency.enabled')));
    }

    /** Minutes to first contact for an emergency, counted around the clock. */
    public function emergencyMinutes(): int
    {
        return $this->int('emergency.minutes', (int) config('hizflow.sla.emergency.minutes'));
    }

    /** @return list<string> the words and phrases that mark a message as an emergency, lower case */
    public function emergencyWords(): array
    {
        $saved = Setting::get('emergency.words');
        $words = $saved === null ? (array) config('hizflow.sla.emergency.words') : explode("\n", (string) $saved);

        return array_values(array_unique(array_filter(array_map(fn ($w) => mb_strtolower(trim((string) $w)), $words), fn ($w) => $w !== '')));
    }

    /** The owner who takes emergencies first, if one is set. */
    public function onDutyOwnerId(): ?int
    {
        $id = Setting::get('emergency.on_duty_owner_id');

        return filled($id) && ctype_digit((string) $id) ? (int) $id : null;
    }

    /**
     * Area deadlines: one rule per line, "M, SK4 = 10" (these postcode areas get a 10-minute deadline). The first rule that matches wins.
     *
     * @return list<array{areas:list<string>,minutes:int}>
     */
    public function areaDeadlines(): array
    {
        $rules = [];
        foreach (preg_split('/\R/u', (string) Setting::get('sla.area_deadlines')) as $line) {
            if (preg_match('/^\s*([A-Za-z0-9 ,]+?)\s*=\s*(\d{1,4})\s*$/', $line, $m)) {
                $areas = array_values(array_filter(array_map(fn ($a) => strtoupper(trim($a)), explode(',', $m[1]))));
                if ($areas) {
                    $rules[] = ['areas' => $areas, 'minutes' => (int) $m[2]];
                }
            }
        }

        return $rules;
    }

    /** The area deadline for a postcode, and the area that matched, or null. @return array{area:string,minutes:int}|null */
    public function areaDeadlineFor(?string $postcode): ?array
    {
        if (! $postcode) {
            return null;
        }
        foreach ($this->areaDeadlines() as $rule) {
            foreach ($rule['areas'] as $area) {
                if (Postcode::inArea($postcode, $area)) {
                    return ['area' => $area, 'minutes' => $rule['minutes']];
                }
            }
        }

        return null;
    }

    public function autoReplyEnabled(): bool
    {
        return (bool) ((int) (Setting::get('messaging.auto_reply') ?? (int) config('hizflow.messaging.auto_reply')));
    }

    public function brand(): string
    {
        return (string) (Setting::get('messaging.brand') ?: config('hizflow.messaging.brand'));
    }

    /** @param  array<string,string|int|null>  $values  keys as stored, e.g. "sla.minutes.hot" */
    public function save(array $values): void
    {
        foreach ($values as $key => $value) {
            Setting::put($key, $value === null ? null : (string) $value);
        }
    }

    private function int(string $key, int $default): int
    {
        $v = Setting::get($key);

        return $v !== null && $v !== '' && ctype_digit((string) $v) ? (int) $v : $default;
    }
}
