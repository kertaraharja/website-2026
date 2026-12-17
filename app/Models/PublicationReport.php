<?php

declare(strict_types=1);

namespace App\Models;

use App\Observers\PublicationReportObserver;
use App\Support\ReportPdf;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Database\Eloquent\Attributes\ObservedBy;
use Illuminate\Database\Eloquent\Model;

#[ObservedBy(PublicationReportObserver::class)]
class PublicationReport extends Model
{
    protected $fillable = [
        'title',
        'year',
        'period',
        'pdf_path',
        'published_at',
    ];

    protected function casts(): array
    {
        return [
            'year' => 'integer',
            'published_at' => 'datetime',
        ];
    }

    public function downloadName(): string
    {
        return (Str::limit(Str::slug($this->title), 140, '') ?: 'laporan-publikasi').'.pdf';
    }

    public function downloadUrl(): ?string
    {
        return $this->pdf_path ? ReportPdf::url($this->pdf_path, $this->downloadName()) : null;
    }

    public function getFileSizeAttribute(): string
    {
        if (! $this->pdf_path) {
            return 'N/A';
        }

        // Keyed by path (not model id), same pattern as app/Support/ImageFit.php
        // — an uncached exists()+size() round-trip per row was hitting S3 twice
        // for every report on every request to reports/index.blade.php's list.
        $cacheKey = 'report-file-size:'.md5($this->pdf_path);

        return \Illuminate\Support\Facades\Cache::rememberForever($cacheKey, function () {
            $disk = Storage::disk(ReportPdf::disk($this->pdf_path));
            if (! $disk->exists($this->pdf_path)) {
                return 'N/A';
            }

            $bytes = $disk->size($this->pdf_path);

            if ($bytes >= 1048576) {
                return number_format($bytes / 1048576, 2) . ' mb';
            } elseif ($bytes >= 1024) {
                return number_format($bytes / 1024, 2) . ' kb';
            } elseif ($bytes > 1) {
                return $bytes . ' bytes';
            } elseif ($bytes == 1) {
                return $bytes . ' byte';
            } else {
                return '0 bytes';
            }
        });
    }
}
