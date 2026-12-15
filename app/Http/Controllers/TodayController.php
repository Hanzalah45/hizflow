<?php

namespace App\Http\Controllers;

use App\Models\Lead;
use App\Models\LeadEvent;
use App\Models\LeadSource;
use App\Models\Owner;
use App\Services\Engage\AlertHealth;
use App\Services\Leads\SourceHealth;
use App\Services\Onboarding\SampleData;
use App\Support\Like;
use App\Support\Paging;
use App\Support\WorkspaceTime;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\View\View;

/**
 * Today: who needs a response right now, most urgent first. One list, one action per lead.
 * The clocks run in the browser from the deadline the server sends; nothing here is a guess.
 */
class TodayController extends Controller
{
    /** Country code to a representative time zone. An estimate until a lead's own zone is confirmed. */
    public const ZONES = [
        'US' => 'America/New_York', 'CA' => 'America/Toronto', 'GB' => 'Europe/London', 'IE' => 'Europe/Dublin',
        'AE' => 'Asia/Dubai', 'SA' => 'Asia/Riyadh', 'QA' => 'Asia/Qatar', 'KW' => 'Asia/Kuwait', 'PK' => 'Asia/Karachi',
        'IN' => 'Asia/Kolkata', 'AU' => 'Australia/Sydney', 'NZ' => 'Pacific/Auckland', 'DE' => 'Europe/Berlin',
        'FR' => 'Europe/Paris', 'ES' => 'Europe/Madrid', 'IT' => 'Europe/Rome', 'NL' => 'Europe/Amsterdam',
        'BR' => 'America/Sao_Paulo', 'MX' => 'America/Mexico_City', 'ZA' => 'Africa/Johannesburg', 'NG' => 'Africa/Lagos',
        'EG' => 'Africa/Cairo', 'TR' => 'Europe/Istanbul', 'SG' => 'Asia/Singapore', 'PH' => 'Asia/Manila',
    ];

    public function __invoke(Request $request): View
    {
        $user = auth()->user();
        $base = Lead::query()->visible()->whereNotIn('status', [Lead::STATUS_SPAM, Lead::STATUS_DUPLICATE, Lead::STATUS_HELD]);

        // Waiting = nobody has replied and there is a deadline, or the lead escalated twice (SlaService then clears the deadline: the most overdue of all).
        $waiting = (clone $base)->whereNull('closed_at')->whereNull('first_response_at')
            ->where(fn ($q) => $q->whereNotNull('first_response_due_at')->orWhere('escalation_level', '>=', 2));
        $waitingTotal = (clone $waiting)->count();

        $term = mb_substr(trim((string) $request->query('q', '')), 0, 80);
        $owner = (string) $request->query('owner', '');
        $source = (string) $request->query('source', '');
        $when = in_array($request->query('when'), ['overdue', 'soon', 'later'], true) ? $request->query('when') : '';
        $filtering = $term !== '' || $owner !== '' || $source !== '' || $when !== '';

        $now = now();
        $overdueSql = fn ($q) => $q->where('first_response_due_at', '<', $now)->orWhere(fn ($x) => $x->whereNull('first_response_due_at')->where('escalation_level', '>=', 2));

        $matching = (clone $waiting)
            ->when($term !== '', function ($w) use ($term) {
                Like::any($w, ['first_name', 'last_name', 'email', 'company'], $term);
            })
            ->when($owner === 'none', fn ($w) => $w->whereNull('owner_id'))
            ->when(ctype_digit($owner), fn ($w) => $w->where('owner_id', (int) $owner))
            ->when(ctype_digit($source), fn ($w) => $w->where('lead_source_id', (int) $source))
            ->when($when === 'overdue', fn ($w) => $w->where($overdueSql))
            ->when($when === 'soon', fn ($w) => $w->whereBetween('first_response_due_at', [$now, $now->copy()->addMinutes(5)->subSecond()]))
            ->when($when === 'later', fn ($w) => $w->where('first_response_due_at', '>=', $now->copy()->addMinutes(5)));

        // Never more than one page of rows is read: 25 a page by default. NULL deadlines (escalated twice) sort first, then the earliest deadline.
        $page = Paging::guard((clone $matching)->with(['owner', 'source'])->orderByRaw('first_response_due_at IS NOT NULL')->orderBy('first_response_due_at')->orderBy('id')->paginate(Paging::size())->withQueryString());
        $events = $this->recentEvents($page->getCollection()->pluck('id')->all());

        $queue = $page->getCollection()->map(fn (Lead $lead) => [
            'lead' => $lead,
            'due_ms' => ($lead->first_response_due_at ?? $lead->escalated_at ?? $lead->received_at ?? now())->getTimestampMs(),
            'zone' => self::ZONES[strtoupper((string) $lead->country)] ?? null,
            'action' => $lead->phone ? 'Call' : ($lead->email ? 'Email' : 'Open'),
            'needs_person' => $lead->status === Lead::STATUS_DEAD || $lead->owner_id === null,
            'events' => $events[$lead->id] ?? [],
        ]);

        $top = $queue->first();

        return view('today', [
            'queue' => $queue,
            'page' => $page,
            'filtering' => $filtering,
            'zone' => app(WorkspaceTime::class)->zone(),
            'zoneLabel' => (function () {
                // "PKT (UTC+05:00)" where the zone has a short name; otherwise the city ("Aden, UTC+03:00"), never the offset twice.
                $zone = app(WorkspaceTime::class)->zone();
                $now = now($zone);
                $abbr = $now->format('T');
                $city = str_replace('_', ' ', Str::afterLast($zone, '/'));

                if (in_array($abbr, ['UTC', 'GMT'], true) && $now->format('P') === '+00:00') {
                    return $abbr;
                }

                return preg_match('/^[A-Z]{2,5}$/', $abbr) ? $abbr.' (UTC'.$now->format('P').')' : $city.', UTC'.$now->format('P');
            })(),
            'waitingTotal' => $waitingTotal,
            'matchTotal' => $page->total(),
            'owners' => Owner::orderBy('name')->get(),
            'sources' => LeadSource::orderBy('name')->get(),
            'actionLine' => $top && $page->currentPage() === 1 ? $this->headline($top) : null,
            'overdue' => (clone $matching)->where($overdueSql)->count(),
            'contactedToday' => (clone $base)->where('first_response_at', '>=', $now->copy()->setTimezone(app(WorkspaceTime::class)->zone())->startOfDay()->utc())->count(),
            'firstName' => explode(' ', trim((string) $user->name))[0] ?: 'there',
            // Only people who can fix alert delivery are shown the problem: it is theirs to act on.
            'alertProblems' => $user->can('manage') ? app(AlertHealth::class)->problems() : [],
            // A workspace that still holds the practice leads says so where the person lands, with the way out.
            'sourceProblems' => $user->can('manage') ? app(SourceHealth::class)->problems() : collect(),
            'setup' => $user->can('manage') ? $this->setup() : null,
            'hasSample' => $user->can('manage') && app(SampleData::class)->exists(),
        ]);
    }

