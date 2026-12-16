<?php

declare(strict_types=1);

namespace App\Models;

use App\Observers\TrustBadgeObserver;
use App\Traits\HasStatus;
use Illuminate\Database\Eloquent\Attributes\ObservedBy;
use Illuminate\Database\Eloquent\Model;

#[ObservedBy(TrustBadgeObserver::class)]
class TrustBadge extends Model
{
    use HasStatus;

    protected $fillable = [
        'icon',
        'title',
        'description',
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
