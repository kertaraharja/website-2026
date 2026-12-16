<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\RegulatoryBadge;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;

class RegulatoryBadgeService
{
    public function getActive(): Collection
    {
        return Cache::remember('regulatory-badges.active', 3600, function () {
            return RegulatoryBadge::active()->orderBy('sort_order')->get();
        });
    }
}
