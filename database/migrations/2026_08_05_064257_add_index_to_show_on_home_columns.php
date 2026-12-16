<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * Composite indexes matching the actual query shape used by
     * NewsService::getFeaturedForHome()/getHeroInfo() and
     * PromotionService::getHeroInfo() — filter on show_on_home, then sort by
     * the same column each service already orders by ("latest"). These
     * columns were added after the earlier add_performance_indexes migration
     * and were never covered by it.
     */
    public function up(): void
    {
        Schema::table('news', function (Blueprint $table) {
            $table->index(['show_on_home', 'published_at'], 'news_show_on_home_published_at_index');
        });

        Schema::table('promotions', function (Blueprint $table) {
            $table->index(['show_on_home', 'created_at'], 'promotions_show_on_home_created_at_index');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('news', function (Blueprint $table) {
            $table->dropIndex('news_show_on_home_published_at_index');
        });

        Schema::table('promotions', function (Blueprint $table) {
            $table->dropIndex('promotions_show_on_home_created_at_index');
        });
    }
};
