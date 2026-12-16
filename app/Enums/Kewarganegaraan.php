<?php

declare(strict_types=1);

namespace App\Enums;

enum Kewarganegaraan: string
{
    case WNI = 'wni';
    case WNA = 'wna';

    public function label(): string
    {
        return match($this) {
            self::WNI => 'WNI',
            self::WNA => 'WNA',
        };
    }
}
