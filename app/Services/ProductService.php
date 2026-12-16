<?php

declare(strict_types=1);

namespace App\Services;

use App\Enums\ProductType;
use App\Models\Product;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;

class ProductService
{
    public function getLoans(): Collection
    {
        return Cache::remember('products.loans', 3600, function () {
            return Product::active()
                ->where('type', ProductType::LOAN)
                ->get();
        });
    }

    public function getSavings(): Collection
    {
        return Cache::remember('products.savings', 3600, function () {
            return Product::active()
                ->where('type', ProductType::SAVING)
                ->get();
        });
    }
}
