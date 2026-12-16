<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\CompanyProfile;
use Illuminate\Support\Facades\Cache;

class CompanyProfileService
{
    public function getActive(): ?CompanyProfile
    {
        return Cache::remember('company-profile.active', 3600, function () {
            return CompanyProfile::active()->latest()->first();
        });
    }
}
