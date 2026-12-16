<?php

declare(strict_types=1);

namespace App\Enums;

enum StatusPerkawinan: string
{
    case KAWIN = 'kawin';
    case BELUM_KAWIN = 'belum_kawin';
    case JANDA = 'janda';
    case DUDA = 'duda';
    case TIDAK_DIKETAHUI = 'tidak_diketahui';

    public function label(): string
    {
        return match($this) {
            self::KAWIN => 'Kawin',
            self::BELUM_KAWIN => 'Belum Kawin',
            self::JANDA => 'Janda',
            self::DUDA => 'Duda',
            self::TIDAK_DIKETAHUI => 'Tidak Diketahui',
        };
    }
}
