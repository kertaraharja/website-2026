<?php

declare(strict_types=1);

namespace App\Mail;

use App\Models\EForm;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Attachment;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

/**
 * Notifies staff/admin of a new "buka rekening" (e-form) submission, with a
 * PDF summary of the applicant's data (including their KTP/selfie photos,
 * base64-embedded so the PDF is self-contained) attached.
 *
 * NOT queued on purpose: it is dispatched synchronously from EFormService so
 * it always goes out without a queue worker and is never re-delivered by a
 * retrying worker. Keep it that way.
 */
class EFormSubmitted extends Mailable
{
    public function __construct(public readonly EForm $eForm)
    {
        $this->eForm->loadMissing(['product', 'branch', 'media']);
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Pengajuan Baru: '.$this->eForm->full_name.' — '.($this->eForm->product?->name ?? $this->eForm->type?->label()),
        );
    }

    public function content(): Content
    {
        return new Content(
            markdown: 'emails.eform-notification',
            with: ['eForm' => $this->eForm],
        );
    }

    /**
     * @return array<int, Attachment>
     */
    public function attachments(): array
    {
        $attachments = [
            Attachment::fromData(
                fn () => Pdf::loadView('pdf.eform', ['eForm' => $this->eForm, 'images' => $this->embeddableImages()])->output(),
                'pengajuan-'.Str::slug($this->eForm->full_name).'-'.$this->eForm->id.'.pdf'
            )->withMime('application/pdf'),
        ];

        // A supporting document that turned out to be a PDF (not an image)
        // can't be embedded inside the summary PDF — attach it separately
        // instead of silently dropping it.
        $supportingDoc = $this->eForm->media->first(fn ($m) => $m->type === \App\Enums\MediaType::SUPPORTING_DOCUMENT);
        if ($supportingDoc && ! str_starts_with((string) $supportingDoc->mime_type, 'image/')) {
            $attachments[] = Attachment::fromStorageDisk('local', $supportingDoc->file_path)
                ->as($supportingDoc->original_name ?: 'dokumen-pendukung.pdf');
        }

        return $attachments;
    }

    /**
     * Fetches each image-type Media file and base64-encodes it into a data
     * URI, keyed by MediaType value — dompdf can't reliably fetch remote
     * (S3/Supabase) URLs, so the bytes need to be embedded directly.
     *
     * @return array<string, string|null>
     */
    private function embeddableImages(): array
    {
        $images = [];

        foreach ($this->eForm->media as $media) {
            if (! str_starts_with((string) $media->mime_type, 'image/')) {
                continue;
            }

            // Lampiran e-form disimpan di disk 'local' (privat), bukan
            // 'public' — lihat FileUploadService/EFormService.
            $bytes = Storage::disk('local')->exists($media->file_path)
                ? Storage::disk('local')->get($media->file_path)
                : null;

            $images[$media->type->value] = $bytes
                ? 'data:'.$media->mime_type.';base64,'.base64_encode($bytes)
                : null;
        }

        return $images;
    }
}
