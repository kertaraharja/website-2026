<?php

namespace App\Filament;

use App\Support\WebsiteImages;
use App\Support\WebpImageEncoder;
use Filament\Forms\Components\FileUpload;
use Livewire\Features\SupportFileUploads\TemporaryUploadedFile;

final class WebsiteImageUpload
{
    public static function make(WebsiteImages $folder, string $name): FileUpload
    {
        return FileUpload::make($name)
            ->disk('s3')
            // A single gallery can contain both local and S3 files.
            ->fetchFileInformation(false)
            ->getUploadedFileUsing(fn (string $file): array => [
                'name' => basename($file),
                'size' => 0,
                'type' => null,
                'url' => WebsiteImages::previewUrl($file),
            ])
            ->saveUploadedFileUsing(fn (TemporaryUploadedFile $file): string =>
                $folder->store(WebpImageEncoder::encodeFromPath($file->getRealPath())));
    }
}
