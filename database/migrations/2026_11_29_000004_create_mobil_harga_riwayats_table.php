<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('mobil_harga_riwayats', function (Blueprint $table) {
            $table->id();
            $table->foreignId('mobil_id')->constrained('mobils')->cascadeOnDelete();
            $table->decimal('harga', 15, 2)->unsigned();
            $table->date('tanggal');
            $table->string('sumber', 255);
            $table->text('url_sumber')->nullable();
            $table->enum('status', ['terverifikasi', 'perlu_verifikasi'])->default('perlu_verifikasi');
            $table->text('catatan')->nullable();
            $table->timestamps();

            $table->index(['mobil_id', 'tanggal']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('mobil_harga_riwayats');
    }
};
