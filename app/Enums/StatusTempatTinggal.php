<?php

declare(strict_types=1);

namespace App\Enums;

enum StatusTempatTinggal: string
{
    case RUMAH_MILIK_SENDIRI = 'rumah_milik_sendiri';
    case APARTEMEN_MILIK_SENDIRI = 'apartemen_milik_sendiri';
    case APARTEMEN_SEWA = 'apartemen_sewa';
    case ASRAMA = 'asrama';
    case APARTEMEN_MILIK_KELUARGA = 'apartemen_milik_keluarga';
    case HOTEL = 'hotel';
    case KANTOR = 'kantor';
    case RUMAH_DINAS = 'rumah_dinas';
    case RUMAH_KOST = 'rumah_kost';
    case RUMAH_MILIK_KELUARGA = 'rumah_milik_keluarga';
    case RUMAH_SEWA = 'rumah_sewa';
    case LAINNYA = 'lainnya';

    public function label(): string
    {
        return match($this) {
            self::RUMAH_MILIK_SENDIRI => 'Rumah Milik Sendiri',
            self::APARTEMEN_MILIK_SENDIRI => 'Apartemen Milik Sendiri',
            self::APARTEMEN_SEWA => 'Apartemen Sewa',
            self::ASRAMA => 'Asrama',
            self::APARTEMEN_MILIK_KELUARGA => 'Apartemen Milik Keluarga',
            self::HOTEL => 'Hotel',
            self::KANTOR => 'Kantor',
            self::RUMAH_DINAS => 'Rumah Dinas/Instansi',
            self::RUMAH_KOST => 'Rumah Kost',
            self::RUMAH_MILIK_KELUARGA => 'Rumah Milik Keluarga',
            self::RUMAH_SEWA => 'Rumah Sewa/Kontrakan',
            self::LAINNYA => 'Lainnya',
        };
    }
}
