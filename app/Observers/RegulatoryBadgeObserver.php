<?php

declare(strict_types=1);

namespace App\Observers;

use App\Models\RegulatoryBadge;
use Illuminate\Support\Facades\Cache;

class RegulatoryBadgeObserver
{
    public function saved(RegulatoryBadge $regulatoryBadge): void
    {
        Cache::forget('regulatory-badges.active');
    }

    public function deleted(RegulatoryBadge $regulatoryBadge): void
    {
        Cache::forget('regulatory-badges.active');
    }
}
