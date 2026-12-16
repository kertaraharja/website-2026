<?php

declare(strict_types=1);

namespace App\Services;

use App\Enums\BoardMemberType;
use App\Models\BoardMember;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;

class BoardMemberService
{
    public function getAll(): Collection
    {
        return Cache::remember('board-members.all', 3600, function () {
            // FIELD() is MySQL-only — breaks on SQLite (used by the test
            // suite and README's zero-config local setup) and would break
            // again on Postgres. CASE WHEN works identically on all three.
            return BoardMember::active()
                ->orderByRaw("CASE WHEN type = 'komisaris' THEN 0 ELSE 1 END")
                ->orderBy('sort_order')
                ->get();
        });
    }
}
