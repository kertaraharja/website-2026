<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\Promotion;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Cache;

class PromotionService
{
    public function getActivePromotions()
    {
        return Cache::remember('promotions.active', 3600, function () {
            return Promotion::active()
                ->where(function ($query) {
                    $query->whereNull('start_date')
                          ->orWhere('start_date', '<=', now());
                })
                ->where(function ($query) {
                    $query->whereNull('end_date')
                          ->orWhere('end_date', '>=', now());
                })
                ->latest()
                ->get();
        });
    }

    /**
     * Paginated + searchable variant for the /promo listing page. Not
     * cached (unlike getActivePromotions()) — search results & page number
     * are per-request, caching them would only ever produce one cache miss.
     */
    public function getPaginated(int $perPage = 8, ?string $search = null): LengthAwarePaginator
    {
        return Promotion::active()
            ->where(function ($query) {
                $query->whereNull('start_date')
                      ->orWhere('start_date', '<=', now());
            })
            ->where(function ($query) {
                $query->whereNull('end_date')
                      ->orWhere('end_date', '>=', now());
            })
            ->when($search, fn ($query) => $query->where(
                fn ($searchQuery) => $searchQuery
                    ->where('title', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%")
            ))
            ->latest()
            ->paginate($perPage)
            ->withQueryString();
    }

    public function getHeroInfo()
    {
        return Cache::remember('promotions.hero_info', 3600, function () {
            return Promotion::active()
                ->where('show_on_home', true)
                ->latest()
                ->first();
        });
    }
}
