<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\News;
use App\Models\Promotion;
use App\Support\FormatHelper;
use App\Services\BannerService;
use App\Services\BoardMemberService;
use App\Services\CompanyProfileService;
use App\Services\LayananService;
use App\Services\NewsService;
use App\Services\PromotionService;
use App\Services\TrustBadgeService;

class HomeController extends Controller
{
    public function __construct(
        private readonly BannerService $bannerService,
        private readonly NewsService $newsService,
        private readonly PromotionService $promotionService,
        private readonly CompanyProfileService $companyProfileService,
        private readonly LayananService $layananService,
        private readonly BoardMemberService $boardMemberService,
        private readonly TrustBadgeService $trustBadgeService,
    ) {}

    public function index()
    {
        $banners = $this->bannerService->getHeroBanners();
        $promotions = $this->promotionService->getActivePromotions()->take(4);
        $companyProfile = $this->companyProfileService->getActive();
        $services = $this->layananService->getActive();
        $pengurus = $this->boardMemberService->getAll();
        $trustBadges = $this->trustBadgeService->getActive();

        $heroInfo = $this->resolveHeroInfo(
            $this->newsService->getHeroInfo(),
            $this->promotionService->getHeroInfo(),
        );

        return view('web.home.index', compact(
            'banners',
            'heroInfo',
            'promotions',
            'companyProfile',
            'services',
            'pengurus',
            'trustBadges',
        ));
    }

    /**
     * Hero can be flagged from either a News or a Promotion (show_on_home).
     * Whichever was most recently updated wins. The two models don't share a
     * shape (News has no button/features fields, Promotion has no excerpt),
     * so normalize both into the same plain object the hero view expects.
     */
    private function resolveHeroInfo(?News $newsHero, ?Promotion $promoHero): ?object
    {
        $source = match (true) {
            $newsHero && $promoHero => $newsHero->updated_at->gt($promoHero->updated_at) ? $newsHero : $promoHero,
            default => $newsHero ?? $promoHero,
        };

        if (! $source) {
            return null;
        }

        if ($source instanceof News) {
            return (object) [
                'title' => $source->title,
                'description' => FormatHelper::excerpt($source->excerpt ?: $source->content, 400),
                'image_url' => $source->image_url,
                'image_path' => $source->image_path,
                'features' => [],
                'button_1_label' => 'Baca Selengkapnya',
                'button_1_url' => route('news.show', $source->slug),
                'button_2_label' => null,
                'button_2_url' => null,
            ];
        }

        return (object) [
            'title' => $source->title,
            'description' => FormatHelper::excerpt($source->description, 400),
            'image_url' => $source->image_url,
            'image_path' => $source->image_path,
            'features' => $source->features ?? [],
            'button_1_label' => $source->button_1_label,
            'button_1_url' => $source->button_1_url,
            'button_2_label' => $source->button_2_label,
            'button_2_url' => $source->button_2_url,
        ];
    }
}
