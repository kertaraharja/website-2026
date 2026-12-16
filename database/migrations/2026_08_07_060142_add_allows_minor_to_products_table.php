<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('products', function (Blueprint $table) {
            // Simpanan yang boleh dibuka atas nama anak-anak/pelajar (mis.
            // Simpel, Kotak Mas) — eForm memakai ini buat menurunkan syarat
            // umur minimal jadi 6 tahun. Default false: produk lain (kredit,
            // tabungan umum, tabungan haji) tetap wajib usia dewasa.
            $table->boolean('allows_minor')->default(false)->after('type');
        });

        // Set produk yang sudah diketahui memang diperuntukan buat pelajar/
        // anak sekolah berdasarkan deskripsinya di CMS saat ini.
        DB::table('products')
            ->whereIn('slug', ['tabungan-simpel', 'tabungan-kotak-mas'])
            ->update(['allows_minor' => true]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->dropColumn('allows_minor');
        });
    }
};
