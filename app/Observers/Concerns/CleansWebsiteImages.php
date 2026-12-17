<?php

namespace App\Observers\Concerns;

use App\Support\WebsiteImages;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

trait CleansWebsiteImages
{
    private function paths(array $data): array
    {
        return array_unique(array_filter([
            $data['image_path'] ?? null,
            $data['original_image_path'] ?? null,
            $data['thumbnail_path'] ?? null,
            ...($data['additional_images'] ?? []),
        ], 'is_string'));
    }

    private function removeFiles(array $paths): void
    {
        foreach ($paths as $path) {
            if ($path && ! str_starts_with($path, '/') && ! str_starts_with($path, 'http')) {
                Storage::disk(WebsiteImages::disk($path))->delete($path);
            }
        }
    }

    public function updated(Model $record): void
    {
        // Keep the crop source and any images still referenced after reordering.
        $this->removeFiles(array_diff(
            $this->paths($record->getOriginal()),
            $this->paths($record->attributesToArray()),
        ));
    }
}
