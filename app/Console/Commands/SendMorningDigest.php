<?php

namespace App\Console\Commands;

use App\Models\FollowUp;
use App\Models\Lead;
use App\Models\Meeting;
use App\Models\Owner;
use App\Models\OutboxMessage;
use App\Models\Setting;
use App\Models\Workspace;
use App\Support\CurrentWorkspace;
use App\Support\WorkspaceTime;
use Illuminate\Console\Command;

/**
 * The morning list: one short email per person, early in their working morning, with what needs them today. Enquiries still
 * waiting for first contact (overdue first), follow-ups due today or already late, and today's visits and meetings. Nobody gets an
 * empty email, a person who is away gets nothing, and nobody gets two in one day. A workspace can switch it off under Alerts.
 */
class SendMorningDigest extends Command
{
    protected $signature = 'leads:morning-digest {--force : send now whatever the hour}';

    protected $description = 'Email each lead owner their morning list: enquiries waiting for first contact, follow-ups due, and today\'s meetings.';

    public const SUBJECT = 'Your morning list';

    public function handle(CurrentWorkspace $current): int
    {
        $sent = 0;
        Workspace::query()->where('status', 'active')->whereHas('memberships')->each(function (Workspace $workspace) use ($current, &$sent) {
            if ($workspace->isReadOnly()) {
                return;
            }
            $current->runAs($workspace, function () use (&$sent) {
                if (! (bool) ((int) (Setting::get('digest.enabled') ?? 1))) {
                    return;
                }
                $time = app(WorkspaceTime::class);
                $local = now($time->zone());
                if (! $this->option('force') && ! ($local->hour >= 7 && $local->hour < 11)) {
                    return;
                }
                $dayStart = $local->copy()->startOfDay()->utc();
                $dayEnd = $local->copy()->endOfDay()->utc();

                Owner::where('active', true)->whereNotNull('email')->get()->each(function (Owner $owner) use ($dayStart, $dayEnd, $time, &$sent) {
                    if ($owner->isAway()) {
                        return;
                    }
                    if (OutboxMessage::where('channel', 'email')->where('recipient', $owner->email)->where('subject', 'like', self::SUBJECT.'%')->where('created_at', '>=', $dayStart)->exists()) {
                        return;
                    }

                    $waiting = Lead::where('owner_id', $owner->id)->whereNull('closed_at')->whereNull('first_response_at')->whereNotNull('first_response_due_at')
                        ->whereNotIn('status', [Lead::STATUS_SPAM, Lead::STATUS_DUPLICATE, Lead::STATUS_HELD])
                        ->orderBy('first_response_due_at')->limit(50)->get();
                    $tasks = FollowUp::with('lead')->where('owner_id', $owner->id)->where('status', 'open')->where('due_at', '<=', $dayEnd)->orderBy('due_at')->limit(50)->get();
                    $meetings = Meeting::with('lead')->where('owner_id', $owner->id)->where('status', 'scheduled')->whereBetween('starts_at', [$dayStart, $dayEnd])->orderBy('starts_at')->get();
                    if ($waiting->isEmpty() && $tasks->isEmpty() && $meetings->isEmpty()) {
                        return;
                    }

                    $overdue = $waiting->filter(fn (Lead $l) => $l->first_response_due_at->isPast());
                    $lateTasks = $tasks->filter(fn (FollowUp $f) => $f->due_at->lt($dayStart));
                    $parts = array_filter([
                        $waiting->isNotEmpty() ? $waiting->count().' waiting'.($overdue->isNotEmpty() ? ' ('.$overdue->count().' overdue)' : '') : null,
                        $tasks->isNotEmpty() ? $tasks->count().' follow-up'.($tasks->count() === 1 ? '' : 's') : null,
                        $meetings->isNotEmpty() ? $meetings->count().' meeting'.($meetings->count() === 1 ? '' : 's') : null,
                    ]);
                    $subject = self::SUBJECT.': '.implode(', ', $parts);

                    $body = ["Good morning {$owner->name}. Here is what needs you today."];
                    if ($waiting->isNotEmpty()) {
                        $body[] = "\nWAITING FOR FIRST CONTACT";
                        foreach ($waiting->take(15) as $l) {
                            $due = $l->first_response_due_at;
                            $body[] = '- '.$l->fullName().($l->emergency ? ' [EMERGENCY]' : '').': '.($due->isPast() ? 'overdue since '.$time->show($due, 'j M, H:i') : 'reply by '.$time->show($due, 'H:i')).' '.route('leads.focus', $l->uuid);
                        }
                        if ($waiting->count() > 15) {
                            $body[] = '...and '.($waiting->count() - 15).' more.';
                        }
                    }
                    if ($tasks->isNotEmpty()) {
                        $body[] = "\nFOLLOW-UPS DUE";
                        foreach ($tasks->take(15) as $f) {
                            $body[] = '- '.ucfirst($f->kind).' '.($f->lead?->fullName() ?? '').': '.($f->due_at->lt($dayStart) ? 'late since '.$time->show($f->due_at, 'j M') : 'today '.$time->show($f->due_at, 'H:i')).($f->note ? ' ('.\Illuminate\Support\Str::limit($f->note, 60).')' : '');
                        }
                        if ($lateTasks->isNotEmpty()) {
                            $body[] = $lateTasks->count().' of these '.($lateTasks->count() === 1 ? 'is' : 'are').' already late.';
                        }
                    }
                    if ($meetings->isNotEmpty()) {
                        $body[] = "\nTODAY'S VISITS AND MEETINGS";
                        foreach ($meetings as $m) {
                            $body[] = '- '.$time->show($m->starts_at, 'H:i').' '.$m->title.($m->lead ? ' with '.$m->lead->fullName() : '').($m->location ? ', '.$m->location : '');
                        }
                    }
                    $body[] = "\nOpen your list: ".route('today');
                    $body[] = 'You get this email on working mornings when something needs you. An admin can switch it off under Alerts.';

                    OutboxMessage::create(['channel' => 'email', 'kind' => 'digest', 'recipient' => $owner->email, 'subject' => $subject, 'body' => implode("\n", $body), 'created_at' => now()]);
                    $sent++;
                });
            });
        });
        $this->info(now()->format('H:i:s')." {$sent} morning list(s) queued.");

        return self::SUCCESS;
    }
}
