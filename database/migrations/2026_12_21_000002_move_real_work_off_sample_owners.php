<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Before the fix, the practice team (sample owners, "@sample.hizflow.example") could be given real enquiries.
 * Each real lead, deal, contact, company, follow-up and meeting they hold moves to the workspace's real person:
 * the backup owner if that is a real person, otherwise the first active real owner. Practice leads stay where they are.
 * Every change is written to sample_owner_moves first, so down() can put each row back exactly as it was.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('sample_owner_moves', function (Blueprint $table) {
            $table->id();
            $table->string('table_name', 40);
            $table->unsignedBigInteger('row_id');
            $table->unsignedBigInteger('from_owner_id');
            $table->unsignedBigInteger('to_owner_id');
            $table->timestamp('created_at')->nullable();
        });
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
            $move = function (string $table, $query) use ($target) {
                foreach ($query->get(['id', 'owner_id']) as $row) {
                    DB::table('sample_owner_moves')->insert(['table_name' => $table, 'row_id' => $row->id, 'from_owner_id' => $row->owner_id, 'to_owner_id' => $target, 'created_at' => now()]);
                    DB::table($table)->where('id', $row->id)->update(['owner_id' => $target]);
                }
            };
            $move('leads', DB::table('leads')->where('workspace_id', $workspaceId)->whereIn('owner_id', $ids)
                ->where(fn ($q) => $q->whereNull('external_id')->orWhere('external_id', 'not like', 'sample-%')));
            foreach (['deals', 'contacts', 'companies', 'follow_ups', 'meetings', 'activities'] as $table) {
                if (Schema::hasColumn($table, 'owner_id') && Schema::hasColumn($table, 'workspace_id')) {
                    $move($table, DB::table($table)->where('workspace_id', $workspaceId)->whereIn('owner_id', $ids));
                }
            }
        }
    }

    public function down(): void
    {
        // Puts every moved row back with the practice owner it had (if that owner still exists).
        if (Schema::hasTable('sample_owner_moves')) {
            foreach (DB::table('sample_owner_moves')->orderByDesc('id')->get() as $m) {
                if (DB::table('owners')->where('id', $m->from_owner_id)->exists()) {
                    DB::table($m->table_name)->where('id', $m->row_id)->where('owner_id', $m->to_owner_id)->update(['owner_id' => $m->from_owner_id]);
                }
            }
        }
        Schema::dropIfExists('sample_owner_moves');
    }
};
