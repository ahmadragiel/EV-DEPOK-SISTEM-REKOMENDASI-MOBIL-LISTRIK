<?php

namespace Database\Factories;

use App\Models\Kriteria;
use App\Models\Mobil;
use App\Models\Penilaian;
use Illuminate\Database\Eloquent\Factories\Factory;

class PenilaianFactory extends Factory
{
    protected $model = Penilaian::class;

    public function definition(): array
    {
        return [
            'mobil_id' => Mobil::factory(),
            'kriteria_id' => Kriteria::factory(),
            'nilai' => fake()->randomFloat(2, 1, 100),
            'sumber_data' => 'Fixture pengujian, bukan data katalog',
            'url_sumber' => 'https://example.test/assessment',
            'tanggal_verifikasi' => now()->toDateString(),
            'status_verifikasi' => 'terverifikasi',
        ];
    }
}
