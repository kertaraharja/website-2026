<?php

declare(strict_types=1);

namespace App\Observers;

use App\Enums\EFormStatus;
use App\Models\EForm;
use App\Services\EFormService;

/**
 * Sends the result email to the customer whenever an admin decides an
 * e-form (approves or rejects it). The decision itself is made in the
 * Filament panel (table actions / view page), and this observer is the single
 * place that reacts to it — so whichever admin UI path changes the status,
 * the customer always gets notified.
 */
class EFormObserver
{
    public function __construct(private readonly EFormService $eFormService) {}

    public function updated(EForm $eForm): void
    {
        if (! $eForm->wasChanged('status')) {
            return;
        }

        if (! in_array($eForm->status, [EFormStatus::APPROVED, EFormStatus::REJECTED], true)) {
            return;
        }

        $this->eFormService->notifyCustomerResult($eForm);
    }
}
