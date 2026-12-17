<?php

declare(strict_types=1);

namespace App\Observers;

use App\Models\News;
use App\Models\Promotion;
use App\Observers\Concerns\CleansWebsiteImages;
use Illuminate\Support\Facades\Cache;

class NewsObserver
{
    use CleansWebsiteImages;

    /**
     * Only one News/Promotion can ever be the homepage hero. Turning this one
     * on silently turns every other News and Promotion hero flag off, instead
     * of leaving the winner to an arbitrary "most recently updated" tie-break.
     */
    public function saving(News $news): void
    {
        if ($news->show_on_home && ($news->isDirty('show_on_home') || ! $news->exists)) {
            Promotion::where('show_on_home', true)->update(['show_on_home' => false]);
            News::where('id', '!=', $news->id ?? 0)->where('show_on_home', true)->update(['show_on_home' => false]);
            Cache::forget('promotions.active');
            Cache::forget('promotions.hero_info');
        }
    }

    public function saved(News $news): void
    {
        // 'news.featured_home' tidak di-forget di sini karena
        // NewsService::getFeaturedForHome() (pemilik cache key itu) tidak
        // dipanggil dari mana pun — nggak ada gunanya invalidate cache yang
        // nggak pernah dibaca.
        Cache::forget('news.hero_info');
        Cache::forget('news.available_years');
    }

    public function deleted(News $news): void
    {
        $this->removeFiles($this->paths($news->attributesToArray()));
        Cache::forget('news.hero_info');
        Cache::forget('news.available_years');
    }
}
