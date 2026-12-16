<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('e_forms', function (Blueprint $table) {
            $table->foreignId('branch_id')->nullable()->after('product_id')->constrained()->nullOnDelete();

            // Data Pribadi
            $table->string('kewarganegaraan')->default('wni')->after('nik');
            $table->string('jenis_identitas')->default('ktp')->after('kewarganegaraan');
            $table->date('tanggal_lahir')->nullable()->after('jenis_identitas');
            $table->string('tempat_lahir')->nullable()->after('tanggal_lahir');
            $table->string('nama_ibu_kandung')->nullable()->after('tempat_lahir');
            $table->string('jenis_kelamin')->nullable()->after('nama_ibu_kandung');
            $table->string('pendidikan_terakhir')->nullable()->after('jenis_kelamin');
            $table->string('agama')->nullable()->after('pendidikan_terakhir');
            $table->string('status_perkawinan')->nullable()->after('agama');

            // Informasi Kontak
            $table->string('provinsi')->nullable()->after('address');
            $table->string('kota')->nullable()->after('provinsi');
            $table->string('kecamatan')->nullable()->after('kota');
            $table->string('kelurahan')->nullable()->after('kecamatan');
            $table->string('kode_pos')->nullable()->after('kelurahan');
            $table->string('status_tempat_tinggal')->nullable()->after('kode_pos');

            // Data Pekerjaan
            $table->string('bidang_pekerjaan')->nullable()->after('occupation');
            $table->string('jabatan')->nullable()->after('bidang_pekerjaan');
            $table->string('penghasilan_per_bulan')->nullable()->after('jabatan');
            $table->string('sumber_penghasilan')->nullable()->after('penghasilan_per_bulan');
            $table->unsignedSmallInteger('tahun_mulai_kerja')->nullable()->after('sumber_penghasilan');
            $table->string('nama_perusahaan')->nullable()->after('tahun_mulai_kerja');
            $table->text('alamat_perusahaan')->nullable()->after('nama_perusahaan');
            $table->string('provinsi_perusahaan')->nullable()->after('alamat_perusahaan');
            $table->string('kota_perusahaan')->nullable()->after('provinsi_perusahaan');
            $table->string('kecamatan_perusahaan')->nullable()->after('kota_perusahaan');
            $table->string('kelurahan_perusahaan')->nullable()->after('kecamatan_perusahaan');
            $table->string('kode_pos_perusahaan')->nullable()->after('kelurahan_perusahaan');
            $table->boolean('terms_accepted')->default(false)->after('status');

            $table->dropColumn('income');
        });
    }

    public function down(): void
    {
        Schema::table('e_forms', function (Blueprint $table) {
            $table->string('income')->nullable();

            $table->dropConstrainedForeignId('branch_id');
            $table->dropColumn([
                'kewarganegaraan',
                'jenis_identitas',
                'tanggal_lahir',
                'tempat_lahir',
                'nama_ibu_kandung',
                'jenis_kelamin',
                'pendidikan_terakhir',
                'agama',
                'status_perkawinan',
                'provinsi',
                'kota',
                'kecamatan',
                'kelurahan',
                'kode_pos',
                'status_tempat_tinggal',
                'bidang_pekerjaan',
                'jabatan',
                'penghasilan_per_bulan',
                'sumber_penghasilan',
                'tahun_mulai_kerja',
                'nama_perusahaan',
                'alamat_perusahaan',
                'provinsi_perusahaan',
                'kota_perusahaan',
                'kecamatan_perusahaan',
                'kelurahan_perusahaan',
                'kode_pos_perusahaan',
                'terms_accepted',
            ]);
        });
    }
};
