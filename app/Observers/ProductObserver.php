<?php

declare(strict_types=1);

namespace App\Observers;

use App\Models\Product;
use App\Observers\Concerns\ClearsOldImage;
use Illuminate\Support\Facades\Cache;

class ProductObserver
{
    use ClearsOldImage;

    public function updating(Product $product): void
    {
        $this->replaceImage($product);
        $this->replaceImage($product, 'thumbnail_path');
    }

    public function saved(Product $product): void
    {
        Cache::forget('products.loans');
        Cache::forget('products.savings');
        Cache::forget('eform.products');
    }

    public function deleted(Product $product): void
    {
        $this->removeImage($product);
        if ($product->thumbnail_path) {
            $this->removeImage($product, 'thumbnail_path');
        }
        $this->removeGalleryImages($product);
        Cache::forget('products.loans');
        Cache::forget('products.savings');
        Cache::forget('eform.products');
    }
}
