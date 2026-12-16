<?php

declare(strict_types=1);

namespace App\Support;

/**
 * Curated heroicon-outline slugs offered as an icon picker in the CMS
 * (ServiceResource, TrustBadgeResource, ...). Slugs are stored without the
 * "heroicon-o-" prefix; views prepend it themselves.
 */
class IconLibrary
{
    public static function options(): array
    {
        return [
            'credit-card' => 'Kartu / ATM',
            'banknotes' => 'Uang / Tabungan',
            'wallet' => 'Dompet',
            'currency-dollar' => 'Mata Uang',
            'calculator' => 'Kalkulator Simulasi',
            'receipt-percent' => 'Bunga / Promo',
            'truck' => 'Jemput Dana / Antar-Jemput',
            'chat-bubble-left-right' => 'Customer Service / Chat',
            'phone' => 'Telepon',
            'envelope' => 'Email',
            'life-buoy' => 'Bantuan / Support',
            'building-office-2' => 'Kantor Cabang',
            'building-library' => 'Bank / Institusi',
            'map-pin' => 'Lokasi',
            'globe-alt' => 'Jaringan / Online',
            'device-phone-mobile' => 'Mobile Banking',
            'computer-desktop' => 'Internet Banking',
            'clock' => 'Jam Operasional / Cepat',
            'shield-check' => 'Keamanan / Terjamin',
            'lock-closed' => 'Privasi / Terkunci',
            'check-badge' => 'Terverifikasi',
            'identification' => 'Identitas / KTP',
            'document-text' => 'Dokumen / Formulir',
            'briefcase' => 'Bisnis / UMKM',
            'home' => 'Rumah / KPR',
            'academic-cap' => 'Pelajar / Pendidikan',
            'user-group' => 'Nasabah / Komunitas',
            'gift' => 'Hadiah / Promo',
            'star' => 'Unggulan',
            'arrow-trending-up' => 'Investasi / Pertumbuhan',
        ];
    }
}
