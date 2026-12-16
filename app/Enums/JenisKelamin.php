<?php

declare(strict_types=1);

namespace App\Enums;

enum JenisKelamin: string
{
    case PRIA = 'pria';
    case WANITA = 'wanita';

    public function label(): string
    {
        return match($this) {
            self::PRIA => 'Laki - Laki',
            self::WANITA => 'Perempuan',
        };
    }
}
