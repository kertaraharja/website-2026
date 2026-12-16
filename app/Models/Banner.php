<?php

declare(strict_types=1);

namespace App\Models;

use App\Enums\BannerPosition;
use App\Observers\BannerObserver;
use App\Traits\HasImage;
use App\Traits\HasStatus;
use Illuminate\Database\Eloquent\Attributes\ObservedBy;
use Illuminate\Database\Eloquent\Model;

#[ObservedBy(BannerObserver::class)]
class Banner extends Model
{
    use HasImage, HasStatus;

    protected $fillable = [
        'title',
        'subtitle',
        'image_path',
        'original_image_path',
        'link_url',
        'position',
        'sort_order',
        'is_active',
        'service_id',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
            'sort_order' => 'integer',
        ];
    }

    public function service()
    {
        return $this->belongsTo(Service::class);
    }
}
