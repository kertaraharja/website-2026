<?php

declare(strict_types=1);

namespace App\Observers;

use App\Models\PublicationReport;
use App\Services\FileUploadService;
use Illuminate\Support\Facades\Cache;

class PublicationReportObserver
{
    public function __construct(private readonly FileUploadService $files) {}

    public function updating(PublicationReport $report): void
    {
        if ($report->isDirty('pdf_path') && $report->getOriginal('pdf_path')) {
            $this->files->delete($report->getOriginal('pdf_path'));
        }
    }

    public function saved(PublicationReport $report): void
    {
        Cache::forget('reports.grouped');
    }

    public function deleted(PublicationReport $report): void
    {
        $this->files->delete($report->pdf_path);
        Cache::forget('reports.grouped');
    }
}
