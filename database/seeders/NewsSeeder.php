<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class NewsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        \App\Models\News::truncate();

        $beritaEkonomi = \App\Models\Category::firstOrCreate(['slug' => 'berita-ekonomi'], ['name' => 'Berita Ekonomi']);
        $beritaPublik = \App\Models\Category::firstOrCreate(['slug' => 'berita-publik'], ['name' => 'Berita Publik']);

        \App\Models\News::create([
            'title' => 'Peringatan HUT Bank Kerta Raharja ke-50',
            'slug' => 'hut-bank-kerta-raharja-ke-50',
            'category_id' => $beritaEkonomi->id,
            'content' => '<p>Bank Kerta Raharja merayakan hari jadinya yang ke-50 dengan semangat baru untuk terus melayani masyarakat Kabupaten Bandung.</p>',
            'excerpt' => 'Bank Kerta Raharja merayakan hari jadinya yang ke-50.',
            'published_at' => now(),
            'is_active' => true,
            'show_on_home' => false,
        ]);
        
        \App\Models\News::create([
            'title' => 'Pengumuman RUPS Tahunan 2026',
            'slug' => 'pengumuman-rups-tahunan-2026',
            'category_id' => $beritaPublik->id,
            'content' => '<p>Dengan ini diumumkan bahwa Bank Kerta Raharja akan mengadakan Rapat Umum Pemegang Saham Tahunan pada bulan Agustus mendatang.</p>',
            'excerpt' => 'Pengumuman RUPS Tahunan 2026.',
            'published_at' => now(),
            'is_active' => true,
            'show_on_home' => false,
        ]);
    }
}
