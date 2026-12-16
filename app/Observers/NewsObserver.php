<?php

declare(strict_types=1);

namespace App\Observers;

use App\Models\News;
use App\Models\Promotion;
use App\Observers\Concerns\ClearsOldImage;
use Illuminate\Support\Facades\Cache;

class NewsObserver
{
    use ClearsOldImage;

    public function updating(News $news): void
    {
        $this->replaceImage($news);
        $this->replaceImage($news, 'thumbnail_path');
    }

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
        $this->removeImage($news);
        if ($news->thumbnail_path) {
            $this->removeImage($news, 'thumbnail_path');
        }
        $this->removeGalleryImages($news);
        Cache::forget('news.hero_info');
        Cache::forget('news.available_years');
    }
}
