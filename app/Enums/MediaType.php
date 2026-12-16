<?php

declare(strict_types=1);

namespace App\Enums;

enum MediaType: string
{
    case KTP = 'ktp';
    case SELFIE = 'selfie';
    case SUPPORTING_DOCUMENT = 'supporting_document';

    public function label(): string
    {
        return match($this) {
            self::KTP => 'Foto KTP',
            self::SELFIE => 'Foto Selfie',
            self::SUPPORTING_DOCUMENT => 'Dokumen Pendukung',
        };
    }
}
