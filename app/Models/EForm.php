<?php

declare(strict_types=1);

namespace App\Models;

use App\Enums\Agama;
use App\Enums\EFormStatus;
use App\Enums\JenisIdentitas;
use App\Enums\JenisKelamin;
use App\Enums\Kewarganegaraan;
use App\Enums\PekerjaanSekarang;
use App\Enums\PendidikanTerakhir;
use App\Enums\PenghasilanRange;
use App\Enums\ProductType;
use App\Enums\StatusPerkawinan;
use App\Enums\StatusTempatTinggal;
use App\Observers\EFormObserver;
use Illuminate\Database\Eloquent\Attributes\ObservedBy;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphMany;

#[ObservedBy(EFormObserver::class)]
class EForm extends Model
{
    protected $table = 'e_forms';

    protected $fillable = [
        'type',
        'product_id',
        'branch_id',
        'full_name',
        'nik',
        'kewarganegaraan',
        'jenis_identitas',
        'tanggal_lahir',
        'tempat_lahir',
        'nama_ibu_kandung',
        'jenis_kelamin',
        'pendidikan_terakhir',
        'agama',
        'status_perkawinan',
        'phone',
        'email',
        'address',
        'provinsi',
        'kota',
        'kecamatan',
        'kelurahan',
        'kode_pos',
        'status_tempat_tinggal',
        'occupation',
        'bidang_pekerjaan',
        'jabatan',
        'penghasilan_per_bulan',
        'sumber_penghasilan',
        'tahun_mulai_kerja',
        'nama_perusahaan',
        'alamat_perusahaan',
        'provinsi_perusahaan',
        'kota_perusahaan',
        'kecamatan_perusahaan',
        'kelurahan_perusahaan',
        'kode_pos_perusahaan',
        'terms_accepted',
        'status',
        'rejection_reason',
        'staff_notified_at',
        'staff_notification_error',
        'customer_notified_at',
        'customer_notification_error',
    ];

    protected function casts(): array
    {
        return [
            'type' => ProductType::class,
            'status' => EFormStatus::class,
            'kewarganegaraan' => Kewarganegaraan::class,
            'jenis_identitas' => JenisIdentitas::class,
            'jenis_kelamin' => JenisKelamin::class,
            'pendidikan_terakhir' => PendidikanTerakhir::class,
            'agama' => Agama::class,
            'status_perkawinan' => StatusPerkawinan::class,
            'status_tempat_tinggal' => StatusTempatTinggal::class,
            'occupation' => PekerjaanSekarang::class,
            'penghasilan_per_bulan' => PenghasilanRange::class,
            'tanggal_lahir' => 'date',
            'tahun_mulai_kerja' => 'integer',
            'terms_accepted' => 'boolean',
            'staff_notified_at' => 'datetime',
            'customer_notified_at' => 'datetime',
        ];
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function branch(): BelongsTo
    {
        return $this->belongsTo(Branch::class);
    }

    public function media(): MorphMany
    {
        return $this->morphMany(Media::class, 'mediable');
    }
}
