<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // News table - add indexes for frequently queried columns
        Schema::table('news', function (Blueprint $table) {
            $table->index('is_active', 'news_is_active_index');
            $table->index('published_at', 'news_published_at_index');
        });

        // Products table - add composite index for type + is_active
        Schema::table('products', function (Blueprint $table) {
            $table->index('is_active', 'products_is_active_index');
            $table->index(['type', 'is_active'], 'products_type_active_index');
        });

        // Promotions table
        Schema::table('promotions', function (Blueprint $table) {
            $table->index('is_active', 'promotions_is_active_index');
            $table->index('start_date', 'promotions_start_date_index');
            $table->index('end_date', 'promotions_end_date_index');
        });

        // Banners table
        Schema::table('banners', function (Blueprint $table) {
            $table->index('position', 'banners_position_index');
            $table->index('is_active', 'banners_is_active_index');
            $table->index('sort_order', 'banners_sort_order_index');
            $table->index(['position', 'is_active', 'sort_order'], 'banners_position_active_sort_index');
        });

        // Board members table
        Schema::table('board_members', function (Blueprint $table) {
            $table->index('is_active', 'board_members_is_active_index');
            $table->index('sort_order', 'board_members_sort_order_index');
            $table->index(['type', 'is_active', 'sort_order'], 'board_members_type_active_sort_index');
        });

        // Services table
        Schema::table('services', function (Blueprint $table) {
            $table->index('is_active', 'services_is_active_index');
            $table->index('sort_order', 'services_sort_order_index');
        });

        // Company profiles table
        Schema::table('company_profiles', function (Blueprint $table) {
            $table->index('is_active', 'company_profiles_is_active_index');
        });

        // Publication reports table
        Schema::table('publication_reports', function (Blueprint $table) {
            $table->index('published_at', 'reports_published_at_index');
            $table->index('year', 'reports_year_index');
        });

        // E-Forms table
        Schema::table('e_forms', function (Blueprint $table) {
            $table->index('status', 'eforms_status_index');
        });
    }

    public function down(): void
    {
        Schema::table('news', function (Blueprint $table) {
            $table->dropIndex('news_is_active_index');
            $table->dropIndex('news_published_at_index');
        });

        Schema::table('products', function (Blueprint $table) {
            $table->dropIndex('products_is_active_index');
            $table->dropIndex('products_type_active_index');
        });

        Schema::table('promotions', function (Blueprint $table) {
            $table->dropIndex('promotions_is_active_index');
            $table->dropIndex('promotions_start_date_index');
            $table->dropIndex('promotions_end_date_index');
        });

        Schema::table('banners', function (Blueprint $table) {
            $table->dropIndex('banners_position_index');
            $table->dropIndex('banners_is_active_index');
            $table->dropIndex('banners_sort_order_index');
            $table->dropIndex('banners_position_active_sort_index');
        });

        Schema::table('board_members', function (Blueprint $table) {
            $table->dropIndex('board_members_is_active_index');
            $table->dropIndex('board_members_sort_order_index');
            $table->dropIndex('board_members_type_active_sort_index');
        });

        Schema::table('services', function (Blueprint $table) {
            $table->dropIndex('services_is_active_index');
            $table->dropIndex('services_sort_order_index');
        });

        Schema::table('company_profiles', function (Blueprint $table) {
            $table->dropIndex('company_profiles_is_active_index');
        });

        Schema::table('publication_reports', function (Blueprint $table) {
            $table->dropIndex('reports_published_at_index');
            $table->dropIndex('reports_year_index');
        });

        Schema::table('e_forms', function (Blueprint $table) {
            $table->dropIndex('eforms_status_index');
        });
    }
};
