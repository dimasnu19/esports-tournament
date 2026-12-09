<?php

namespace App\Http\Controllers\Landing\Concerns;

use Illuminate\Support\Facades\Schema;

trait InteractsWithEsportsSchema
{
    /**
     * Resolve the Eloquent model class used for the `matches` table, if available.
     */
    protected function resolveMatchModel(): ?string
    {
        $candidates = [
            \App\Models\MatchModel::class,
            \App\Models\TournamentMatch::class,
            \App\Models\GameMatch::class,
        ];

        foreach ($candidates as $modelClass) {
            if (class_exists($modelClass)) {
                $table = (new $modelClass())->getTable();
                if (Schema::hasTable($table)) {
                    return $modelClass;
                }
            }
        }

        return null;
    }

    /**
     * Check whether a given Eloquent model exists and its backing table is present.
     */
    protected function hasModelTable(string $modelClass, ?string $expectedTable = null): bool
    {
        if (!class_exists($modelClass)) {
            return false;
        }

        $table = $expectedTable ?? (new $modelClass())->getTable();

        return Schema::hasTable($table);
    }
}
