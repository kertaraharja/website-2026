<?php

declare(strict_types=1);

namespace App\Observers;

use App\Models\CompanyProfile;
use App\Observers\Concerns\ClearsOldImage;
use Illuminate\Support\Facades\Cache;

class CompanyProfileObserver
{
    use ClearsOldImage;

    public function updating(CompanyProfile $companyProfile): void
    {
        $this->replaceImage($companyProfile);
    }

    public function saved(CompanyProfile $companyProfile): void
    {
        Cache::forget('company-profile.active');
    }

    public function deleted(CompanyProfile $companyProfile): void
    {
        $this->removeImage($companyProfile);
        Cache::forget('company-profile.active');
    }
}
