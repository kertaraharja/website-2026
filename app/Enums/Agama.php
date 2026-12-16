<?php

declare(strict_types=1);

namespace App\Enums;

enum Agama: string
{
    case ISLAM = 'islam';
    case KATOLIK = 'katolik';
    case KRISTEN = 'kristen';
    case HINDU = 'hindu';
    case BUDDHA = 'buddha';
    case KONGHUCU = 'konghucu';
    case LAINNYA = 'lainnya';

    public function label(): string
    {
        return match($this) {
            self::ISLAM => 'Islam',
            self::KATOLIK => 'Katolik',
            self::KRISTEN => 'Kristen',
            self::HINDU => 'Hindu',
            self::BUDDHA => 'Buddha',
            self::KONGHUCU => 'Konghucu',
            self::LAINNYA => 'Lainnya',
        };
    }
}
