<?php

declare(strict_types=1);

namespace App\Support;

use Illuminate\Support\Facades\Storage;

/**
 * Resolves a stored image path (from a model column or a raw
 * additional_images[] entry) into a renderable URL.
 *
 * A path already starting with '/' or 'http' is a direct webroot/asset
 * reference (e.g. seeded default images bundled in public/media/) — used
 * as-is instead of resolving through the 'public' disk (which may be
 * S3/Supabase and would never contain that file). Anything else is a real
 * upload's storage-relative path, resolved through the disk.
 *
 * This is the single source of truth for that rule — mirrored by
 * {@see \App\Traits\HasImage}, and used anywhere a raw path (such as a
 * gallery's additional_images[] entry) needs the same treatment outside a
 * model attribute.
 */
class ImageUrlResolver
{
    public static function resolve(?string $path): ?string
    {
        if (! $path) {
            return null;
        }

        if (str_starts_with($path, 'http') || str_starts_with($path, '/')) {
            return $path;
        }

        if (WebsiteImages::disk($path) === 's3') {
            return Storage::disk('s3')->temporaryUrl($path, now()->addHour());
        }

        return Storage::disk('public')->url($path);
    }
}
