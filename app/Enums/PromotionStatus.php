<?php

declare(strict_types=1);

namespace App\Enums;

enum PromotionStatus: string
{
    case ACTIVE = 'active';
    case EXPIRED = 'expired';

    public function label(): string
    {
        return match($this) {
            self::ACTIVE => 'Aktif',
            self::EXPIRED => 'Kedaluwarsa',
        };
    }
}
