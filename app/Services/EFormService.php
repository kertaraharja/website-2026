<?php

declare(strict_types=1);

namespace App\Services;

use App\Enums\MediaType;
use App\Mail\EFormResultNotification;
use App\Mail\EFormSubmitted;
use App\Models\EForm;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;

class EFormService
{
    public function __construct(private readonly FileUploadService $files) {}

    /**
     * @param  array<string, UploadedFile|null>  $attachments  keyed by MediaType value (ktp, selfie, supporting_document)
     */
    public function submitForm(array $data, array $attachments = []): EForm
    {
        $eForm = EForm::create($data);

        foreach ($attachments as $type => $file) {
            if (! $file instanceof UploadedFile) {
                continue;
            }

            // Disk 'local' (storage/app/private) — BUKAN 'public'. Foto
            // KTP/selfie nasabah adalah data pribadi, nggak boleh bisa
            // diakses siapa pun lewat URL /storage/... tanpa login. Lihat
            // EFormMediaController buat cara aksesnya (admin-only).
            $path = $this->files->upload($file, 'eform-attachments', 'local');

            $eForm->media()->create([
                'type' => MediaType::from($type),
                'file_path' => $path,
                'original_name' => $file->getClientOriginalName(),
                'mime_type' => $file->getClientMimeType(),
                'size' => $file->getSize(),
            ]);
        }

        // Deferred with ->afterResponse(): the applicant's redirect + success
        // popup is sent to the browser first, and PDF generation + the SMTP
        // send only run afterwards, in the same PHP process — no queue
        // worker involved at all. This isn't optional polish: sending it
        // synchronously here previously blocked the whole request behind PDF
        // generation + SMTP, and a slow send would blow through the server's
        // max_execution_time as an uncatchable fatal error — killing the
        // request before the redirect ever happened, so the applicant saw no
        // popup at all even though their submission was already saved.
        dispatch(function () use ($eForm) {
            $this->notifyStaff($eForm);
        })->afterResponse();

        return $eForm;
    }

    /**
     * Emails a PDF summary of the submission to staff/admin. Failure to send
     * (e.g. mail not configured yet) must never break the applicant's
     * submission — it's already saved in the database and visible in the
     * admin panel regardless.
     *
     * Called via dispatch(...)->afterResponse() from submitForm() — see the
     * comment there for why. set_time_limit() is bumped here too since this
     * still runs within the same request's PHP process (just after the
     * response was sent), so the server's own max_execution_time still
     * applies unless raised.
     *
     * The outcome is persisted on the record (staff_notified_at on success,
     * staff_notification_error on failure) so admins can spot a silently
     * failed notification in the Filament panel.
     */
    private function notifyStaff(EForm $eForm): void
    {
        $recipients = array_filter(array_map('trim', explode(',', (string) config('bank.notifications.eform_email'))));

        if (empty($recipients)) {
            return;
        }

        set_time_limit(60);

        try {
            Mail::to($recipients)->send(new EFormSubmitted($eForm));
            $eForm->updateQuietly(['staff_notified_at' => now(), 'staff_notification_error' => null]);
        } catch (\Throwable $e) {
            report($e);
            $eForm->updateQuietly(['staff_notification_error' => Str::limit($e->getMessage(), 500)]);
        }
    }

    /**
     * Emails the customer the decision (approved / rejected with reason) on
     * their application. Synchronous by design — see notifyStaff() for why
     * nothing here is queued.
     *
     * Called from EFormObserver whenever an admin changes the status to
     * approved/rejected. The outcome is persisted on the record so the panel
     * can surface a failed send.
     */
    public function notifyCustomerResult(EForm $eForm): void
    {
        if (! $eForm->email) {
            return;
        }

        // Stays synchronous (unlike notifyStaff): EFormResource shows the
        // admin an accurate "sent" / "failed" notification right after this
        // returns, which needs the real outcome, not a deferred one. Bumped
        // for the same max_execution_time reason as notifyStaff — a slow
        // Gmail SMTP handshake should not be able to fatally kill the
        // Filament action mid-request.
        set_time_limit(60);

        try {
            Mail::to($eForm->email)->send(new EFormResultNotification($eForm));
            $eForm->updateQuietly(['customer_notified_at' => now(), 'customer_notification_error' => null]);
        } catch (\Throwable $e) {
            report($e);
            $eForm->updateQuietly(['customer_notification_error' => Str::limit($e->getMessage(), 500)]);
        }
    }
}
