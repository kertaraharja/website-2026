<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        \App\Models\Category::truncate();

        \App\Models\Category::create(['name' => 'Berita Ekonomi', 'slug' => 'berita-ekonomi']);
        \App\Models\Category::create(['name' => 'Berita Publik', 'slug' => 'berita-publik']);
        
        // When categories are reset, we should also re-seed news so the relations match.
        \Illuminate\Support\Facades\Artisan::call('db:seed', ['--class' => 'NewsSeeder', '--force' => true]);
    }
}
