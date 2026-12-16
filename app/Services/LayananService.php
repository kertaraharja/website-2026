<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\Service;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;

class LayananService
{
    public function getActive(): Collection
    {
        return Cache::remember('services.active', 3600, function () {
            return Service::active()->orderBy('sort_order')->get();
        });
    }
}