    /** First-run steps for people who can set things up. Null once all three are done, so it disappears by itself. @return array{steps:list<array<string,mixed>>,source:?LeadSource}|null */
    private function setup(): ?array
    {
        $source = LeadSource::where('active', true)->orderBy('id')->first();
        $steps = [
            ['done' => $source !== null, 'title' => 'Connect a lead source', 'text' => 'Tell HizFlow where your enquiries come from.', 'href' => route('sources.index'), 'cta' => 'Connect'],
            ['done' => Owner::query()->exists(), 'title' => 'Add a lead owner', 'text' => 'Someone has to be told when a lead arrives.', 'href' => route('owners.create'), 'cta' => 'Add owner'],
            ['done' => Lead::query()->exists(), 'title' => 'Send a test lead', 'text' => 'See the reply timer start, with nothing real at stake.', 'href' => route('sources.index'), 'cta' => 'Send test lead', 'test' => $source !== null],
        ];

        return collect($steps)->every(fn ($step) => $step['done']) ? null : ['steps' => $steps, 'source' => $source];
    }

    /** The latest three events of each lead on the page, in one query, however long those leads' histories are. @return array<int,list<object>> */
    private function recentEvents(array $leadIds): array
    {
        if ($leadIds === []) {
            return [];
        }
        $ranked = DB::table('lead_events')->whereIn('lead_id', $leadIds)
            ->selectRaw('id, lead_id, message, meta, created_at, row_number() over (partition by lead_id order by id desc) as rn');

        return DB::query()->fromSub($ranked, 'e')->where('rn', '<=', 3)->orderBy('lead_id')->orderByDesc('id')->get()
            ->map(fn ($row) => (new LeadEvent)->forceFill((array) $row))
            ->groupBy('lead_id')->map(fn ($g) => $g->all())->all();
    }

    /** The one sentence under the title: the longest wait, by full name, who owns it, what to do. */
    private function headline(array $top): string
    {
        $lead = $top['lead'];
        $due = Carbon::createFromTimestampMs($top['due_ms']);
        $mins = (int) max(0, floor(abs($due->diffInSeconds(now(), false)) / 60));
        $span = $mins >= 1440 ? intdiv($mins, 1440).'d '.intdiv($mins % 1440, 60).'h' : ($mins >= 60 ? intdiv($mins, 60).'h '.($mins % 60).'m' : $mins.'m');
        $owner = $lead->owner?->name ? 'Owner: '.$lead->owner->name.'.' : 'Nobody owns this lead yet.';
        $lead_ = $lead->fullName();

        return $due->lt(now())
            ? "Longest wait: {$lead_}, {$span} past the deadline. {$owner} {$top['action']} first."
            : "Next deadline: {$lead_}, {$span} left to reply. {$owner} {$top['action']} first.";
    }
}
