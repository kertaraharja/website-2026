<?php

declare(strict_types=1);

namespace App\Traits;

use App\Support\ImageUrlResolver;

trait HasImage
{
    public function cropSource(): ?string
    {
        return $this->original_image_path ?: $this->image_path;
    }

    public function getImageUrlAttribute(): string
    {
        return ImageUrlResolver::resolve($this->image_path) ?? asset('images/placeholder.webp'); // Ensure you have this file in public/images
    }

    /**
     * URL for the dedicated card/listing thumbnail (Product/Promotion/News
     * only). Falls back to the main image_url when no thumbnail_path was
     * uploaded, so content saved before this field existed — or admins who
     * simply skip it — keep showing the same image everywhere as before.
     */
    public function getThumbnailUrlAttribute(): string
    {
        return ImageUrlResolver::resolve($this->thumbnail_path) ?? $this->image_url;
    }
}
