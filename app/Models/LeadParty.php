<?php

namespace App\Models;

use App\Models\Concerns\BelongsToWorkspace;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/** Another person on the same job: the tenant, the landlord, the contractor. */
class LeadParty extends Model
{
    use BelongsToWorkspace;

    public const ROLES = ['tenant' => 'Tenant', 'landlord' => 'Landlord', 'contractor' => 'Contractor', 'other' => 'Other'];

    public const MAX_PER_LEAD = 10;

    protected $guarded = ['id', 'workspace_id'];

    public function getRouteKeyName(): string
    {
        return 'uuid';
    }

    public function lead(): BelongsTo
    {
        return $this->belongsTo(Lead::class);
    }

    public function roleLabel(): string
    {
        return __(self::ROLES[$this->role] ?? 'Other');
    }
}
