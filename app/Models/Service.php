<?php

declare(strict_types=1);

namespace App\Models;

use App\Observers\ServiceObserver;
use App\Traits\HasStatus;
use Illuminate\Database\Eloquent\Attributes\ObservedBy;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

#[ObservedBy(ServiceObserver::class)]
class Service extends Model
{
    use HasStatus;

    protected $fillable = [
        'title',
        'slug',
        'description',
        'icon',
        'icon_type',
        'svg_icon',
        'sort_order',
        'is_active',
        'show_hero_section',
        'show_why_choose',
        'show_how_it_works',
        'hero_subtitle',
        'hero_features',
        'why_choose_title',
        'why_choose_features',
        'how_it_works_title',
        'how_it_works_steps',
    ];

    protected function casts(): array
    {
        return [
            'sort_order' => 'integer',
            'is_active' => 'boolean',
            'show_hero_section' => 'boolean',
            'show_why_choose' => 'boolean',
            'show_how_it_works' => 'boolean',
            'hero_features' => 'array',
            'why_choose_features' => 'array',
            'how_it_works_steps' => 'array',
        ];
    }

    protected static function boot()
    {
        parent::boot();

        static::saving(function ($model) {
            if (empty($model->slug)) {
                $model->slug = Str::slug($model->title);
            }
        });

        // Note: a Service used to auto-create a Banner here on creation, with
        // a dynamically-templated position ('header_layanan_'.$slug) that
        // never matched any BannerPosition enum case and was never queried
        // by anything — it only produced orphaned rows. Removed. Attach a
        // real header banner manually via the Banner resource if needed.
    }

    public function banner()
    {
        return $this->hasOne(Banner::class);
    }
}
