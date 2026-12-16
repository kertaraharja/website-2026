<?php

declare(strict_types=1);

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\News;
use App\Models\Product;
use App\Models\Promotion;
use App\Models\Service;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Cache;

/**
 * /sitemap.xml and /robots.txt — both generated, not static files, so they
 * can never drift from the routes/content that actually exist (and so they
 * automatically use whatever host the app is really running on: local,
 * staging, or the real production domain).
 */
class SitemapController extends Controller
{
    public function sitemap(): Response
    {
        $urls = Cache::remember('sitemap.xml', 3600, fn () => $this->buildUrls());

        $xml = view('sitemap', compact('urls'))->render();

        return response($xml, 200)->header('Content-Type', 'application/xml');
    }

    public function robots(): Response
    {
        $lines = [
            'User-agent: *',
            'Disallow: /admin',
            'Disallow: /login',
            '',
            'Sitemap: '.url('/sitemap.xml'),
        ];

        return response(implode("\n", $lines), 200)->header('Content-Type', 'text/plain');
    }

    /**
     * @return array<int, array{loc: string, lastmod: ?string, changefreq: string, priority: string}>
     */
    private function buildUrls(): array
    {
        $urls = [];

        $static = [
            ['route' => 'home', 'changefreq' => 'daily', 'priority' => '1.0'],
            ['route' => 'tentang-kami.index', 'changefreq' => 'monthly', 'priority' => '0.6'],
            ['route' => 'tentang-kami.pengurus', 'changefreq' => 'monthly', 'priority' => '0.5'],
            ['route' => 'layanan.index', 'changefreq' => 'monthly', 'priority' => '0.6'],
            ['route' => 'layanan.customer-services', 'changefreq' => 'monthly', 'priority' => '0.5'],
            ['route' => 'layanan.jemput-dana', 'changefreq' => 'monthly', 'priority' => '0.5'],
            ['route' => 'layanan.simulasi-pinjaman', 'changefreq' => 'monthly', 'priority' => '0.5'],
            ['route' => 'news.index', 'changefreq' => 'daily', 'priority' => '0.8'],
            ['route' => 'informasi.index', 'changefreq' => 'weekly', 'priority' => '0.6'],
            ['route' => 'promotions.index', 'changefreq' => 'daily', 'priority' => '0.8'],
            ['route' => 'branches.index', 'changefreq' => 'monthly', 'priority' => '0.6'],
            ['route' => 'reports.index', 'changefreq' => 'monthly', 'priority' => '0.6'],
            ['route' => 'contact.index', 'changefreq' => 'yearly', 'priority' => '0.5'],
            ['route' => 'eform.create', 'changefreq' => 'yearly', 'priority' => '0.7'],
            ['route' => 'products.index', 'params' => ['pinjaman'], 'changefreq' => 'weekly', 'priority' => '0.9'],
            ['route' => 'products.index', 'params' => ['simpanan'], 'changefreq' => 'weekly', 'priority' => '0.9'],
        ];

        foreach ($static as $entry) {
            $urls[] = [
                'loc' => route($entry['route'], $entry['params'] ?? []),
                'lastmod' => null,
                'changefreq' => $entry['changefreq'],
                'priority' => $entry['priority'],
            ];
        }

        foreach (Product::active()->get(['type', 'slug', 'updated_at']) as $product) {
            $urls[] = [
                'loc' => route('products.show', [$product->type->slug(), $product->slug]),
                'lastmod' => $product->updated_at?->toAtomString(),
                'changefreq' => 'monthly',
                'priority' => '0.7',
            ];
        }

        foreach (News::active()->get(['slug', 'updated_at']) as $news) {
            $urls[] = [
                'loc' => route('news.show', $news->slug),
                'lastmod' => $news->updated_at?->toAtomString(),
                'changefreq' => 'monthly',
                'priority' => '0.6',
            ];
        }

        // Only currently-live promotions — the page itself 404s outside its
        // start/end date range (see PromotionController@show), so anything
        // else here would be a dead link straight in the sitemap.
        foreach (
            Promotion::active()
                ->where(fn ($q) => $q->whereNull('start_date')->orWhere('start_date', '<=', now()))
                ->where(fn ($q) => $q->whereNull('end_date')->orWhere('end_date', '>=', now()))
                ->get(['slug', 'updated_at'])
            as $promo
        ) {
            $urls[] = [
                'loc' => route('promotions.show', $promo->slug),
                'lastmod' => $promo->updated_at?->toAtomString(),
                'changefreq' => 'weekly',
                'priority' => '0.7',
            ];
        }

        foreach (Service::where('is_active', true)->get(['slug', 'updated_at']) as $service) {
            $urls[] = [
                'loc' => route('layanan.show', $service->slug),
                'lastmod' => $service->updated_at?->toAtomString(),
                'changefreq' => 'monthly',
                'priority' => '0.6',
            ];
        }

        // A Service record can share a slug with one of the dedicated
        // legacy routes above (layanan.customer-services etc.) — both
        // resolve to the same /layanan/{slug} URL, so drop the repeat.
        return collect($urls)->unique('loc')->values()->all();
    }
}
