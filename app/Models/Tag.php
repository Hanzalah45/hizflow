<?php

namespace App\Models;

use App\Models\Concerns\BelongsToWorkspace;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\MorphToMany;

/** A short label on leads. "VIP" and "vip" are the same tag (the slug is the lower-case name). */
class Tag extends Model
{
    use BelongsToWorkspace;

    public const MAX_PER_WORKSPACE = 100;

    public const MAX_PER_LEAD = 10;

    public const PATTERN = '/^[\p{L}\p{N}#][\p{L}\p{N} _\-&.+#\/]*$/u';

    public $timestamps = false;

    protected $guarded = [];

    protected function casts(): array
    {
        return ['created_at' => 'datetime'];
    }

    public function leads(): BelongsToMany
    {
        return $this->belongsToMany(Lead::class, 'lead_tag');
    }

    public function contacts(): MorphToMany
    {
        return $this->morphedByMany(Contact::class, 'taggable');
    }

    public function companies(): MorphToMany
    {
        return $this->morphedByMany(Company::class, 'taggable');
    }

    public function deals(): MorphToMany
    {
        return $this->morphedByMany(Deal::class, 'taggable');
    }

    /** Tidies what a person typed: no edge spaces, one space between words. */
    public static function clean(string $name): string
    {
        return trim((string) preg_replace('/\s+/u', ' ', $name));
    }

    public static function slugOf(string $name): string
    {
        return mb_strtolower(self::clean($name));
    }
}
