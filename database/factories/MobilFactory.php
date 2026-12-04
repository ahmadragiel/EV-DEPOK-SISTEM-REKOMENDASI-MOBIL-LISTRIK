<?php

namespace Database\Factories;

use App\Models\Mobil;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class MobilFactory extends Factory
{
    protected $model = Mobil::class;

    public function definition(): array
    {
        $model = 'Model '.fake()->unique()->numerify('###');

        return [
            'kode_alternatif' => 'UJI-'.Str::upper(Str::random(4)),
            'merek' => 'Merek Uji',
            'model' => $model,
            'varian' => 'Standar',
            'slug' => Str::slug($model.' '.Str::random(6)),
            'harga' => 400_000_000,
            'status_harga' => 'terverifikasi',
            'tanggal_harga' => now()->toDateString(),
            'kota_harga' => 'Jakarta',
            'jarak_tempuh' => 400,
            'standar_jarak' => 'WLTP',
            'kapasitas_baterai' => 50,
            'tipe_baterai' => 'Lithium-ion',
            'daya_motor_kw' => 100,
            'tenaga_hp' => 136,
            'torsi_nm' => 200,
            'penggerak' => 'FWD',
            'garansi_baterai' => 8,
            'garansi_baterai_km' => 160_000,
            'garansi_kendaraan_tahun' => 3,
            'garansi_kendaraan_km' => 100_000,
            'waktu_pengisian' => 35,
            'dc_soc_mulai' => 30,
            'dc_soc_akhir' => 80,
            'dc_daya_kw' => 50,
            'waktu_pengisian_ac_jam' => 7,
            'konektor' => 'CCS2',
            'standar_pengisian' => 'CCS2',
            'skor_layanan' => 4,
            'jumlah_dealer_depok' => 1,
            'deskripsi' => 'Data uji otomatis.',
            'sumber_data' => 'Fixture pengujian, bukan data katalog',
            'url_sumber' => 'https://example.test/vehicle',
            'sumber_utama' => 'Fixture pengujian',
            'url_sumber_utama' => 'https://example.test/vehicle',
            'tanggal_akses' => now()->toDateString(),
            'tanggal_verifikasi' => now()->toDateString(),
            'terakhir_diperiksa' => now()->toDateString(),
            'kedaluwarsa_data' => now()->addMonths(3)->toDateString(),
            'status_verifikasi' => 'terverifikasi',
            'is_aktif' => true,
        ];
    }

    public function draft(): static
    {
        return $this->state(fn () => [
            'status_verifikasi' => 'draft',
            'sumber_data' => null,
            'url_sumber' => null,
            'sumber_utama' => null,
            'url_sumber_utama' => null,
            'tanggal_akses' => null,
            'tanggal_verifikasi' => null,
        ]);
    }

    public function hargaPerluVerifikasi(): static
    {
        return $this->state(fn () => [
            'status_harga' => 'perlu_verifikasi',
        ]);
    }
}
