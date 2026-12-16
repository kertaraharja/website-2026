<?php

declare(strict_types=1);

namespace App\Enums;

enum PendidikanTerakhir: string
{
    case SD = 'sd';
    case SMP = 'smp';
    case SMA = 'sma';
    case D3 = 'd3';
    case S1 = 's1';
    case S2_S3 = 's2_s3';
    case LAINNYA = 'lainnya';

    public function label(): string
    {
        return match($this) {
            self::SD => 'SD dan Sederajat',
            self::SMP => 'SLTP dan Sederajat',
            self::SMA => 'SMU dan Sederajat',
            self::D3 => 'Diploma',
            self::S1 => 'S1 Sarjana',
            self::S2_S3 => 'S2/S3/Master/Doktor',
            self::LAINNYA => 'Lainnya',
        };
    }
}
