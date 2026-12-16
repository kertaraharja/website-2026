<?php

declare(strict_types=1);

namespace App\Support;

use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Intervention\Image\Drivers\Gd\Driver as GdDriver;
use Intervention\Image\Format;
use Intervention\Image\ImageManager;
use Intervention\Image\Interfaces\ImageInterface;

/**
 * Thin wrapper around Intervention Image v4 (GD driver — the only one
 * available on this host; Imagick is not installed) for the two things this
 * app needs: decode an image and re-encode it as WebP. Used both for the
 * automatic upload-to-WebP pipeline (Filament's saveUploadedFileUsing()) and
 * for the server-side "Crop Ulang" feature.
 */
class WebpImageEncoder
{
    private const DEFAULT_QUALITY = 82;

    public static function manager(): ImageManager
    {
        return new ImageManager(GdDriver::class);
    }

    /**
     * Decode an image from a local filesystem path (e.g. a freshly uploaded
     * TemporaryUploadedFile's real path) and encode it as WebP bytes.
     */
    public static function encodeFromPath(string $path, int $quality = self::DEFAULT_QUALITY): string
    {
        return (string) static::manager()->decodePath($path)->encodeUsingFormat(Format::WEBP, quality: $quality);
    }

    /**
     * Decode an image from raw bytes (e.g. Storage::get()) and encode it as
     * WebP bytes.
     */
    public static function encodeFromBinary(string $binary, int $quality = self::DEFAULT_QUALITY): string
    {
        return (string) static::manager()->decodeBinary($binary)->encodeUsingFormat(Format::WEBP, quality: $quality);
    }

    /**
     * Decode raw image bytes into an editable ImageInterface (used by the
     * "Crop Ulang" flow, which needs to call ->crop() before encoding).
     */
    public static function decodeBinary(string $binary): ImageInterface
    {
        return static::manager()->decodeBinary($binary);
    }

    /**
     * Shared "Crop Ulang" logic: always crops from $originalPath (never from
     * whatever is currently displayed), so re-cropping never degrades quality
     * or drifts from what the admin originally uploaded. Returns the new
     * WebP file's storage path — caller is responsible for updating the
     * model's display column (image_path / additional_images.0) and deleting
     * the previous display file (NOT original_image_path).
     */
    public static function cropAndStore(
        string $originalPath,
        int $x,
        int $y,
        int $width,
        int $height,
        string $directory,
        int $quality = self::DEFAULT_QUALITY,
    ): string {
        $bytes = Storage::disk('public')->get($originalPath);
        $cropped = static::decodeBinary($bytes)->crop($width, $height, $x, $y);
        $encoded = (string) $cropped->encodeUsingFormat(Format::WEBP, quality: $quality);

        $path = trim($directory, '/').'/'.Str::ulid().'.webp';
        Storage::disk('public')->put($path, $encoded);

        return $path;
    }
}
