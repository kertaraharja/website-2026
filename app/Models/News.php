<?php

declare(strict_types=1);

namespace App\Models;

use App\Observers\NewsObserver;
use App\Traits\HasImage;
use App\Traits\HasSeo;
use App\Traits\HasStatus;
use Illuminate\Database\Eloquent\Attributes\ObservedBy;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Spatie\Sluggable\HasSlug;
use Spatie\Sluggable\SlugOptions;

#[ObservedBy(NewsObserver::class)]
class News extends Model
{
    use HasImage, HasSeo, HasSlug, HasStatus;

    protected $fillable = [
        'category_id',
        'title',
        'slug',
        'excerpt',
        'content',
        'image_path',
        'original_image_path',
        'thumbnail_path',
        'additional_images',
        'published_at',
        'is_active',
        'show_on_home',
        'user_id',
    ];

    protected function casts(): array
    {
        return [
            'published_at' => 'datetime',
            'is_active' => 'boolean',
            'show_on_home' => 'boolean',
            'additional_images' => 'array',
        ];
    }

    public function author(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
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
            // Galeri (additional_images) menang kalau diisi, tapi kolom
            // kosong TIDAK boleh nge-null-in image_path yang sudah ada
            // (mis. diisi manual/lewat import) — cuma sinkronkan waktu
            // galerinya beneran punya isi.
            if (is_array($model->additional_images) && count($model->additional_images) > 0) {
                $images = array_values($model->additional_images);
                $model->image_path = $images[0];
            }
        });
    }
}
