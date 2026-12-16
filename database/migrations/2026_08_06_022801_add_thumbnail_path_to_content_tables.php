<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Optional dedicated thumbnail for card/listing views, separate from the
     * main image_path shown on the detail page. Nullable and never
     * backfilled — a record with no thumbnail simply falls back to
     * image_path (see App\Traits\HasImage::getThumbnailUrlAttribute()), so
     * existing content keeps working unchanged.
     */
    public function up(): void
    {
        foreach (['products', 'promotions', 'news'] as $table) {
            Schema::table($table, function (Blueprint $table) {
                $table->string('thumbnail_path')->nullable()->after('image_path');
            });
        }
    }

    public function down(): void
    {
        foreach (['products', 'promotions', 'news'] as $table) {
            Schema::table($table, function (Blueprint $table) {
                $table->dropColumn('thumbnail_path');
            });
        }
    }
};
