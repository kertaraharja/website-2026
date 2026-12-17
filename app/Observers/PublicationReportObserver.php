<?php

declare(strict_types=1);

namespace App\Observers;

use App\Models\PublicationReport;
use App\Services\FileUploadService;
use App\Support\ReportPdf;
use Illuminate\Support\Facades\Cache;

class PublicationReportObserver
{
    public function __construct(private readonly FileUploadService $files) {}

    public function updated(PublicationReport $report): void
    {
        if ($report->wasChanged('pdf_path') && $report->getOriginal('pdf_path')) {
            $this->removePdf($report->getOriginal('pdf_path'));
        }
    }

    private function removePdf(?string $path): void
    {
        if ($path && ! PublicationReport::where('pdf_path', $path)->exists()) {
            $this->files->delete($path, ReportPdf::disk($path));
            Cache::forget('report-file-size:'.md5($path));
        }
    }

    public function saved(PublicationReport $report): void
    {
        Cache::forget('reports.grouped');
    }

    public function deleted(PublicationReport $report): void
    {
        $this->removePdf($report->pdf_path);
        Cache::forget('reports.grouped');
    }
}
