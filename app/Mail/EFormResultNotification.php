<?php

declare(strict_types=1);

namespace App\Mail;

use App\Enums\EFormStatus;
use App\Models\EForm;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;

/**
 * Informs the customer of the decision on their \"buka rekening\" (e-form)
 * submission: approved, or rejected (including the admin's reason).
 *
 * NOT queued on purpose — same rationale as EFormSubmitted: it is dispatched
 * synchronously from EFormObserver so it always goes out without a queue
 * worker and is never re-delivered by a retrying worker.
 */
class EFormResultNotification extends Mailable
{
    public function __construct(public readonly EForm $eForm)
    {
        $this->eForm->loadMissing(['product', 'branch']);
    }

    public function envelope(): Envelope
    {
        $approved = $this->eForm->status === EFormStatus::APPROVED;

        return new Envelope(
            subject: $approved
                ? 'Pengajuan Buka Rekening Anda Disetujui'
                : 'Pengajuan Buka Rekening Anda Ditolak',
        );
    }

    public function content(): Content
    {
        return new Content(
            markdown: 'emails.eform-result',
            with: [
                'eForm' => $this->eForm,
                'approved' => $this->eForm->status === EFormStatus::APPROVED,
            ],
        );
    }
}
