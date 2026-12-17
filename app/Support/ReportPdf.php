<?php

declare(strict_types=1);

namespace App\Support;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use RuntimeException;

final class ReportPdf
{
    private const PREFIX = 'website_official/publication-reports/';

    public static function disk(string $path): string
    {
        return preg_match('~^'.self::PREFIX.'[0-9]{6}/[a-zA-Z0-9]{26}\.pdf$~D', $path) ? 's3' : 'public';
    }

    public static function store(UploadedFile $file): string
    {
        $path = Storage::disk('s3')->putFileAs(
            self::PREFIX.now()->format('Ym'),
            $file,
            Str::ulid().'.pdf',
            ['ContentType' => 'application/pdf'],
        );

        if (! $path) {
            throw new RuntimeException('PDF laporan gagal disimpan ke S3.');
        }

        return $path;
    }

    public static function url(string $path, ?string $filename = null): string
    {
        if (self::disk($path) === 'public') {
            return Storage::disk('public')->url($path);
        }

        $options = $filename ? ['ResponseContentDisposition' => 'attachment; filename="'.$filename.'"'] : [];

        return Storage::disk('s3')->temporaryUrl($path, now()->addHour(), $options);
    }
}
