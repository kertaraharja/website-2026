<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\Category;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;

class CategoryService
{
    public function getAll(): Collection
    {
        return Cache::remember('categories.all', 3600, function () {
            return Category::orderBy('name')->get();
        });
    }
}
