<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * Before the fix, the practice team (sample owners, "@sample.hizflow.example") could be given real enquiries.
 * Each real lead, deal, contact, company, follow-up and meeting they hold moves to the workspace's real person:
 * the backup owner if that is a real person, otherwise the first active real owner. Practice leads stay where they are.
 */
return new class extends Migration
{
    public function up(): void
    {
        $sample = DB::table('owners')->where('email', 'like', '%@sample.hizflow.example')->get(['id', 'workspace_id']);
        foreach ($sample->groupBy('workspace_id') as $workspaceId => $owners) {
            $ids = $owners->pluck('id')->all();
            $fallback = DB::table('settings')->where('workspace_id', $workspaceId)->where('key', 'routing.fallback_owner_id')->value('value');
            $target = ($fallback && ctype_digit((string) $fallback) && ! in_array((int) $fallback, $ids, true)
                && DB::table('owners')->where('id', (int) $fallback)->where('workspace_id', $workspaceId)->exists()) ? (int) $fallback : null;
            $target ??= DB::table('owners')->where('workspace_id', $workspaceId)->whereNotIn('id', $ids)->where('active', true)
                ->orderByRaw('user_id is null')->orderBy('id')->value('id');
            if (! $target) {
                continue;
            }
            DB::table('leads')->where('workspace_id', $workspaceId)->whereIn('owner_id', $ids)
                ->where(fn ($q) => $q->whereNull('external_id')->orWhere('external_id', 'not like', 'sample-%'))
                ->update(['owner_id' => $target]);
            foreach (['deals', 'contacts', 'companies', 'follow_ups', 'meetings', 'activities'] as $table) {
                if (DB::getSchemaBuilder()->hasColumn($table, 'owner_id') && DB::getSchemaBuilder()->hasColumn($table, 'workspace_id')) {
                    DB::table($table)->where('workspace_id', $workspaceId)->whereIn('owner_id', $ids)->update(['owner_id' => $target]);
                }
            }
        }
    }

    public function down(): void
    {
        // Nothing to undo: the old owners were practice people who could not sign in.
    }
};
