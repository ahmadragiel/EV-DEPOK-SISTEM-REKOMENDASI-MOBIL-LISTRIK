<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('mobil_gambars', function (Blueprint $table) {
            $table->id();
            $table->foreignId('mobil_id')->constrained('mobils')->cascadeOnDelete();
            $table->string('path');
            $table->string('alt_text', 255);
            $table->unsignedTinyInteger('urutan')->default(1);
            $table->string('sumber', 255)->nullable();
            $table->text('url_sumber')->nullable();
            $table->string('lisensi', 255)->nullable();
            $table->boolean('is_utama')->default(false);
            $table->timestamps();

            $table->index(['mobil_id', 'urutan']);
            $table->index(['mobil_id', 'is_utama']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('mobil_gambars');
    }
};
