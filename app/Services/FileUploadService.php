<?php

declare(strict_types=1);

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

class FileUploadService
{
    /**
     * @param  string  $disk  'public' (default, web-accessible via /storage/...)
     *                        or 'local' buat file yang TIDAK boleh diakses publik
     *                        (mis. lampiran KTP/selfie e-form).
     */
    public function upload(UploadedFile $file, string $directory = 'images', string $disk = 'public'): string
    {
        return $file->store($directory, $disk);
    }

    public function delete(?string $path, string $disk = 'public'): void
    {
        if ($path && Storage::disk($disk)->exists($path)) {
            Storage::disk($disk)->delete($path);
        }
    }
}
