<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Hidden direction characters (U+202A to U+202E, U+2066 to U+2069) saved before 17 Dec 2026 can still turn a name such as a workspace
 * name backwards. New input has them removed (StripBidiControls); this removes them from text that is already saved.
 * Only short and long text columns are read. Passwords, tokens and secrets are left alone.
 * Nothing can be put back afterwards, and nothing needs to be: these characters carry no meaning of their own.
 */
return new class extends Migration
{
    private const CHARS = ["\u{202A}", "\u{202B}", "\u{202C}", "\u{202D}", "\u{202E}", "\u{2066}", "\u{2067}", "\u{2068}", "\u{2069}"];

    public function up(): void
    {
        foreach (Schema::getTables() as $table) {
            $name = $table['name'];
            if (in_array($name, ['migrations', 'sessions', 'cache', 'cache_locks', 'jobs', 'job_batches', 'failed_jobs', 'password_reset_tokens', 'personal_access_tokens'], true)) {
                continue;
            }
            $columns = collect(Schema::getColumns($name));
            $hasId = $columns->contains(fn ($c) => $c['name'] === 'id');
            foreach ($columns as $column) {
                $type = strtolower((string) $column['type_name']);
                if (! preg_match('/char|text|string/', $type) || preg_match('/password|token|secret|hash|key/', $column['name'])) {
                    continue;
                }
                $this->clean($name, $column['name'], $hasId);
            }
        }
    }

    private function clean(string $table, string $column, bool $hasId): void
    {
        $rows = DB::table($table)->where(function ($q) use ($column) {
            foreach (self::CHARS as $char) {
                $q->orWhere($column, 'like', '%'.$char.'%');
            }
        })->select($hasId ? ['id', $column] : [$column])->get();

        foreach ($rows as $row) {
            $value = (string) $row->{$column};
            $clean = str_replace(self::CHARS, '', $value);
            $query = DB::table($table);
            $hasId ? $query->where('id', $row->id) : $query->where($column, $value);
            $query->update([$column => $clean]);
        }
    }

    public function down(): void
    {
        // Nothing to put back.
    }
};
