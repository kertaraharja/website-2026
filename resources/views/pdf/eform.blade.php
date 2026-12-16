<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <style>
        @page { margin: 28px 32px; }
        body { font-family: 'Helvetica', 'Arial', sans-serif; font-size: 11px; color: #1a1a1a; }
        h1 { font-size: 16px; margin: 0 0 2px; color: #10676b; }
        .subtitle { font-size: 10px; color: #666; margin: 0 0 16px; }
        .section { margin-bottom: 14px; page-break-inside: avoid; }
        .section-title {
            font-size: 11.5px; font-weight: bold; color: #ffffff; background: #10676b;
            padding: 5px 8px; margin: 0 0 6px;
        }
        table.fields { width: 100%; border-collapse: collapse; }
        table.fields td { padding: 3px 6px; vertical-align: top; width: 25%; }
        table.fields td.label { color: #666; font-size: 9.5px; }
        table.fields td.value { font-weight: bold; padding-bottom: 6px; }
        .full-width td.value { width: 75%; }
        .photos { width: 100%; }
        .photos td { text-align: center; padding: 6px; width: 50%; }
        .photos img { max-width: 100%; max-height: 220px; border: 1px solid #ccc; }
        .photos .caption { font-size: 9.5px; color: #666; margin-top: 4px; }
        .no-photo { color: #999; font-style: italic; padding: 20px; border: 1px dashed #ccc; }
        .footer-note { margin-top: 16px; font-size: 9px; color: #999; }
    </style>
</head>
<body>
    <h1>Formulir Pengajuan Buka Rekening</h1>
    <p class="subtitle">
        {{ config('bank.legal_name') }} &middot;
        Diajukan pada {{ $eForm->created_at?->translatedFormat('d F Y, H:i') }} WIB &middot;
        Status: {{ $eForm->status?->label() }}
    </p>

    <div class="section">
        <p class="section-title">Informasi Produk & Status</p>
        <table class="fields">
            <tr>
                <td class="label">Jenis Produk<br><span class="value">{{ $eForm->type?->label() }}</span></td>
                <td class="label">Produk Dipilih<br><span class="value">{{ $eForm->product?->name ?? '-' }}</span></td>
                <td class="label">Kantor Cabang<br><span class="value">{{ $eForm->branch?->name ?? '-' }}</span></td>
                <td class="label">Status<br><span class="value">{{ $eForm->status?->label() }}</span></td>
            </tr>
        </table>
    </div>

    <div class="section">
        <p class="section-title">Identitas Pribadi</p>
        <table class="fields">
            <tr>
                <td class="label">NIK / No Identitas<br><span class="value">{{ $eForm->nik }}</span></td>
                <td class="label">Jenis Identitas<br><span class="value">{{ $eForm->jenis_identitas?->label() }}</span></td>
                <td class="label">Nama Lengkap<br><span class="value">{{ $eForm->full_name }}</span></td>
                <td class="label">Kewarganegaraan<br><span class="value">{{ $eForm->kewarganegaraan?->label() }}</span></td>
            </tr>
            <tr>
                <td class="label">Tempat Lahir<br><span class="value">{{ $eForm->tempat_lahir }}</span></td>
                <td class="label">Tanggal Lahir<br><span class="value">{{ $eForm->tanggal_lahir?->translatedFormat('d F Y') }}</span></td>
                <td class="label">Jenis Kelamin<br><span class="value">{{ $eForm->jenis_kelamin?->label() }}</span></td>
                <td class="label">Agama<br><span class="value">{{ $eForm->agama?->label() }}</span></td>
            </tr>
            <tr>
                <td class="label">Status Perkawinan<br><span class="value">{{ $eForm->status_perkawinan?->label() }}</span></td>
                <td class="label">Pendidikan Terakhir<br><span class="value">{{ $eForm->pendidikan_terakhir?->label() }}</span></td>
                <td class="label" colspan="2">Nama Ibu Kandung<br><span class="value">{{ $eForm->nama_ibu_kandung }}</span></td>
            </tr>
        </table>
    </div>

    <div class="section">
        <p class="section-title">Kontak & Alamat Domisili</p>
        <table class="fields">
            <tr>
                <td class="label">Telepon / HP<br><span class="value">{{ $eForm->phone }}</span></td>
                <td class="label" colspan="3">Email<br><span class="value">{{ $eForm->email }}</span></td>
            </tr>
            <tr class="full-width">
                <td class="label" colspan="4">Alamat Lengkap<br><span class="value">{{ $eForm->address }}</span></td>
            </tr>
            <tr>
                <td class="label">Provinsi<br><span class="value">{{ $eForm->provinsi }}</span></td>
                <td class="label">Kota/Kabupaten<br><span class="value">{{ $eForm->kota }}</span></td>
                <td class="label">Kecamatan<br><span class="value">{{ $eForm->kecamatan }}</span></td>
                <td class="label">Kelurahan/Desa<br><span class="value">{{ $eForm->kelurahan }}</span></td>
            </tr>
            <tr>
                <td class="label">Kode Pos<br><span class="value">{{ $eForm->kode_pos }}</span></td>
                <td class="label" colspan="3">Status Tempat Tinggal<br><span class="value">{{ $eForm->status_tempat_tinggal?->label() }}</span></td>
            </tr>
        </table>
    </div>

    <div class="section">
        <p class="section-title">Data Pekerjaan</p>
        <table class="fields">
            <tr>
                <td class="label">Pekerjaan<br><span class="value">{{ $eForm->occupation?->label() }}</span></td>
                <td class="label">Bidang Pekerjaan<br><span class="value">{{ $eForm->bidang_pekerjaan }}</span></td>
                <td class="label">Jabatan<br><span class="value">{{ $eForm->jabatan }}</span></td>
                <td class="label">Tahun Mulai Kerja<br><span class="value">{{ $eForm->tahun_mulai_kerja }}</span></td>
            </tr>
            <tr>
                <td class="label">Penghasilan / Bulan<br><span class="value">{{ $eForm->penghasilan_per_bulan?->label() }}</span></td>
                <td class="label" colspan="3">Sumber Penghasilan<br><span class="value">{{ $eForm->sumber_penghasilan }}</span></td>
            </tr>
        </table>
    </div>

    <div class="section">
        <p class="section-title">Alamat Perusahaan / Tempat Usaha</p>
        <table class="fields">
            <tr>
                <td class="label" colspan="4">Nama Perusahaan/Usaha<br><span class="value">{{ $eForm->nama_perusahaan }}</span></td>
            </tr>
            <tr class="full-width">
                <td class="label" colspan="4">Alamat<br><span class="value">{{ $eForm->alamat_perusahaan }}</span></td>
            </tr>
            <tr>
                <td class="label">Provinsi<br><span class="value">{{ $eForm->provinsi_perusahaan }}</span></td>
                <td class="label">Kota/Kabupaten<br><span class="value">{{ $eForm->kota_perusahaan }}</span></td>
                <td class="label">Kecamatan<br><span class="value">{{ $eForm->kecamatan_perusahaan }}</span></td>
                <td class="label">Kelurahan/Desa<br><span class="value">{{ $eForm->kelurahan_perusahaan }}</span></td>
            </tr>
            <tr>
                <td class="label">Kode Pos<br><span class="value">{{ $eForm->kode_pos_perusahaan }}</span></td>
            </tr>
        </table>
    </div>

    <div class="section">
        <p class="section-title">Lampiran Foto</p>
        <table class="photos">
            <tr>
                <td>
                    @if ($images['ktp'] ?? null)
                        <img src="{{ $images['ktp'] }}">
                    @else
                        <div class="no-photo">Foto KTP tidak tersedia</div>
                    @endif
                    <p class="caption">Foto KTP</p>
                </td>
                <td>
                    @if ($images['selfie'] ?? null)
                        <img src="{{ $images['selfie'] }}">
                    @else
                        <div class="no-photo">Foto Selfie tidak tersedia</div>
                    @endif
                    <p class="caption">Foto Selfie</p>
                </td>
            </tr>
            @if ($images['supporting_document'] ?? null)
                <tr>
                    <td colspan="2">
                        <img src="{{ $images['supporting_document'] }}">
                        <p class="caption">Dokumen Pendukung</p>
                    </td>
                </tr>
            @endif
        </table>
    </div>

    <p class="footer-note">
        Dokumen ini dibuat otomatis oleh sistem {{ config('bank.short_name') }} dan bersifat rahasia — hanya untuk keperluan internal pemrosesan pengajuan.
    </p>
</body>
</html>
