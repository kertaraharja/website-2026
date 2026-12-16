<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\Branch;
use Illuminate\Support\Facades\Cache;

class BranchService
{
    public function getAll()
    {
        return Cache::remember('branches.all', 3600, function () {
            return Branch::orderBy('sort_order')->get();
        });
    }
}
