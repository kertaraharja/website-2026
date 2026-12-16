<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\ContactMessage;

class ContactService
{
    public function submitMessage(array $data): ContactMessage
    {
        return ContactMessage::create($data);
    }
}
