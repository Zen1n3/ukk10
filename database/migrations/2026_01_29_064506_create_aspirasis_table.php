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
        Schema::create('aspirasi', function (Blueprint $table) {
            $table->id();
            $table->integer('npsn');
            $table->foreignId('input_aspirasi_id')->constrained('input_aspirasis')->onDelete('cascade');
            $table->enum('status',['menunggu','proses','selesai'])->default('menunggu');
            $table->foreignId('kategori_id')->constrained('kategoris')->onDelete('cascade');
            $table->string('feedback')->nullable();
            $table->timestamps();
            $table->foreign('npsn')->references('npsn')->on('admins')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('aspirasi');
    }
};