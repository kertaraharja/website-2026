<?php

declare(strict_types=1);

namespace App\Observers;

use App\Models\Product;
use App\Observers\Concerns\CleansWebsiteImages;
use Illuminate\Support\Facades\Cache;

class ProductObserver
{
    use CleansWebsiteImages;

    public function saved(Product $product): void
    {
        Cache::forget('products.loans');
        Cache::forget('products.savings');
        Cache::forget('eform.products');
    }

    public function deleted(Product $product): void
    {
        $this->removeFiles($this->paths($product->attributesToArray()));
        Cache::forget('products.loans');
        Cache::forget('products.savings');
        Cache::forget('eform.products');
    }
}
