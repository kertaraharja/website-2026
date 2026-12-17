<?php

namespace App\Http\Controllers\Web;

use App\Support\WebsiteImages;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ImagePreviewController
{
    public function __invoke(string $key): StreamedResponse
    {
        $stream = Storage::disk('s3')->readStream(WebsiteImages::PREFIX.$key);
        abort_unless(is_resource($stream), 404);

        return response()->stream(static function () use ($stream) {
            fpassthru($stream);
            fclose($stream);
        }, 200, [
            'Content-Type' => 'image/webp',
            'Cache-Control' => 'private, max-age=86400, immutable',
        ]);
    }
}
