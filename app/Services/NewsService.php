<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\News;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Cache;

class NewsService
{
    public function getPaginated(int $perPage = 9, ?string $categorySlug = null, ?string $search = null, ?int $year = null): LengthAwarePaginator
    {
        return News::active()
            ->when($categorySlug, fn ($query) => $query->whereHas(
                'category',
                fn ($categoryQuery) => $categoryQuery->where('slug', $categorySlug)
            ))
            ->when($search, fn ($query) => $query->where(
                fn ($searchQuery) => $searchQuery
                    ->where('title', 'like', "%{$search}%")
                    ->orWhere('excerpt', 'like', "%{$search}%")
                    ->orWhere('content', 'like', "%{$search}%")
            ))
            ->when($year, fn ($query) => $query->whereYear('published_at', $year))
            ->latest('published_at')
            ->paginate($perPage)
            ->withQueryString();
    }

    /**
     * Tahun-tahun yang punya berita terbit, buat dropdown filter "Tahun" di
     * halaman index. Di-cache karena cuma berubah kalau ada berita baru dari
     * tahun yang belum pernah ada — di-invalidate bareng 'news.latest' lewat
     * NewsObserver.
     */
    public function getAvailableYears(): \Illuminate\Support\Collection
    {
        return Cache::remember('news.available_years', 3600, function () {
            // No single SQL function extracts a year on MySQL, Postgres, AND
            // SQLite (the last one has neither EXTRACT() nor ::int — it's
            // what the test suite and README's zero-config local setup
            // use), so this extracts in PHP instead of the database. News
            // volume is small enough that plucking one datetime column per
            // row is cheap; this only runs once an hour anyway (see cache
            // above).
            return News::active()
                ->whereNotNull('published_at')
                ->pluck('published_at')
                ->map(fn ($date) => $date->year)
                ->unique()
                ->sortDesc()
                ->values();
        });
    }

    public function getFeaturedForHome(int $limit = 3)
    {
        return Cache::remember('news.featured_home', 3600, function () use ($limit) {
            return News::active()
                ->where('show_on_home', true)
                ->with('author')
                ->latest('published_at')
                ->take($limit)
                ->get();
        });
    }

    public function getHeroInfo()
    {
        return Cache::remember('news.hero_info', 3600, function () {
            // We look for 'show_on_home' = true and ideally from 'Informasi Publik' category.
            // For flexibility, if 'Informasi Publik' doesn't exist, we fallback to just show_on_home = true.
            $query = News::active()->where('show_on_home', true);
            
            $infoPublik = $query->clone()->whereHas('category', function ($q) {
                $q->where('name', 'Informasi Publik');
            })->latest('published_at')->first();

            return $infoPublik ?: $query->latest('published_at')->first();
        });
    }
}
