<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        foreach (['products', 'banners', 'promotions', 'news'] as $table) {
            Schema::table($table, function (Blueprint $table) {
                $table->string('original_image_path')->nullable()->after('image_path');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        foreach (['products', 'banners', 'promotions', 'news'] as $table) {
            Schema::table($table, function (Blueprint $table) {
                $table->dropColumn('original_image_path');
            });
        }
    }
};
