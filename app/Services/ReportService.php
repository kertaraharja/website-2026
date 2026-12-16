<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\PublicationReport;
use Illuminate\Support\Facades\Cache;

class ReportService
{
    public function getGroupedByYear()
    {
        return Cache::remember('reports.grouped', 3600, function () {
            return PublicationReport::orderByDesc('year')
                ->orderByDesc('published_at')
                ->get()
                ->groupBy('year');
        });
    }
}
