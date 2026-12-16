<?php

declare(strict_types=1);

namespace App\Enums;

enum PekerjaanSekarang: string
{
    case WIRASWASTA = 'wiraswasta';
    case PENSIUNAN = 'pensiunan';
    case PETANI_NELAYAN = 'petani_nelayan';
    case POLISI = 'polisi';
    case TNI = 'tni';
    case GURU_DOSEN = 'guru_dosen';
    case MAHASISWA_PELAJAR = 'mahasiswa_pelajar';
    case PEGAWAI_BUMD_BUMN = 'pegawai_bumd_bumn';
    case KARYAWAN_SWASTA = 'karyawan_swasta';

    public function label(): string
    {
        return match ($this) {
            self::WIRASWASTA => 'Wiraswasta',
            self::PENSIUNAN => 'Pensiunan',
            self::PETANI_NELAYAN => 'Petani/Nelayan',
            self::POLISI => 'Polisi',
            self::TNI => 'TNI',
            self::GURU_DOSEN => 'Guru/Dosen',
            self::MAHASISWA_PELAJAR => 'Mahasiswa/Pelajar',
            self::PEGAWAI_BUMD_BUMN => 'Pegawai BUMD/BUMN',
            self::KARYAWAN_SWASTA => 'Karyawan Swasta',
        };
    }
}
