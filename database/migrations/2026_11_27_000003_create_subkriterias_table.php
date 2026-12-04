<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('subkriterias', function (Blueprint $table) {
            $table->id();
            $table->foreignId('kriteria_id')->constrained('kriterias')->restrictOnDelete();
            $table->unsignedTinyInteger('skor');
            $table->text('deskripsi');
            $table->timestamps();

            $table->unique(['kriteria_id', 'skor']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('subkriterias');
    }
};
