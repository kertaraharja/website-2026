<?php

declare(strict_types=1);

namespace App\Observers\Concerns;

use App\Services\FileUploadService;
use Illuminate\Database\Eloquent\Model;

/**
 * Shared by observers of models with a single image_path column. Deletes the
 * previous file from disk whenever it is replaced or the record is removed,
 * so storage/app/public never accumulates orphaned uploads.
 */
trait ClearsOldImage
{
    public function __construct(protected readonly FileUploadService $files) {}

    protected function replaceImage(Model $model, string $column = 'image_path'): void
    {
        if (! $model->isDirty($column)) {
            return;
        }

        $previousPath = $model->getOriginal($column);

        if (! $previousPath) {
            return;
        }

        // Never delete the preserved "original" upload used by the "Crop
        // Ulang" feature (app/Support/WebpImageEncoder.php), even if it
        // happens to be identical to the display column's old value — that's
        // exactly the case on a record's very first crop.
        if ($previousPath === $model->original_image_path) {
            return;
        }

        $this->files->delete($previousPath);
    }

    protected function removeImage(Model $model, string $column = 'image_path'): void
    {
        $this->files->delete($model->{$column});
    }

    /**
     * Deletes every file tied to a record that removeImage() alone would
     * miss: the preserved "original" upload used by "Crop Ulang", and every
     * entry in a multi-image gallery column (News/Promotion's
     * additional_images) — not just the first one already covered by
     * $column. Safe to call even when a path doesn't exist on disk (asset
     * paths, already-deleted files) since FileUploadService::delete() no-ops
     * in that case.
     */
    protected function removeGalleryImages(Model $model, string $originalColumn = 'original_image_path', string $galleryColumn = 'additional_images'): void
    {
        $this->files->delete($model->{$originalColumn});

        $gallery = $model->{$galleryColumn};

        if (is_array($gallery)) {
            foreach ($gallery as $path) {
                $this->files->delete($path);
            }
        }
    }
}
