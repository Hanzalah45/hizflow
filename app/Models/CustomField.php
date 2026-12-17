<?php

namespace App\Models;

use App\Models\Concerns\BelongsToWorkspace;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;

/** One of a workspace's own fields on leads. The values live on each lead, in `leads.custom`, keyed by this field's id. */
class CustomField extends Model
{
    use BelongsToWorkspace;

    public const MAX_PER_WORKSPACE = 15;

    public const MAX_OPTIONS = 20;

    public const KINDS = ['text' => 'Text', 'number' => 'Number', 'date' => 'Date', 'choice' => 'One of a list', 'yes_no' => 'Yes or no'];

    public const TEXT_MAX = 200;

    protected $guarded = [];

    protected function casts(): array
    {
        return ['options' => 'array'];
    }

    /** What to show for a stored value. Empty values show as nothing. */
    public function show(mixed $value): string
    {
        if ($value === null || $value === '') {
            return '';
        }

        return match ($this->kind) {
            'yes_no' => $value === true || $value === 1 || $value === '1' ? __('Yes') : 'No',
            'date' => (string) (Carbon::hasFormat((string) $value, 'Y-m-d') ? Carbon::createFromFormat('Y-m-d', (string) $value)->format('j M Y') : $value),
            default => (string) $value,
        };
    }
}
