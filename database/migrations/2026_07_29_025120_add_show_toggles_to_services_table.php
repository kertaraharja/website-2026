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
        Schema::table('services', function (Blueprint $table) {
            $table->boolean('show_hero_section')->default(true)->after('is_active');
            $table->boolean('show_why_choose')->default(true)->after('show_hero_section');
            $table->boolean('show_how_it_works')->default(true)->after('show_why_choose');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('services', function (Blueprint $table) {
            $table->dropColumn(['show_hero_section', 'show_why_choose', 'show_how_it_works']);
        });
    }
};
