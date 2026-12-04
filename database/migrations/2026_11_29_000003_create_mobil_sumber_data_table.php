<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('mobil_sumber_data', function (Blueprint $table) {
            $table->id();
            $table->foreignId('mobil_id')->constrained('mobils')->cascadeOnDelete();
            $table->string('atribut', 80);
            $table->text('nilai');
            $table->string('nama_sumber', 255);
            $table->text('url');
            $table->date('tanggal_akses');
            $table->date('tanggal_publikasi')->nullable();
            $table->enum('status', ['terverifikasi', 'perlu_verifikasi'])->default('perlu_verifikasi');
            $table->text('catatan')->nullable();
            $table->timestamps();

            $table->index(['mobil_id', 'atribut']);
            $table->index('status');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('mobil_sumber_data');
    }
};
