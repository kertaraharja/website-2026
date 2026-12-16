<?php

declare(strict_types=1);

namespace App\Models;

use App\Observers\CompanyProfileObserver;
use App\Traits\HasImage;
use App\Traits\HasSeo;
use App\Traits\HasStatus;
use Illuminate\Database\Eloquent\Attributes\ObservedBy;
use Illuminate\Database\Eloquent\Model;

#[ObservedBy(CompanyProfileObserver::class)]
class CompanyProfile extends Model
{
    use HasImage, HasSeo, HasStatus;

    protected $fillable = [
        'title',
        'content',

        'video_url',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
        ];
    }

    public function getEmbedVideoUrlAttribute(): ?string
    {
        if (empty($this->video_url)) {
            return null;
        }

        if (preg_match('/(?:youtube\.com\/(?:[^\/]+\/.+\/|(?:v|e(?:mbed)?)\/|.*[?&]v=)|youtu\.be\/)([^"&?\/\s]{11})/i', $this->video_url, $match)) {
            return "https://www.youtube.com/embed/" . $match[1];
        }

        return $this->video_url;
    }
}
