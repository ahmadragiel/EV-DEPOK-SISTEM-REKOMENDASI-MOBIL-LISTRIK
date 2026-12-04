<?php

namespace Database\Seeders;

use App\Models\Admin;
use App\Models\Kriteria;
use Illuminate\Database\Seeder;

class KriteriaSeeder extends Seeder
{
    public function run(): void
    {
        $adminId = Admin::query()->value('id');

        $criteria = [
            [
                'kode' => 'C1',
                'nama_kriteria' => 'Harga pembelian',
                'jenis' => 'cost',
                'bobot' => 0.3000,
                'satuan' => 'Rp',
                'deskripsi' => 'Harga pembelian kendaraan. Semakin rendah, semakin baik.',
            ],
            [
                'kode' => 'C2',
                'nama_kriteria' => 'Jarak tempuh',
                'jenis' => 'benefit',
                'bobot' => 0.2500,
                'satuan' => 'km',
                'deskripsi' => 'Jarak tempuh kendaraan sesuai klaim resmi. Standar pengujian (WLTP, CLTC, atau NEDC) wajib ditampilkan dan tidak dikonversi.',
            ],
            [
                'kode' => 'C3',
                'nama_kriteria' => 'Garansi kendaraan',
                'jenis' => 'benefit',
                'bobot' => 0.1500,
                'satuan' => 'tahun',
                'deskripsi' => 'Masa garansi kendaraan dalam tahun. Garansi baterai tetap ditampilkan terpisah sebagai informasi, bukan nilai C3.',
            ],
            [
                'kode' => 'C4',
                'nama_kriteria' => 'Dukungan layanan purna jual',
                'jenis' => 'benefit',
                'bobot' => 0.1500,
                'satuan' => 'skor',
                'deskripsi' => 'Skor dukungan layanan purna jual berdasarkan rubrik 1 sampai 5.',
            ],
            [
                'kode' => 'C5',
                'nama_kriteria' => 'Waktu pengisian DC',
                'jenis' => 'cost',
                'bobot' => 0.1500,
                'satuan' => 'menit',
                'deskripsi' => 'Waktu pengisian daya DC dalam menit pada rentang SOC dan daya charger yang dicatat. Kondisi berbeda tidak disetarakan.',
            ],
        ];

        foreach ($criteria as $item) {
            Kriteria::query()->updateOrCreate(
                ['kode' => $item['kode']],
                $item + ['admin_id' => $adminId, 'is_aktif' => true]
            );
        }
    }
}
