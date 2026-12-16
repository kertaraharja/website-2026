<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Banner;
use App\Enums\BannerPosition;

class BannerHeaderSeeder extends Seeder
{
    public function run(): void
    {
        $headers = [
            [
                'title' => 'Pinjaman',
                'position' => BannerPosition::HEADER_PINJAMAN,
            ],
            [
                'title' => 'Simpanan',
                'position' => BannerPosition::HEADER_SIMPANAN,
            ],
            [
                'title' => 'Laporan Publikasi',
                'position' => BannerPosition::HEADER_LAPORAN,
            ],
            [
                'title' => 'Customer Service',
                'position' => BannerPosition::HEADER_LAYANAN_CS,
            ],
            [
                'title' => 'Kantor Cabang',
                'position' => BannerPosition::HEADER_LAYANAN_CABANG,
            ],
            [
                'title' => 'Jemput Dana',
                'position' => BannerPosition::HEADER_LAYANAN_JEMPUT,
            ],
            [
                'title' => 'Pusat Informasi',
                'position' => BannerPosition::HEADER_INFORMASI,
            ],
            [
                'title' => 'Komisaris & Direksi',
                'position' => BannerPosition::HEADER_PENGURUS,
            ],
        ];

        foreach ($headers as $index => $header) {
            Banner::firstOrCreate(
                ['position' => $header['position']],
                [
                    'title' => $header['title'],
                    // No real placeholder file has ever been uploaded here —
                    // leave it null so consuming views fall back to the
                    // bundled .webp placeholder instead of a broken S3 URL.
                    'image_path' => null,
                    'is_active' => true,
                    'sort_order' => $index,
                ]
            );
        }
    }
}
