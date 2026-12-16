<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\TrustBadge;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;

class TrustBadgeService
{
    public function getActive(): Collection
    {
        return Cache::remember('trust-badges.active', 3600, function () {
            return TrustBadge::active()->orderBy('sort_order')->get();
        });
    }
}
