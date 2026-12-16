<?php

declare(strict_types=1);

namespace App\Enums;

enum BoardMemberType: string
{
    case KOMISARIS = 'komisaris';
    case DIREKSI = 'direksi';

    public function label(): string
    {
        return match($this) {
            self::KOMISARIS => 'Dewan Komisaris',
            self::DIREKSI => 'Dewan Direksi',
        };
    }
}
