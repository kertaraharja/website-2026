<?php

namespace Database\Seeders;

use App\Models\RegulatoryBadge;
use Illuminate\Database\Seeder;

class RegulatoryBadgeSeeder extends Seeder
{
    /**
     * Baseline regulator/logo badges shown in the footer's "diawasi oleh..."
     * strip. image_path values already exist on the 'public' disk (Supabase
     * Storage) — uploaded once when this feature was built.
     */
    public function run(): void
    {
        $defaults = [
            ['name' => 'BPR', 'image_path' => 'regulatory-badges/bpr-generic.png', 'link_url' => null, 'sort_order' => 0, 'is_active' => true],
            ['name' => 'OJK', 'image_path' => 'regulatory-badges/ojk.webp', 'link_url' => null, 'sort_order' => 1, 'is_active' => false],
            ['name' => 'LPS', 'image_path' => 'regulatory-badges/lps.webp', 'link_url' => 'https://apps.lps.go.id/BankPesertaLPSRate', 'sort_order' => 2, 'is_active' => false],
        ];

        foreach ($defaults as $data) {
            RegulatoryBadge::firstOrCreate(['name' => $data['name']], $data);
        }
    }
}
