<?php

namespace Database\Seeders;

use App\Models\PublicationReport;
use Illuminate\Database\Seeder;

class PublicationReportSeeder extends Seeder
{
    public function run(): void
    {
        // Catatan: seeder ini SENGAJA tidak mengisi pdf_path. Sebelumnya
        // seeder ini menaruh path palsu ('reports/q1-2024.pdf' dkk) yang
        // filenya nggak pernah benar-benar ada — hasilnya link download di
        // halaman /laporan-publikasi 404 buat setiap baris seed-an. PDF
        // asli cuma bisa ada lewat upload manual di Filament
        // (PublicationReportResource, folder reports/pdfs/), jadi pdf_path
        // dibiarkan null di sini sampai memang di-upload.
        $reports = [
            ['title' => 'Laporan Keuangan Q1 2024', 'year' => 2024, 'period' => 'Q1', 'published_at' => now()],
            ['title' => 'Laporan Keuangan Q2 2024', 'year' => 2024, 'period' => 'Q2', 'published_at' => now()],
            ['title' => 'Laporan Keuangan Tahunan 2023', 'year' => 2023, 'period' => 'Tahunan', 'published_at' => now()->subYear()],
            ['title' => 'Laporan Keuangan Tahunan 2022', 'year' => 2022, 'period' => 'Tahunan', 'published_at' => now()->subYears(2)],
        ];

        foreach ($reports as $report) {
            PublicationReport::updateOrCreate(
                ['title' => $report['title']],
                $report
            );
        }
    }
}
