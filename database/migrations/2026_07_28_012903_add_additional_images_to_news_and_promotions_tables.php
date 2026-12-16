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
        Schema::table('news', function (Blueprint $table) {
            $table->json('additional_images')->nullable()->after('image_path');
        });

        Schema::table('promotions', function (Blueprint $table) {
            $table->json('additional_images')->nullable()->after('image_path');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('news_and_promotions_tables', function (Blueprint $table) {
            //
        });
    }
};
