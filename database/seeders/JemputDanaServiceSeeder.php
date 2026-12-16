<?php

namespace Database\Seeders;

use App\Models\Service;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class JemputDanaServiceSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $service = Service::updateOrCreate(
            ['title' => 'Jemput Dana'],
            [
                'slug' => 'jemput-dana',
                'description' => 'BPR KR memahami kebutuhan Anda yang membutuhkan layanan pengambilan atau penjemputan uang tunai dari lokasi Anda. Jemput Dana adalah jasa eksklusif yang diberikan kepada Nasabah berupa layanan penjemputan uang tunai langsung dari lokasi Anda untuk disetorkan secara aman dan dibukukan tepat waktu pada rekening Anda.',
                'icon' => null, // Will use default placeholder or uploaded image later
                'sort_order' => 1,
                'is_active' => true,
                'hero_subtitle' => 'Fokus pada bisnis Anda, biarkan kami yang mengurus setorannya.',
                'hero_features' => [
                    ['icon' => 'heroicon-o-shield-check', 'text' => 'Dana dijamin asuransi Cash in Transit'],
                    ['icon' => 'heroicon-o-clock', 'text' => 'Jadwal penjemputan sesuai kesepakatan'],
                    ['icon' => 'heroicon-o-lock-closed', 'text' => 'Dikawal oleh Petugas Pengamanan resmi'],
                    ['icon' => 'heroicon-o-clipboard-document-check', 'text' => 'Dibuktikan dengan Berita Acara Serah Terima'],
                ],
                'why_choose_title' => 'Kenapa Memilih Jemput Dana?',
                'why_choose_features' => [
                    [
                        'icon' => 'heroicon-o-hand-thumb-up',
                        'title' => 'Kemudahan Operasional',
                        'description' => 'Pelaksanaan Jemput Dana dilakukan oleh Kantor Cabang BPR KR terdekat, sehingga proses setoran hasil penjualan Nasabah — termasuk UMKM — berjalan cepat, akurat, dan efisien.',
                        'type' => 'large',
                        'list_items' => [
                            ['text' => 'Kantor Cabang tersebar di berbagai daerah Kabupaten Bandung.'],
                            ['text' => 'Rekonsiliasi hasil penjualan berjalan realtime.'],
                            ['text' => 'Mempercepat proses setoran ke dalam rekening.'],
                            ['text' => 'Meminimalkan biaya operasional Nasabah.'],
                        ],
                        'sub_cards' => null,
                    ],
                    [
                        'icon' => 'heroicon-o-finger-print',
                        'title' => 'Keamanan Berlapis',
                        'description' => 'Uang yang dijemput wajib dicover asuransi Cash in Transit, dikawal oleh Petugas Pengamanan resmi, dan disertai Berita Acara Serah Terima yang ditandatangani kedua belah pihak.',
                        'type' => 'accent',
                        'list_items' => null,
                        'sub_cards' => null,
                    ],
                    [
                        'icon' => 'heroicon-o-eye',
                        'title' => 'Transparansi',
                        'description' => 'Setiap penyerahan dana dicatat dalam Berita Acara Serah Terima dan dibukukan sesuai isian slip setoran.',
                        'type' => 'normal',
                        'list_items' => null,
                        'sub_cards' => null,
                    ],
                    [
                        'icon' => 'heroicon-o-calculator',
                        'title' => 'Metode Penghitungan & Jadwal',
                        'description' => 'Pelaksanaan dapat dilakukan secara periode, setiap hari kerja perbankan atau kalender, berdasarkan kesepakatan. Ada tiga metode penghitungan di lokasi Nasabah:',
                        'type' => 'wide',
                        'list_items' => null,
                        'sub_cards' => [
                            [
                                'title' => 'Count on Site',
                                'description' => 'Uang dihitung di lokasi nasabah secara rinci untuk semua denominasi.',
                            ],
                            [
                                'title' => 'Said to Contain',
                                'description' => 'Uang dimasukkan ke wadah terkunci/disegel, serah terima tanpa hitung fisik.',
                            ],
                            [
                                'title' => 'Global Count',
                                'description' => 'Uang disusun rapi per bundle, dihitung berdasarkan jumlah bundle.',
                            ],
                        ],
                    ],
                ],
                'how_it_works_title' => 'Cara Kerja Jemput Dana',
                'how_it_works_steps' => [
                    [
                        'icon' => 'heroicon-o-chat-bubble-left-right',
                        'title' => 'Hubungi Kami',
                        'description' => 'Ajukan permintaan Jemput Dana melalui Kantor Cabang terdekat atau Customer Service.',
                    ],
                    [
                        'icon' => 'heroicon-o-calendar-days',
                        'title' => 'Jadwalkan Kunjungan',
                        'description' => 'Sepakati waktu dan lokasi penjemputan sesuai kebutuhan operasional Anda.',
                    ],
                    [
                        'icon' => 'heroicon-o-map-pin',
                        'title' => 'Petugas Datang',
                        'description' => 'Petugas resmi kami datang ke lokasi dengan pengawalan keamanan penuh.',
                    ],
                    [
                        'icon' => 'heroicon-o-check-badge',
                        'title' => 'Dana Tersetor',
                        'description' => 'Uang dihitung, dicatat dalam Berita Acara, lalu langsung dibukukan ke rekening Anda.',
                    ],
                ],
            ]
        );
    }
}
