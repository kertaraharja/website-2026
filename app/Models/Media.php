<?php

declare(strict_types=1);

namespace App\Models;

use App\Enums\MediaType;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphTo;
use Illuminate\Support\Facades\Storage;

class Media extends Model
{
    protected $table = 'media';

    protected $fillable = [
        'mediable_id',
        'mediable_type',
        'type',
        'file_path',
        'original_name',
        'mime_type',
        'size',
    ];

    protected function casts(): array
    {
        return [
            'type' => MediaType::class,
            'size' => 'integer',
        ];
    }

    public function mediable(): MorphTo
    {
        return $this->morphTo();
    }

    /**
     * File media (lampiran e-form) disimpan di disk 'local' (privat) sejak
     * ini bukan lagi dianggap aman buat disk publik — lihat
     * EFormMediaController buat cara akses yang benar (admin-only, bukan
     * URL publik langsung).
     */
    public function getFileUrlAttribute(): ?string
    {
        return $this->file_path && Storage::disk('local')->exists($this->file_path)
            ? route('admin.eform-media.show', $this)
            : null;
    }
}
