<?php

namespace App\Services\Meetings;

use App\Models\Meeting;
use App\Models\OutboxMessage;
use App\Support\Say;
use App\Support\WorkspaceTime;

/** Run by the scheduler, inside one workspace. Once per meeting (again after it is moved), the owner gets an alert shortly before it starts. */
class MeetingReminders
{
    public function __construct(private readonly WorkspaceTime $time) {}

    public static function leadMinutes(): int
    {
        return max(5, (int) config('hizflow.meeting_reminder_minutes', 60));
    }

    public function run(): int
    {
        $count = 0;
        Meeting::with(['lead', 'owner'])->where('status', 'scheduled')->whereNull('reminded_at')->where('starts_at', '>', now())->where('starts_at', '<=', now()->addMinutes(self::leadMinutes()))->limit(200)->get()->each(function (Meeting $m) use (&$count) {
            $m->update(['reminded_at' => now()]);
            $told = (bool) $m->owner?->email;
            $m->lead->record('meeting_reminder', Say::t('":title" starts at :time.', ['title' => $m->title, 'time' => $this->time->show($m->starts_at, 'H:i')])
                ->and($told ? Say::t('The owner was told (recorded in the outbox).') : Say::t('Nobody was told: the meeting has no owner with an email address.')));
            if ($told) {
                $lead = $m->lead;
                $lines = array_filter([
                    "\"{$m->title}\" starts at ".$this->time->show($m->starts_at).'.',
                    $m->location ? "Where: {$m->location}" : null,
                    '',
                    'With: '.$lead->fullName(),
                    $lead->phone ? 'Phone: '.$lead->phone : null,
                    $lead->email ? 'Email: '.$lead->email : null,
                    'Open: '.route('leads.focus', $lead->uuid),
                ], fn ($l) => $l !== null);
                OutboxMessage::create(['lead_id' => $m->lead_id, 'channel' => 'email', 'recipient' => $m->owner->email, 'subject' => "Meeting soon: {$lead->fullName()}", 'body' => implode("\n", $lines)]);
            }
            $count++;
        });

        return $count;
    }
}
