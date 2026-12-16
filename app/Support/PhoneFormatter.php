<?php

declare(strict_types=1);

namespace App\Support;

class PhoneFormatter
{
    public static function format(string $phone): string
    {
        $phone = preg_replace('/[^0-9]/', '', $phone);
        
        if (str_starts_with($phone, '0')) {
            $phone = '62' . substr($phone, 1);
        }

        return $phone;
    }
}
