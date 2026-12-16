<?php

declare(strict_types=1);

namespace App\Observers;

use App\Models\Banner;
use App\Observers\Concerns\ClearsOldImage;
use Illuminate\Support\Facades\Cache;

class BannerObserver
{
    use ClearsOldImage;

    public function updating(Banner $banner): void
    {
        $this->replaceImage($banner);
    }

    public function saved(Banner $banner): void
    {
        $position = $banner->position instanceof \App\Enums\BannerPosition ? $banner->position->value : $banner->position;
        Cache::forget('banners.' . $position);

        // Kalau posisi berubah, cache posisi LAMA masih nyimpen banner ini
        // dan bakal basi sampai TTL habis kalau nggak ikut di-forget.
        if ($banner->wasChanged('position')) {
            $original = $banner->getOriginal('position');
            $originalValue = $original instanceof \App\Enums\BannerPosition ? $original->value : $original;
            if ($originalValue && $originalValue !== $position) {
                Cache::forget('banners.' . $originalValue);
            }
        }
    }

    public function deleted(Banner $banner): void
    {
        $this->removeImage($banner);
        $this->removeGalleryImages($banner);
        $position = $banner->position instanceof \App\Enums\BannerPosition ? $banner->position->value : $banner->position;
        Cache::forget('banners.' . $position);
    }
}
