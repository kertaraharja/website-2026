<?php

declare(strict_types=1);

namespace App\Models;

use App\Enums\PromotionStatus;
use App\Observers\PromotionObserver;
use App\Traits\HasImage;
use App\Traits\HasSeo;
use App\Traits\HasStatus;
use Illuminate\Database\Eloquent\Attributes\ObservedBy;
use Illuminate\Database\Eloquent\Model;
use Spatie\Sluggable\HasSlug;
use Spatie\Sluggable\SlugOptions;

#[ObservedBy(PromotionObserver::class)]
class Promotion extends Model
{
    use HasImage, HasSeo, HasSlug, HasStatus;

    protected $fillable = [
        'title',
        'slug',
        'description',
        'image_path',
        'original_image_path',
        'thumbnail_path',
        'additional_images',
        'start_date',
        'end_date',
        'is_active',
        'show_on_home',
        'features',
        'button_1_label',
        'button_1_url',
        'button_2_label',
        'button_2_url',
    ];

    protected function casts(): array
    {
        return [
            'start_date' => 'date',
            'end_date' => 'date',
            'is_active' => 'boolean',
            'show_on_home' => 'boolean',
            'features' => 'array',
            'additional_images' => 'array',
        ];
    }

    public function getSlugOptions(): SlugOptions
    {
        return SlugOptions::create()
            ->generateSlugsFrom('title')
            ->saveSlugsTo('slug');
    }

    protected static function boot()
    {
        parent::boot();

        static::saving(function ($model) {
            // Sama seperti News — jangan nge-null-in image_path yang sudah
            // ada cuma karena galerinya kosong.
            if (is_array($model->additional_images) && count($model->additional_images) > 0) {
                $images = array_values($model->additional_images);
                $model->image_path = $images[0];
            }
        });
    }
}
