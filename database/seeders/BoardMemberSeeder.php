<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class BoardMemberSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        \App\Models\BoardMember::truncate();

        $board = [
            ['type' => 'komisaris', 'name' => 'Drs. H. Idat Mustari Sutarya, S.H., M.H', 'position' => 'Komisaris Utama', 'file' => 'komisaris utama.webp', 'sort_order' => 1],
            ['type' => 'komisaris', 'name' => 'Firman Budiawan, S.H., M.H.', 'position' => 'Komisaris Independen', 'file' => 'komisaris independen.webp', 'sort_order' => 2],
            ['type' => 'komisaris', 'name' => 'H. Uya Mulyana, S.H.I.', 'position' => 'Komisaris Independen', 'file' => 'komisaris independen2.webp', 'sort_order' => 3],
            ['type' => 'direksi', 'name' => 'Ir. H. Aep Hendar Cahyad, M.H', 'position' => 'Direktur Utama', 'file' => 'Ir. H. Aep Hendar Cahyad, M.H.webp', 'sort_order' => 1],
            ['type' => 'direksi', 'name' => 'Evi Yulianti, S.T.', 'position' => 'Direktur Kepatuhan', 'file' => 'Evi Yulianti, S.T..webp', 'sort_order' => 2],
            ['type' => 'direksi', 'name' => 'Roni Maryono, S.E.', 'position' => 'Direktur Operasional', 'file' => 'Roni Maryono, S.E..webp', 'sort_order' => 3],
        ];

        foreach ($board as $member) {
            // These source photos only ever exist at public/media/*.webp (a
            // bundled webroot asset, not a real upload) — a leading-slash path
            // is resolved directly by HasImage as a webroot asset (see
            // app/Traits/HasImage.php), so no need to upload it to the
            // 'public' disk (S3/Supabase) at all.
            \App\Models\BoardMember::create([
                'name' => $member['name'],
                'type' => $member['type'],
                'position' => $member['position'],
                'image_path' => '/media/'.$member['file'],
                'sort_order' => $member['sort_order'],
                'is_active' => true,
            ]);
        }
    }
}
