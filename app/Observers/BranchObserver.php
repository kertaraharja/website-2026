<?php

declare(strict_types=1);

namespace App\Observers;

use App\Models\Branch;
use Illuminate\Support\Facades\Cache;

class BranchObserver
{
    public function saved(Branch $branch): void
    {
        Cache::forget('branches.all');
        Cache::forget('eform.branches');
    }

    public function deleted(Branch $branch): void
    {
        Cache::forget('branches.all');
        Cache::forget('eform.branches');
    }
}
