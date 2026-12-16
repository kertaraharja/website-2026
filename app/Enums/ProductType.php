<?php

declare(strict_types=1);

namespace App\Enums;

enum ProductType: string
{
    case LOAN = 'loan';
    case SAVING = 'saving';

    public function label(): string
    {
        return match($this) {
            self::LOAN => 'Kredit / Pinjaman',
            self::SAVING => 'Simpanan / Tabungan',
        };
    }

    public function slug(): string
    {
        return match($this) {
            self::LOAN => 'pinjaman',
            self::SAVING => 'simpanan',
        };
    }
}
