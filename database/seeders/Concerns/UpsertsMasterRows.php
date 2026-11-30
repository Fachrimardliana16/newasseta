<?php

namespace Database\Seeders\Concerns;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

trait UpsertsMasterRows
{
    /**
     * Update an existing master row without touching its primary key, or insert
     * a new one with a generated UUID.
     *
     * @param  array<string, mixed>  $keys
     * @param  array<string, mixed>  $values
     */
    protected function upsertMasterRow(string $table, array $keys, array $values): void
    {
        $query = DB::table($table)->where($keys);

        if ((clone $query)->exists()) {
            (clone $query)->update($values + ['updated_at' => now()]);

            return;
        }

        DB::table($table)->insert($keys + $values + [
            'id' => Str::uuid()->toString(),
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }
}
