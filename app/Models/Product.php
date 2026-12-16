<?php

declare(strict_types=1);

namespace App\Models;

use App\Enums\ProductType;
use App\Observers\ProductObserver;
use App\Traits\HasImage;
use App\Traits\HasSeo;
use App\Traits\HasStatus;
use Illuminate\Database\Eloquent\Attributes\ObservedBy;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Spatie\Sluggable\HasSlug;
use Spatie\Sluggable\SlugOptions;

#[ObservedBy(ProductObserver::class)]
class Product extends Model
{
    use HasImage, HasSeo, HasSlug, HasStatus;

    protected $fillable = [
        'user_id',
        'type',
        'name',
        'slug',
        'description',
        'features',
        'requirements',
        'terms',
        'image_path',
        'original_image_path',
        'thumbnail_path',
        'is_active',
        'allows_minor',
    ];

    public function author(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    protected function casts(): array
    {
        return [
            'type' => ProductType::class,
            'is_active' => 'boolean',
            'allows_minor' => 'boolean',
        ];
    }

    public function getSlugOptions(): SlugOptions
    {
        return SlugOptions::create()
            ->generateSlugsFrom('name')
            ->saveSlugsTo('slug');
    }
}
