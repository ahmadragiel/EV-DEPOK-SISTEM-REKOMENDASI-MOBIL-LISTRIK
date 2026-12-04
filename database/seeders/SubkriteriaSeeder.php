<?php

namespace Database\Seeders;

use App\Models\Kriteria;
use App\Models\Subkriteria;
use Illuminate\Database\Seeder;

class SubkriteriaSeeder extends Seeder
{
    public function run(): void
    {
        $kriteria = Kriteria::query()->where('kode', 'C4')->first();

        if (! $kriteria) {
            return;
        }

        $rubrik = [
            1 => 'Informasi layanan resmi dan ketersediaan suku cadang tidak dapat diverifikasi.',
            2 => 'Informasi layanan terbatas dan belum menunjukkan dukungan yang memadai untuk wilayah pengguna.',
            3 => 'Terdapat informasi layanan resmi di wilayah Jabodetabek, tetapi cakupan layanan atau suku cadang masih terbatas.',
            4 => 'Layanan dan informasi suku cadang resmi dapat diakses di wilayah Depok atau sekitarnya.',
            5 => 'Dukungan layanan, garansi, serta informasi suku cadang resmi tersedia dengan jelas dan mudah diverifikasi untuk pengguna Depok.',
        ];

        foreach ($rubrik as $skor => $deskripsi) {
            Subkriteria::query()->updateOrCreate(
                ['kriteria_id' => $kriteria->id, 'skor' => $skor],
                ['deskripsi' => $deskripsi]
            );
        }
    }
}
