<?php

namespace App\Http\Controllers\Web;

use App\Enums\ProductType;
use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Services\ProductService;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function __construct(private readonly ProductService $productService) {}

    public function index(string $type)
    {
        abort_unless(in_array($type, ['pinjaman', 'simpanan', 'loan', 'saving']), 404);
        
        $dbType = in_array($type, ['pinjaman', 'loan']) ? 'loan' : 'saving';

        $products = $dbType === 'loan'
            ? $this->productService->getLoans()
            : $this->productService->getSavings();
            
        $type = in_array($type, ['pinjaman', 'loan']) ? 'pinjaman' : 'simpanan';

        return view('web.products.index', compact('products', 'type'));
    }

    public function show(string $type, string $slug)
    {
        abort_unless(in_array($type, ['pinjaman', 'simpanan', 'loan', 'saving']), 404);

        $dbType = in_array($type, ['pinjaman', 'loan']) ? ProductType::LOAN : ProductType::SAVING;

        $product = Product::active()->with('author')
            ->where('slug', $slug)
            ->where('type', $dbType)
            ->firstOrFail();

        return view('web.products.show', compact('product'));
    }
}
