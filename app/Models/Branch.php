<?php

declare(strict_types=1);

namespace App\Models;

use App\Observers\BranchObserver;
use App\Support\ImageUrlResolver;
use App\Support\WebsiteImages;
use Illuminate\Database\Eloquent\Attributes\ObservedBy;
use Illuminate\Database\Eloquent\Model;

#[ObservedBy(BranchObserver::class)]
class Branch extends Model
{
    protected $fillable = [
        'name',
        'type',
        'sort_order',
        'address',
        'phone',
        'email',
        'map_url',
        'image_url',
        'original_image_path',
    ];

    public function photoUrl(): ?string
    {
        return ImageUrlResolver::resolve($this->image_url);
    }

    public function cropSource(): ?string
    {
        return $this->original_image_path ?: $this->image_url;
    }

    public function recropPhoto(int $x, int $y, int $width, int $height): void
    {
        $source = $this->cropSource();
        $this->update([
            'original_image_path' => $source,
            'image_url' => WebsiteImages::Branch->crop($source, $x, $y, $width, $height),
        ]);
    }
}
