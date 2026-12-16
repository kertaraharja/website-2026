<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\Setting;
use Illuminate\Support\Facades\Cache;

class SettingService
{
    public function getAll(): array
    {
        return Cache::rememberForever('company_settings', function () {
            return Setting::pluck('value', 'key')->toArray();
        });
    }

    public function get(string $key, mixed $default = null): mixed
    {
        $settings = $this->getAll();
        return $settings[$key] ?? $default;
    }
}
