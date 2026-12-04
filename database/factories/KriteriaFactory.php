<?php

namespace Database\Factories;

use App\Models\Kriteria;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class KriteriaFactory extends Factory
{
    protected $model = Kriteria::class;

    public function definition(): array
    {
        return [
            'kode' => 'K'.Str::upper(Str::random(3)),
            'nama_kriteria' => fake()->words(3, true),
            'jenis' => 'benefit',
            'bobot' => 0.2,
            'satuan' => 'skor',
            'is_aktif' => true,
        ];
    }
}
