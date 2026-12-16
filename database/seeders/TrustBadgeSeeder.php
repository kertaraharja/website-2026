<?php

namespace Database\Seeders;

use App\Models\TrustBadge;
use Illuminate\Database\Seeder;

class TrustBadgeSeeder extends Seeder
{
    /**
     * Baseline trust-banner badges, seeded as real rows for the same reason
     * as ServiceSeeder — so adding a new badge via CMS doesn't wipe these out.
     */
    public function run(): void
    {
        $defaults = [
            ['icon' => 'shield-check', 'title' => 'Aman & Terpercaya', 'description' => 'Diawasi Penuh oleh OJK & LPS', 'sort_order' => 0],
            ['icon' => 'building-office-2', 'title' => 'Milik Pemerintah', 'description' => 'BUMD Kabupaten Bandung', 'sort_order' => 1],
            ['icon' => 'clock', 'title' => '50+ Tahun Melayani', 'description' => 'Membangun Ekonomi Daerah', 'sort_order' => 2],
        ];

        foreach ($defaults as $data) {
            TrustBadge::firstOrCreate(['title' => $data['title']], $data);
        }
    }
}
