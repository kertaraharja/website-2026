<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('services', function (Blueprint $table) {
            $table->string('slug')->nullable()->after('title');
            $table->string('hero_subtitle')->nullable();
            $table->json('hero_features')->nullable();
            $table->string('why_choose_title')->nullable();
            $table->json('why_choose_features')->nullable();
            $table->string('how_it_works_title')->nullable();
            $table->json('how_it_works_steps')->nullable();
        });

        // Update existing records
        $services = DB::table('services')->get();
        foreach ($services as $service) {
            DB::table('services')->where('id', $service->id)->update([
                'slug' => Str::slug($service->title) . '-' . $service->id
            ]);
        }

        Schema::table('services', function (Blueprint $table) {
            $table->unique('slug');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('services', function (Blueprint $table) {
            $table->dropUnique(['slug']);
            $table->dropColumn([
                'slug',
                'hero_subtitle',
                'hero_features',
                'why_choose_title',
                'why_choose_features',
                'how_it_works_title',
                'how_it_works_steps',
            ]);
        });
    }
};
