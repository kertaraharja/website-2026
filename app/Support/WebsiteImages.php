<?php

declare(strict_types=1);

namespace App\Support;

use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Intervention\Image\Format;
use RuntimeException;

enum WebsiteImages: string
{
    case News = 'news';
    case Promotion = 'promotions';
    case Product = 'products';
    case BoardMember = 'board-members';
    case Branch = 'branches';

    public const PREFIX = 'website_official/';

    public static function keyPattern(): string
    {
        return '(?:'.implode('|', array_column(self::cases(), 'value')).')/[0-9]{6}/[a-zA-Z0-9]{26}\.webp';
    }

    public static function previewUrl(string $path): string
    {
        return self::disk($path) === 's3'
            ? route('admin.image-preview', ['key' => substr($path, strlen(self::PREFIX))])
            : ImageUrlResolver::resolve($path);
    }

    public static function disk(string $path): string
    {
        return preg_match('~^'.self::PREFIX.self::keyPattern().'$~D', $path) ? 's3' : 'public';
    }

    public function store(string $webp): string
    {
        $path = self::PREFIX.$this->value.'/'.now()->format('Ym').'/'.Str::ulid().'.webp';
        if (! Storage::disk('s3')->put($path, $webp, ['ContentType' => 'image/webp'])) {
            throw new RuntimeException('Gambar gagal disimpan ke S3.');
        }

        if ($size = getimagesizefromstring($webp)) {
            \Illuminate\Support\Facades\Cache::put('image-size:'.$path, [$size[0], $size[1]], now()->addDays(30));
        }

        return $path;
    }

    public function crop(string $original, int $x, int $y, int $width, int $height): string
    {
        $bytes = Storage::disk(self::disk($original))->get($original);
        $image = WebpImageEncoder::decodeBinary($bytes);
        abort_if($x < 0 || $y < 0 || $width <= 0 || $height <= 0 ||
            $x + $width > $image->width() || $y + $height > $image->height(), 422);

        return $this->store((string) $image->crop($width, $height, $x, $y)
            ->encodeUsingFormat(Format::WEBP, quality: 82));
    }
}
