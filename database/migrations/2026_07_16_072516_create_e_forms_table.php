<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('e_forms', function (Blueprint $table) {
            $table->id();
            $table->string('type'); // loan or saving
            $table->foreignId('product_id')->nullable()->constrained()->nullOnDelete();
            $table->string('full_name');
            $table->string('nik', 16);
            $table->string('phone');
            $table->string('email')->nullable();
            $table->text('address');
            $table->string('occupation')->nullable();
            $table->string('income')->nullable();
            $table->string('status')->default('pending');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('e_forms');
    }
};
