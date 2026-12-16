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
        Schema::table('promotions', function (Blueprint $table) {
            $table->json('features')->nullable();
            $table->string('button_1_label')->nullable();
            $table->string('button_1_url')->nullable();
            $table->string('button_2_label')->nullable();
            $table->string('button_2_url')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('promotions', function (Blueprint $table) {
            $table->dropColumn([
                'features',
                'button_1_label',
                'button_1_url',
                'button_2_label',
                'button_2_url',
            ]);
        });
    }
};
