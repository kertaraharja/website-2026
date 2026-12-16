<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('e_forms', function (Blueprint $table) {
            $table->text('rejection_reason')->nullable()->after('status');

            // Tracks whether the notification emails (to staff on submit, and
            // to the customer on approve/reject) actually went out. When a send
            // throws, the error message is persisted so the admin can see the
            // failure in the panel instead of it failing silently.
            $table->timestamp('staff_notified_at')->nullable()->after('rejection_reason');
            $table->text('staff_notification_error')->nullable()->after('staff_notified_at');
            $table->timestamp('customer_notified_at')->nullable()->after('staff_notification_error');
            $table->text('customer_notification_error')->nullable()->after('customer_notified_at');
        });
    }

    public function down(): void
    {
        Schema::table('e_forms', function (Blueprint $table) {
            $table->dropColumn([
                'rejection_reason',
                'staff_notified_at',
                'staff_notification_error',
                'customer_notified_at',
                'customer_notification_error',
            ]);
        });
    }
};
