<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\Banner;
use App\Models\CompanyProfile;
use App\Models\Promotion;
use App\Models\Service;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;

class HomeContentSeeder extends Seeder
{
    /**
     * Seeds real, publicly-available content scraped from
     * https://bankkertaraharja.co.id/ so the homepage isn't empty in dev.
     */
    public function run(): void
    {
        $tmp = storage_path('app/seed-assets');

        CompanyProfile::updateOrCreate(
            ['title' => 'Tentang BPR Kerta Raharja'],
            [
                'content' => "Bank Perkreditan Rakyat terdepan sebagai lembaga intermediasi keuangan bagi umum dalam rangka meningkatkan taraf hidup masyarakat guna mendorong pertumbuhan perekonomian dan pembangunan di daerah Kabupaten Bandung.\n\nSebagai salah satu sumber Pendapatan Asli Daerah Kabupaten Bandung.",
                'is_active' => true,
            ]
        );

        // Board members (Komisaris/Direksi) are seeded exclusively by
        // BoardMemberSeeder — this used to also seed the same 6 people here
        // with generic placeholder photos (team1-6.png), which raced with
        // BoardMemberSeeder's real named photos via updateOrCreate(). Run
        // `php artisan db:seed --class=BoardMemberSeeder` for that data.

        // Descriptions pulled verbatim (typo-corrected) from the "Layanan
        // Individu" section of https://bankkertaraharja.co.id/
        $services = [
            ['title' => 'ATM Cardless', 'description' => 'Kami memberi solusi untuk Anda yang kesulitan dengan penyimpanan kartu ATM.', 'icon' => 'credit-card', 'sort_order' => 1],
            ['title' => 'Jemput Dana', 'description' => 'Layanan jemput dana untuk Anda yang super sibuk.', 'icon' => 'truck', 'sort_order' => 2],
            ['title' => 'Customer Services', 'description' => 'Memberikan layanan prima untuk debitur serta informasi dan layanan perbankan.', 'icon' => 'chat-bubble-left-right', 'sort_order' => 3],
            ['title' => 'Jaringan Cabang', 'description' => 'Kantor cabang kami tersebar di beberapa daerah Kabupaten Bandung.', 'icon' => 'building-office-2', 'sort_order' => 4],
        ];

        foreach ($services as $service) {
            Service::updateOrCreate(
                ['title' => $service['title']],
                [
                    'description' => $service['description'],
                    'icon' => $service['icon'],
                    'sort_order' => $service['sort_order'],
                    'is_active' => true,
                ]
            );
        }

        $promotions = [
            ['title' => 'Gebyar Deposito Berhadiah Langsung', 'file' => 'promo_dep_hadiah.png'],
            ['title' => 'Bedaskeun, Pilih Hadiahmu!', 'file' => 'promo_buka_rekening_suka2.png'],
        ];

        foreach ($promotions as $promo) {
            $imagePath = null;
            $source = $tmp.DIRECTORY_SEPARATOR.'promotions'.DIRECTORY_SEPARATOR.$promo['file'];
            if (File::exists($source)) {
                $imagePath = 'promotions/'.$promo['file'];
                Storage::disk('public')->put($imagePath, File::get($source));
            }

            Promotion::updateOrCreate(
                ['title' => $promo['title']],
                [
                    // 'image_path' is derived from additional_images[0] by
                    // Promotion's own boot()::saving() hook — setting
                    // 'image_path' directly here would get overwritten to
                    // null on save.
                    'additional_images' => $imagePath ? [$imagePath] : null,
                    'is_active' => true,
                ]
            );
        }

        $heroSource = $tmp.DIRECTORY_SEPARATOR.'banners'.DIRECTORY_SEPARATOR.'hero-bds-pay.png';
        if (File::exists($heroSource)) {
            $heroPath = 'banners/hero-bds-pay.png';
            Storage::disk('public')->put($heroPath, File::get($heroSource));

            Banner::updateOrCreate(
                ['title' => 'Nikmati kemudahan pembukaan rekening Bank Kerta Raharja melalui aplikasi BDS Pay'],
                [
                    'subtitle' => 'Dengan proses yang cepat, praktis, dan aman.',
                    'image_path' => $heroPath,
                    'position' => 'hero',
                    'sort_order' => 1,
                    'is_active' => true,
                ]
            );
        }
    }
}
