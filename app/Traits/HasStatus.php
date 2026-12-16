<?php

declare(strict_types=1);

namespace App\Traits;

use Illuminate\Database\Eloquent\Builder;

trait HasStatus
{
    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    public function scopeInactive(Builder $query): Builder
    {
        // Mirrors Postgres' "IS NOT TRUE" (false OR null), using plain
        // where()/orWhereNull() so this works identically on MySQL too —
        // whereRaw('... IS TRUE'/'IS NOT TRUE') is Postgres-only syntax.
        return $query->where(function (Builder $query) {
            $query->where('is_active', false)->orWhereNull('is_active');
        });
    }
}
