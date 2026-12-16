<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class BranchSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        \App\Models\Branch::truncate();

        $branches = [
            [
                'name' => 'Kantor Pusat Operasional (KPO)',
                'type' => 'Kantor Pusat',
                'address' => 'Jl. Raya Soreang No. 26, Soreang',
                'phone' => '(022) 5891234',
                'email' => 'pusat@bankkertaraharja.co.id',
                'map_url' => 'https://maps.google.com/?q=Soreang',
                'image_url' => 'branches/01.webp',
            ],
            [
                'name' => 'Kantor Pusat Non Operasional (KPNO)',
                'type' => 'Kantor Pusat',
                'address' => 'Jl. Raya Soreang No. 26, Soreang',
                'phone' => '(022) 5891234',
                'email' => 'kpno@bankkertaraharja.co.id',
                'map_url' => 'https://maps.google.com/?q=Soreang',
                'image_url' => 'branches/02.webp',
            ],
            [
                'name' => 'Kantor Cabang Banjaran',
                'type' => 'Kantor Cabang',
                'address' => 'Jl. Alun-Alun Timur No. 19, Banjaran',
                'phone' => '(022) 5941234',
                'email' => 'banjaran@bankkertaraharja.co.id',
                'map_url' => 'https://maps.google.com/?q=Banjaran',
                'image_url' => 'branches/03.webp',
            ],
            [
                'name' => 'Kantor Cabang Ciwidey',
                'type' => 'Kantor Cabang',
                'address' => 'Jl. Pajagalan Lama No. 02, Ciwidey',
                'phone' => '(022) 5921234',
                'email' => 'ciwidey@bankkertaraharja.co.id',
                'map_url' => 'https://maps.google.com/?q=Ciwidey',
            ],
            [
                'name' => 'Kantor Cabang Pameungpeuk',
                'type' => 'Kantor Cabang',
                'address' => 'Jl. Raya Banjaran No. 503, Pameungpeuk',
                'phone' => '(022) 5941235',
                'email' => 'pameungpeuk@bankkertaraharja.co.id',
                'map_url' => 'https://maps.google.com/?q=Pameungpeuk',
                'image_url' => 'branches/05.webp',
            ],
            [
                'name' => 'Kantor Cabang Pangalengan',
                'type' => 'Kantor Cabang',
                'address' => 'Jl. Raya Pangalengan No. 247, Pangalengan',
                'phone' => '(022) 5971234',
                'email' => 'pangalengan@bankkertaraharja.co.id',
                'map_url' => 'https://maps.google.com/?q=Pangalengan',
            ],
            [
                'name' => 'Kantor Cabang Ciparay',
                'type' => 'Kantor Cabang',
                'address' => 'Jl. Laswi No. 52, Pakutandang, Ciparay',
                'phone' => '(022) 5951234',
                'email' => 'ciparay@bankkertaraharja.co.id',
                'map_url' => 'https://maps.google.com/?q=Ciparay',
            ],
            [
                'name' => 'Kantor Cabang Cicalengka',
                'type' => 'Kantor Cabang',
                'address' => 'Jl. Dipatiukur No. 15, Cicalengka',
                'phone' => '(022) 7951234',
                'email' => 'cicalengka@bankkertaraharja.co.id',
                'map_url' => 'https://maps.google.com/?q=Cicalengka',
            ],
            [
                'name' => 'Kantor Cabang Paseh',
                'type' => 'Kantor Cabang',
                'address' => 'Jl. Cipaku No. 65 Ebah, Majalaya',
                'phone' => '(022) 5921235',
                'email' => 'paseh@bankkertaraharja.co.id',
                'map_url' => 'https://maps.google.com/?q=Paseh',
            ],
            [
                'name' => 'Kantor Cabang Majalaya',
                'type' => 'Kantor Cabang',
                'address' => 'Jl. Manirancan No. 114, Solokan Jeruk',
                'phone' => '(022) 5921236',
                'email' => 'majalaya@bankkertaraharja.co.id',
                'map_url' => 'https://maps.google.com/?q=Majalaya',
            ],
            [
                'name' => 'Kantor Cabang Cicadas',
                'type' => 'Kantor Cabang',
                'address' => 'Jl. Raya Tagog Cileunyi No. 204',
                'phone' => '(022) 7801234',
                'email' => 'cicadas@bankkertaraharja.co.id',
                'map_url' => 'https://maps.google.com/?q=Cicadas',
                'image_url' => 'branches/11.webp',
            ],
            [
                'name' => 'Kantor Cabang Padalarang',
                'type' => 'Kantor Cabang',
                'address' => 'Jl. Raya Ciburuy No. 652, Padalarang',
                'phone' => '(022) 6801234',
                'email' => 'padalarang@bankkertaraharja.co.id',
                'map_url' => 'https://maps.google.com/?q=Padalarang',
            ],
            [
                'name' => 'Kantor Cabang Batujajar',
                'type' => 'Kantor Cabang',
                'address' => 'Jl. Batujajar Barat No. 78',
                'phone' => '(022) 6861234',
                'email' => 'batujajar@bankkertaraharja.co.id',
                'map_url' => 'https://maps.google.com/?q=Batujajar',
            ],
            [
                'name' => 'Kantor Cabang Sindangkerta',
                'type' => 'Kantor Cabang',
                'address' => 'Jl. Raya Cililin No. 155, Cililin',
                'phone' => '(022) 6941234',
                'email' => 'sindangkerta@bankkertaraharja.co.id',
                'map_url' => 'https://maps.google.com/?q=Sindangkerta',
                'image_url' => 'branches/14.webp',
            ],
            [
                'name' => 'Kantor Cabang Cikalongwetan',
                'type' => 'Kantor Cabang',
                'address' => 'Jl. Raya Purwakarta No. 37',
                'phone' => '(022) 6971234',
                'email' => 'cikalongwetan@bankkertaraharja.co.id',
                'map_url' => 'https://maps.google.com/?q=Cikalongwetan',
                'image_url' => 'branches/15.webp',
            ],
            [
                'name' => 'Kantor Cabang Cipeundey',
                'type' => 'Kantor Cabang',
                'address' => 'Jl. Raya Cipeundey No. 479',
                'phone' => '(022) 6981234',
                'email' => 'cipeundey@bankkertaraharja.co.id',
                'map_url' => 'https://maps.google.com/?q=Cipeundey',
                'image_url' => 'branches/16.webp',
            ],
        ];

        foreach ($branches as $branch) {
            \App\Models\Branch::create($branch);
        }
    }
}
