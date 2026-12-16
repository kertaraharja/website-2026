<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\News;
use App\Services\CategoryService;
use App\Services\NewsService;
use Illuminate\Http\Request;

class NewsController extends Controller
{
    public function __construct(
        private readonly NewsService $newsService,
        private readonly \App\Services\PromotionService $promotionService,
        private readonly CategoryService $categoryService,
    ) {}

    public function index(Request $request)
    {
        $activeCategory = $request->query('kategori');
        $search = $request->query('cari');
        $year = $request->filled('tahun') ? (int) $request->query('tahun') : null;
        $news = $this->newsService->getPaginated(9, $activeCategory, $search, $year);
        $categories = $this->categoryService->getAll()->take(5);
        $years = $this->newsService->getAvailableYears();

        return view('web.news.index', compact('news', 'categories', 'activeCategory', 'search', 'year', 'years'));
    }

    public function informasi()
    {
        $ekonomiCategory = \App\Models\Category::where('slug', 'berita-ekonomi')->first();
        $publikCategory = \App\Models\Category::where('slug', 'berita-publik')->first();

        $ekonomiNews = $ekonomiCategory ? News::active()->where('category_id', $ekonomiCategory->id)->latest('published_at')->take(3)->get() : collect();
        $publikNews = $publikCategory ? News::active()->where('category_id', $publikCategory->id)->latest('published_at')->take(3)->get() : collect();
        $promotions = $this->promotionService->getActivePromotions()->take(3);

        return view('web.informasi.index', compact('ekonomiNews', 'publikNews', 'promotions'));
    }

    public function show(string $slug)
    {
        $news = News::active()->with(['category', 'author'])->where('slug', $slug)->firstOrFail();
        return view('web.news.show', compact('news'));
    }
}
