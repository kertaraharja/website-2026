<?php

declare(strict_types=1);

namespace App\Observers;

use App\Models\BoardMember;
use App\Observers\Concerns\ClearsOldImage;
use Illuminate\Support\Facades\Cache;

class BoardMemberObserver
{
    use ClearsOldImage;

    public function updating(BoardMember $boardMember): void
    {
        $this->replaceImage($boardMember);
    }

    public function saved(BoardMember $boardMember): void
    {
        Cache::forget('board-members.all');
    }

    public function deleted(BoardMember $boardMember): void
    {
        $this->removeImage($boardMember);
        Cache::forget('board-members.all');
    }
}
