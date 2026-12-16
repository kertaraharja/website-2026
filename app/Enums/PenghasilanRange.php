<?php

declare(strict_types=1);

namespace App\Enums;

enum PenghasilanRange: string
{
    case UNDER_1JT = 'under_1jt';
    case R1_3JT = '1_3jt';
    case R3_5JT = '3_5jt';
    case R5_10JT = '5_10jt';
    case ABOVE_10JT = 'above_10jt';

    public function label(): string
    {
        return match($this) {
            self::UNDER_1JT => '< Rp. 1.000.000,-',
            self::R1_3JT => 'Rp. 1.000.000,- - Rp. 3.000.000,-',
            self::R3_5JT => 'Rp. 3.000.000,- - Rp. 5.000.000,-',
            self::R5_10JT => 'Rp. 5.000.000,- - Rp. 10.000.000,-',
            self::ABOVE_10JT => '> Rp. 10.000.000,-',
        };
    }
}
