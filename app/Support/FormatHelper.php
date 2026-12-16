<?php

declare(strict_types=1);

namespace App\Support;

use Illuminate\Support\Str;

class FormatHelper
{
    public static function excerpt(?string $text, int $limit = 150): string
    {
        return Str::limit(trim(strip_tags((string) $text)), $limit);
    }

    public static function initials(string $name): string
    {
        $words = array_filter(preg_split('/\s+/', trim($name)));

        return collect($words)
            ->take(2)
            ->map(fn (string $word) => mb_strtoupper(mb_substr($word, 0, 1)))
            ->implode('');
    }
}
