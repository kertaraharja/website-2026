<?php

declare(strict_types=1);

namespace App\Observers;

use App\Models\TrustBadge;
use Illuminate\Support\Facades\Cache;

class TrustBadgeObserver
{
    public function saved(TrustBadge $trustBadge): void
    {
        Cache::forget('trust-badges.active');
    }

    public function deleted(TrustBadge $trustBadge): void
    {
        Cache::forget('trust-badges.active');
    }
}
