<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('hasil_rekomendasis', function (Blueprint $table) {
            $table->id();
            $table->foreignId('permintaan_rekomendasi_id')->constrained('permintaan_rekomendasis')->cascadeOnDelete();
            $table->foreignId('mobil_id')->constrained('mobils')->restrictOnDelete();
            $table->decimal('nilai_preferensi', 18, 10)->unsigned();
            $table->unsignedSmallInteger('peringkat');
            $table->json('snapshot');
            $table->timestamps();

            $table->unique(['permintaan_rekomendasi_id', 'mobil_id'], 'hasil_permintaan_mobil_unik');
            $table->index(['permintaan_rekomendasi_id', 'peringkat'], 'hasil_permintaan_peringkat_index');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('hasil_rekomendasis');
    }
};
