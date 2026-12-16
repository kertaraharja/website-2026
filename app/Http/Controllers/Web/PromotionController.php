<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Promotion;
use App\Services\PromotionService;
use Illuminate\Http\Request;

class PromotionController extends Controller
{
    public function __construct(private readonly PromotionService $promotionService) {}

    public function index(Request $request)
    {
        $search = $request->query('cari');
        $promotions = $this->promotionService->getPaginated(8, $search);

        return view('web.promotions.index', compact('promotions', 'search'));
    }

    public function show(string $slug)
    {
        $promotion = Promotion::active()
            ->where('slug', $slug)
            ->where(function ($query) {
                $query->whereNull('start_date')->orWhere('start_date', '<=', now());
            })
            ->where(function ($query) {
                $query->whereNull('end_date')->orWhere('end_date', '>=', now());
            })
            ->firstOrFail();

        return view('web.promotions.show', compact('promotion'));
    }
}
