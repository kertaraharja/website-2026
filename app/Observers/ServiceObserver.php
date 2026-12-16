<?php

declare(strict_types=1);

namespace App\Observers;

use App\Models\Service;
use Illuminate\Support\Facades\Cache;

class ServiceObserver
{
    public function saved(Service $service): void
    {
        Cache::forget('services.active');
    }

    public function deleted(Service $service): void
    {
        Cache::forget('services.active');
    }
}
