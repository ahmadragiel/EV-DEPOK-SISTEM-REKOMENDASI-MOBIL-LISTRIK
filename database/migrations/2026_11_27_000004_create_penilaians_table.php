<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('penilaians', function (Blueprint $table) {
            $table->id();
            $table->foreignId('mobil_id')->constrained('mobils')->restrictOnDelete();
            $table->foreignId('kriteria_id')->constrained('kriterias')->restrictOnDelete();
            $table->decimal('nilai', 18, 4)->unsigned();
            $table->string('sumber_data');
            $table->text('url_sumber')->nullable();
            $table->date('tanggal_verifikasi')->nullable();
            $table->text('catatan')->nullable();
            $table->enum('status_verifikasi', ['belum_verifikasi', 'terverifikasi'])->default('belum_verifikasi');
            $table->boolean('is_simulasi')->default(false);
            $table->timestamps();

            $table->unique(['mobil_id', 'kriteria_id'], 'penilaian_mobil_kriteria_unik');
            $table->index(['kriteria_id', 'status_verifikasi']);
            $table->index('is_simulasi');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('penilaians');
    }
};
