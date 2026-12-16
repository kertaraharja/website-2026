<?php

namespace Database\Seeders;

use App\Models\Service;
use Illuminate\Database\Seeder;

class ServiceSeeder extends Seeder
{
    /**
     * Baseline "Layanan Individu" cards. Seeded as real rows (not a code
     * fallback) so admins can add more cards via CMS without these
     * disappearing — the services.blade.php fallback only kicks in when the
     * table is truly empty.
     */
    public function run(): void
    {
        $defaults = [
            ['icon' => 'truck', 'title' => 'Jemput Dana', 'description' => 'Layanan jemput dana untuk Anda yang super sibuk.', 'sort_order' => 0],
            ['icon' => 'chat-bubble-left-right', 'title' => 'Customer Services', 'description' => 'Memberikan layanan prima untuk debitur serta informasi dan layanan perbankan.', 'sort_order' => 1],
            ['icon' => 'building-office-2', 'title' => 'Jaringan Cabang', 'description' => 'Kantor cabang kami tersebar di beberapa daerah Kabupaten Bandung.', 'sort_order' => 2],
        ];

        foreach ($defaults as $data) {
            Service::firstOrCreate(['title' => $data['title']], $data);
        }
    }
}
