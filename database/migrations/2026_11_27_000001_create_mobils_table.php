<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('mobils', function (Blueprint $table) {
            $table->id();
            $table->foreignId('admin_id')->nullable()->constrained('admins')->restrictOnDelete();
            $table->string('kode_alternatif', 20)->nullable()->unique();
            $table->string('merek', 80);
            $table->string('model', 80);
            $table->string('varian', 100);
            $table->string('slug')->unique();
            $table->decimal('harga', 15, 2)->unsigned();
            $table->unsignedInteger('jarak_tempuh');
            $table->decimal('kapasitas_baterai', 6, 2)->unsigned()->nullable();
            $table->string('tipe_baterai', 50)->nullable();
            $table->unsignedTinyInteger('garansi_baterai')->nullable();
            $table->unsignedInteger('batas_km_garansi')->nullable();
            $table->decimal('waktu_pengisian', 6, 2)->unsigned()->nullable();
            $table->string('standar_pengisian', 50)->nullable();
            $table->text('deskripsi')->nullable();
            $table->string('gambar')->nullable();
            $table->string('sumber_data')->nullable();
            $table->text('url_sumber')->nullable();
            $table->date('tanggal_verifikasi')->nullable();
            $table->text('catatan_data')->nullable();
            $table->enum('status_verifikasi', ['draft', 'terverifikasi'])->default('draft');
            $table->boolean('is_simulasi')->default(false);
            $table->boolean('is_aktif')->default(true);
            $table->timestamps();

            $table->index(['is_aktif', 'status_verifikasi']);
            $table->index('harga');
            $table->index('jarak_tempuh');
            $table->index('tipe_baterai');
            $table->index('is_simulasi');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('mobils');
    }
};
