<?php

namespace App\Models;

use App\Models\Concerns\BelongsToWorkspace;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class Automation extends Model
{
    use BelongsToWorkspace;

    public const MAX_CONDITIONS = 3;

    public const MAX_ACTIONS = 3;

    /** trigger => label */
    public const TRIGGERS = [
        'lead.synced' => 'A lead is saved to the CRM',
        'lead.escalated' => 'A lead misses its first-response deadline',
        'lead.replied' => 'A customer replies by WhatsApp or email',
        'lead.no_reply' => 'A customer has not replied for a number of hours after we wrote to them',
        'deal.stage_changed' => 'A deal moves to another stage',
    ];

    /** trigger => [field => label]; leads and deals expose different facts */
    public const FIELDS = [
        'lead' => ['tier' => 'Lead tier (hot, warm, cold)', 'score' => 'Lead score', 'country' => 'Country (two letters)', 'source' => 'Lead source (its short name)', 'hours_waiting' => 'Hours since we last wrote to them (only for the "no reply" trigger)'],
        'deal' => ['stage_kind' => 'Stage type (open, won, lost)', 'stage_name' => 'Stage name', 'amount' => 'Amount (whole units)', 'currency' => 'Currency'],
    ];

    public const OPERATORS = ['eq' => 'is', 'neq' => 'is not', 'gte' => 'is at least', 'lte' => 'is at most'];

    public const ACTIONS = [
        'create_task' => 'Create a task',
        'add_note' => 'Add a note',
        'assign_owner' => 'Assign an owner',
        'move_deal_stage' => 'Move the deal to a stage',
    ];

    protected $guarded = ['id', 'workspace_id'];

    protected function casts(): array
    {
        return ['enabled' => 'boolean', 'conditions' => 'array', 'actions' => 'array'];
    }

    /** "lead" or "deal": what the trigger is about. */
    public static function subjectOf(string $trigger): string
    {
        return str_starts_with($trigger, 'deal.') ? 'deal' : 'lead';
    }

    /** One readable sentence for the list: "When X, if A and B: do C, then D." */
    public function summary(): string
    {
        $lc = fn (string $s) => app()->getLocale() === 'de' ? $s : lcfirst($s);
        $fields = Automation::FIELDS[self::subjectOf($this->trigger)] ?? [];
        $conditions = collect($this->conditions ?? [])->map(fn ($c) => $lc(trim(Str::before(__($fields[$c['field']] ?? $c['field']), '('))).' '.__(self::OPERATORS[$c['op']] ?? $c['op']).' '.$c['value'])->implode(' '.__('and').' ');
        $actions = collect($this->actions ?? [])->map(fn ($a) => $lc(__(self::ACTIONS[$a['type']] ?? $a['type'])))->implode(', '.__('then').' ');
        $trigger = $lc(__(self::TRIGGERS[$this->trigger] ?? $this->trigger));

        return $conditions
            ? __('When :trigger, and :conditions: :actions.', ['trigger' => $trigger, 'conditions' => $conditions, 'actions' => $actions])
            : __('When :trigger: :actions.', ['trigger' => $trigger, 'actions' => $actions]);
    }

    public function runs(): HasMany
    {
        return $this->hasMany(AutomationRun::class)->latest('id');
    }
}
