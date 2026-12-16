<?php

declare(strict_types=1);

namespace App\Models;

use App\Enums\BoardMemberType;
use App\Observers\BoardMemberObserver;
use App\Traits\HasImage;
use App\Traits\HasStatus;
use Illuminate\Database\Eloquent\Attributes\ObservedBy;
use Illuminate\Database\Eloquent\Model;

#[ObservedBy(BoardMemberObserver::class)]
class BoardMember extends Model
{
    use HasImage, HasStatus;

    protected $fillable = [
        'type',
        'name',
        'position',
        'image_path',
        'sort_order',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'sort_order' => 'integer',
            'is_active' => 'boolean',
        ];
    }
}
