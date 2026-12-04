<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('permintaan_rekomendasis', function (Blueprint $table) {
            $table->id();
            $table->string('kode_permintaan', 30)->unique();
            $table->dateTime('tanggal_permintaan');
            $table->decimal('batas_anggaran', 15, 2)->unsigned();
            $table->unsignedInteger('jarak_minimum');
            $table->string('preferensi_baterai', 50)->nullable();
            $table->string('wilayah', 100)->default('Kota Depok');
            $table->enum('mode', ['simulasi', 'produksi'])->default('simulasi');
            $table->unsignedSmallInteger('total_alternatif')->default(0);
            $table->json('snapshot_kriteria')->nullable();
            $table->json('meta')->nullable();
            $table->timestamps();

            $table->index('tanggal_permintaan');
            $table->index('mode');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('permintaan_rekomendasis');
    }
};
