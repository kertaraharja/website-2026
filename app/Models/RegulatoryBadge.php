<?php

declare(strict_types=1);

namespace App\Models;

use App\Observers\RegulatoryBadgeObserver;
use App\Traits\HasImage;
use App\Traits\HasStatus;
use Illuminate\Database\Eloquent\Attributes\ObservedBy;
use Illuminate\Database\Eloquent\Model;

#[ObservedBy(RegulatoryBadgeObserver::class)]
class RegulatoryBadge extends Model
{
    use HasImage, HasStatus;

    protected $fillable = [
        'name',
        'image_path',
        'link_url',
        'sort_order',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
        ];
    }
}
