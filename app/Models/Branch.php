<?php

declare(strict_types=1);

namespace App\Models;

use App\Observers\BranchObserver;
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
    ];
}
