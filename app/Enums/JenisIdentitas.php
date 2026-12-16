<?php

declare(strict_types=1);

namespace App\Enums;

enum JenisIdentitas: string
{
    case KTP = 'ktp';
    case PASSPORT = 'passport';

    public function label(): string
    {
        return match($this) {
            self::KTP => 'KTP',
            self::PASSPORT => 'Paspor',
        };
    }
}
