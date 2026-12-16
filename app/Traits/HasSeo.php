<?php

declare(strict_types=1);

namespace App\Traits;

use Illuminate\Support\Str;

/**
 * Safe to attach to any model today: meta_title/meta_description are read via
 * Eloquent's magic getter, which returns null when the column doesn't exist
 * yet, so the fallback chain always resolves. Once a migration adds nullable
 * meta_title/meta_description columns, this starts using them automatically.
 */
trait HasSeo
{
    public function getSeoTitleAttribute(): string
    {
        $title = $this->meta_title ?? $this->title ?? $this->name ?? null;

        return $title
            ? $title.' - '.config('seo.site_name')
            : config('seo.default_title');
    }

    public function getSeoDescriptionAttribute(): string
    {
        $description = $this->meta_description ?? $this->excerpt ?? $this->description ?? null;

        return $description
            ? Str::limit(strip_tags($description), 160)
            : config('seo.default_description');
    }
}
