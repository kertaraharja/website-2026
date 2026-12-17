<?php

declare(strict_types=1);

namespace App\Observers;

use App\Models\BoardMember;
use App\Observers\Concerns\CleansWebsiteImages;
use Illuminate\Support\Facades\Cache;

class BoardMemberObserver
{
    use CleansWebsiteImages;

    public function saved(BoardMember $boardMember): void
    {
        Cache::forget('board-members.all');
    }

    public function deleted(BoardMember $boardMember): void
    {
        $this->removeFiles($this->paths($boardMember->attributesToArray()));
        Cache::forget('board-members.all');
    }
}
