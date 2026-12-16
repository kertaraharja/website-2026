<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Media;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

/**
 * Menyajikan lampiran e-form (KTP/selfie/dokumen pendukung) yang disimpan di
 * disk 'local' (privat). File-file ini data pribadi nasabah — tidak boleh
 * punya URL publik seperti disk 'public'. Rute ini di belakang middleware
 * 'auth', dan otorisasinya dicek lagi di sini (sama seperti
 * EFormResource::canViewAny()) supaya cuma admin/staf yang punya izin
 * EForm yang bisa melihat/download.
 */
class EFormMediaController extends Controller
{
    public function show(Media $media): StreamedResponse
    {
        abort_unless(
            $media->mediable_type === \App\Models\EForm::class
                && (auth()->user()?->hasRole('admin') || auth()->user()?->hasPermissionTo('access_EForm')),
            403
        );

        abort_unless(Storage::disk('local')->exists($media->file_path), 404);

        return Storage::disk('local')->response(
            $media->file_path,
            $media->original_name,
            ['Content-Type' => $media->mime_type]
        );
    }
}
