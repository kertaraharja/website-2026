<?php

declare(strict_types=1);

namespace App\Enums;

use Filament\Support\Contracts\HasLabel;

enum BannerPosition: string implements HasLabel
{
    case HERO = 'hero';
    case SIDEBAR = 'sidebar';
    case FOOTER = 'footer';
    
    // Page Header Backgrounds
    case HEADER_PINJAMAN = 'header_pinjaman';
    case HEADER_SIMPANAN = 'header_simpanan';
    case HEADER_LAYANAN_CS = 'header_layanan_cs';
    case HEADER_LAYANAN_CABANG = 'header_layanan_cabang';
    case HEADER_LAYANAN_JEMPUT = 'header_layanan_jemput';
    case HEADER_INFORMASI = 'header_informasi';
    case HEADER_LAPORAN = 'header_laporan';
    case HEADER_PENGURUS = 'header_pengurus';
    case HEADER_PROMO = 'header_promo';
    case HEADER_BERITA = 'header_berita';

    public function getLabel(): ?string
    {
        return match($this) {
            self::HERO => 'Hero Banner (Utama)',
            self::SIDEBAR => 'Sidebar Banner',
            self::FOOTER => 'Footer Banner',
            self::HEADER_PINJAMAN => 'Header - Produk Pinjaman',
            self::HEADER_SIMPANAN => 'Header - Produk Simpanan',
            self::HEADER_LAYANAN_CS => 'Header - Layanan Customer Service',
            self::HEADER_LAYANAN_CABANG => 'Header - Layanan Kantor Cabang',
            self::HEADER_LAYANAN_JEMPUT => 'Header - Layanan Jemput Dana',
            self::HEADER_INFORMASI => 'Header - Pusat Informasi',
            self::HEADER_LAPORAN => 'Header - Laporan Publikasi',
            self::HEADER_PENGURUS => 'Header - Komisaris & Direksi',
            self::HEADER_PROMO => 'Header - Promo',
            self::HEADER_BERITA => 'Header - Berita & Informasi',
        };
    }
}
