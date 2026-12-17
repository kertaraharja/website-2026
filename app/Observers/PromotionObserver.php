<?php

declare(strict_types=1);

namespace App\Observers;

use App\Models\News;
use App\Models\Promotion;
use App\Observers\Concerns\CleansWebsiteImages;
use Illuminate\Support\Facades\Cache;

class PromotionObserver
{
    use CleansWebsiteImages;

    /**
     * Mirror of NewsObserver::saving() — only one News/Promotion can ever be
     * the homepage hero, so activating this one silently deactivates every
     * other News and Promotion hero flag.
     */
    public function saving(Promotion $promotion): void
    {
        if ($promotion->show_on_home && ($promotion->isDirty('show_on_home') || ! $promotion->exists)) {
            News::where('show_on_home', true)->update(['show_on_home' => false]);
            Promotion::where('id', '!=', $promotion->id ?? 0)->where('show_on_home', true)->update(['show_on_home' => false]);
            Cache::forget('news.featured_home');
            Cache::forget('news.hero_info');
        }
    }

    public function saved(Promotion $promotion): void
    {
        Cache::forget('promotions.active');
        Cache::forget('promotions.hero_info');
    }

    public function deleted(Promotion $promotion): void
    {
        $this->removeFiles($this->paths($promotion->attributesToArray()));
        Cache::forget('promotions.active');
        Cache::forget('promotions.hero_info');
    }
}
