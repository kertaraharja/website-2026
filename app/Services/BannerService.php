<?php

declare(strict_types=1);

namespace App\Services;

use App\Enums\BannerPosition;
use App\Models\Banner;
use Illuminate\Support\Facades\Cache;

class BannerService
{
    public function getHeroBanners()
    {
        return Cache::remember('banners.hero', 3600, function () {
            return Banner::active()
                ->where('position', BannerPosition::HERO)
                ->orderBy('sort_order')
                ->get();
        });
    }

    public function getHeaderBanner(BannerPosition $position)
    {
        return Cache::remember('banners.' . $position->value, 3600, function () use ($position) {
            // Header positions are meant to hold a single banner, but nothing
            // stops an admin from creating a second one at the same position
            // instead of editing the existing row (e.g. via "Buat Banner").
            // Ties on sort_order used to fall back to insertion order, so the
            // OLD banner kept winning and a freshly-saved change looked like
            // it silently did nothing. Break ties by most-recently-updated
            // instead, so the banner an admin just touched always wins.
            return Banner::where('is_active', true)
                ->where('position', $position)
                ->orderBy('sort_order')
                ->orderByDesc('updated_at')
                ->first();
        });
    }
}
