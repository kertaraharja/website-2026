<?php

declare(strict_types=1);

namespace App\Support;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Storage;

class ImageFit
{
    private const MIN_DIMENSION = 400;

    private const RATIO_TOLERANCE = 0.20;

    /**
     * Decide whether a stored image should be shown letterboxed (object-contain
     * on a blurred background) instead of full-bleed object-cover, because it's
     * either too small to upscale cleanly or its aspect ratio deviates too far
     * from the target box.
     *
     * @param  string  $path  Path relative to the 'public' disk (e.g. $model->image_path).
     * @param  string|null  $ratio  Target ratio as "W/H" (e.g. "4/3"), or null to skip the ratio check.
     */
    public static function shouldLetterbox(string $path, ?string $ratio = null): bool
    {
        $disk = WebsiteImages::disk($path);
        if ($disk === 'public' && ! Storage::disk($disk)->exists($path)) {
            return false;
        }

        // lastModified() ikut dipakai sebagai bagian cache key — kalau file
        // di path yang sama diganti (mis. lewat fitur crop ulang), mtime-nya
        // berubah dan otomatis menghasilkan key baru, jadi keputusan lama
        // nggak pernah nyangkut permanen ke file yang sudah beda.
        $lastModified = $disk === 's3' ? 0 : Storage::disk($disk)->lastModified($path);
        $cacheKey = 'image-fit:'.md5($path.'|'.($ratio ?? 'fluid').'|'.$lastModified);

        return Cache::remember($cacheKey, now()->addDays(30), function () use ($path, $ratio, $disk) {
            $size = $disk === 's3'
                ? Cache::get('image-size:'.$path, false)
                : @getimagesizefromstring(Storage::disk($disk)->get($path) ?? '');

            if ($size === false || $size[0] <= 0 || $size[1] <= 0) {
                return false;
            }

            [$width, $height] = $size;

            if (min($width, $height) < self::MIN_DIMENSION) {
                return true;
            }

            if ($ratio !== null) {
                [$targetWidth, $targetHeight] = array_map('floatval', explode('/', $ratio));

                if ($targetWidth > 0 && $targetHeight > 0) {
                    $targetRatio = $targetWidth / $targetHeight;
                    $sourceRatio = $width / $height;
                    $deviation = abs($sourceRatio - $targetRatio) / $targetRatio;

                    if ($deviation > self::RATIO_TOLERANCE) {
                        return true;
                    }
                }
            }

            return false;
        });
    }
}
