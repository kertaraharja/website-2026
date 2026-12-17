<?php

declare(strict_types=1);

namespace App\Observers;

use App\Models\Branch;
use App\Support\WebsiteImages;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Cache;

class BranchObserver
{
    private function removeUnused(array $paths): void
    {
        // Local seed photos can be shared by multiple branches.
        foreach (array_unique($paths) as $path) {
            if ($path && WebsiteImages::disk($path) === 's3'
                && str_starts_with($path, WebsiteImages::PREFIX.WebsiteImages::Branch->value.'/')) {
                Storage::disk('s3')->delete($path);
            }
        }
    }

    public function updated(Branch $branch): void
    {
        $this->removeUnused(array_diff(
            [$branch->getOriginal('image_url'), $branch->getOriginal('original_image_path')],
            [$branch->image_url, $branch->original_image_path],
        ));
    }

    public function saved(Branch $branch): void
    {
        Cache::forget('branches.all');
        Cache::forget('eform.branches');
    }

    public function deleted(Branch $branch): void
    {
        $this->removeUnused([$branch->image_url, $branch->original_image_path]);
        Cache::forget('branches.all');
        Cache::forget('eform.branches');
    }
}
