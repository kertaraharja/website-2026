<?php

namespace Tests\Feature;

use App\Models\PublicationReport;
use App\Support\ReportPdf;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ReportPdfTest extends TestCase
{
    public function test_signed_download_uses_s3_and_forces_attachment(): void
    {
        config(['filesystems.disks.s3' => [
            'driver' => 's3', 'key' => 'test', 'secret' => 'test',
            'bucket' => 'example-reports', 'region' => 'ap-southeast-1',
        ]]);
        Storage::forgetDisk('s3');
        $report = new PublicationReport(['title' => 'Laporan Triwulan IV 2026']);
        $this->assertNull($report->downloadUrl());
        $report->pdf_path = 'website_official/publication-reports/202612/'.str_repeat('A', 26).'.pdf';
        $url = $report->downloadUrl();
        $this->assertSame('example-reports.s3.ap-southeast-1.amazonaws.com', parse_url($url, PHP_URL_HOST));
        $this->assertSame('/'.$report->pdf_path, parse_url($url, PHP_URL_PATH));
        parse_str(parse_url($url, PHP_URL_QUERY), $params);
        $this->assertArrayHasKey('X-Amz-Signature', $params);
        $this->assertSame('attachment; filename="laporan-triwulan-iv-2026.pdf"', $params['response-content-disposition']);
        $this->assertStringNotContainsString('response-content-disposition', ReportPdf::url($report->pdf_path));
    }

    public function test_upload_and_replacement_preserve_shared_files(): void
    {
        if (! extension_loaded('pdo_sqlite')) {
            $this->markTestSkipped('Requires pdo_sqlite.');
        }
        $this->assertSame('sqlite', config('database.default'));
        $this->assertSame(':memory:', config('database.connections.sqlite.database'));
        (require database_path('migrations/2026_07_16_072512_create_publication_reports_table.php'))->up();
        $local = Storage::fake('public');
        $s3 = Storage::fake('s3');
        $old = 'reports/pdfs/old.pdf';
        $local->put($old, '%PDF-1.4');
        $report = PublicationReport::create(['title' => 'Laporan', 'year' => 2025, 'pdf_path' => $old]);
        $this->assertSame($local->url($old), $report->downloadUrl());
        $bytes = "%PDF-1.4\n%%EOF";
        $path = ReportPdf::store(UploadedFile::fake()->createWithContent('test.PDF', $bytes));
        $this->assertStringStartsWith('website_official/publication-reports/'.now()->format('Ym').'/', $path);
        $this->assertSame('s3', ReportPdf::disk($path));
        $this->assertSame($bytes, $s3->get($path));
        $report->update(['pdf_path' => $path]);
        $local->assertMissing($old);
        $this->assertSame(strlen($bytes).' bytes', $report->file_size);
        $copy = $report->replicate();
        $copy->save();
        $report->delete();
        $s3->assertExists($path);
        $copy->delete();
        $s3->assertMissing($path);
    }
}
