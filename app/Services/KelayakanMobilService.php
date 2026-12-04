<?php

namespace App\Services;

use App\Models\Kriteria;
use App\Models\Mobil;
use Illuminate\Support\Collection;

class KelayakanMobilService
{
    /**
     * Atribut minimum agar kendaraan boleh masuk perhitungan SAW.
     *
     * @var array<string, string>
     */
    public const ATRIBUT_WAJIB = [
        'harga' => 'harga',
        'jarak_tempuh' => 'jarak tempuh',
        'standar_jarak' => 'standar jarak tempuh',
        'kapasitas_baterai' => 'kapasitas baterai',
        'tipe_baterai' => 'tipe baterai',
        'garansi_kendaraan_tahun' => 'garansi kendaraan',
        'skor_layanan' => 'skor layanan purna jual',
        'waktu_pengisian' => 'waktu pengisian DC',
        'dc_soc_mulai' => 'SOC awal pengisian DC',
        'dc_soc_akhir' => 'SOC akhir pengisian DC',
        'sumber_utama' => 'sumber utama',
        'url_sumber_utama' => 'tautan sumber utama',
        'tanggal_akses' => 'tanggal akses sumber',
    ];

    /**
     * @param  Collection<int, Kriteria>  $criteria
     * @return array<int, string>
     */
    public function alasan(Mobil $mobil, Collection $criteria): array
    {
        $alasan = [];

        if (! $mobil->is_aktif) {
            $alasan[] = 'Kendaraan sedang nonaktif.';
        }

        if ($mobil->status_verifikasi !== 'terverifikasi') {
            $alasan[] = 'Status kendaraan belum terverifikasi.';
        }

        if ($mobil->status_harga !== 'terverifikasi') {
            $alasan[] = 'Harga masih perlu verifikasi.';
        }

        foreach (self::ATRIBUT_WAJIB as $field => $label) {
            $value = $mobil->{$field};

            if ($value === null || $value === '' || (is_numeric($value) && (float) $value <= 0 && $field !== 'dc_soc_mulai')) {
                $alasan[] = ucfirst($label).' belum tersedia.';
            }
        }

        if ($mobil->dc_soc_mulai !== null && $mobil->dc_soc_akhir !== null && $mobil->dc_soc_mulai >= $mobil->dc_soc_akhir) {
            $alasan[] = 'Rentang SOC pengisian DC tidak valid.';
        }

        if ($mobil->standar_jarak !== null && ! in_array($mobil->standar_jarak, ['WLTP', 'CLTC', 'NEDC'], true)) {
            $alasan[] = 'Standar jarak tempuh tidak dikenali.';
        }

        if ($mobil->status_harga === 'terverifikasi' && $mobil->tanggal_harga === null) {
            $alasan[] = 'Tanggal harga belum tersedia.';
        }

        if ($mobil->skor_layanan !== null && ($mobil->skor_layanan < 1 || $mobil->skor_layanan > 5)) {
            $alasan[] = 'Skor layanan purna jual harus 1 sampai 5.';
        }

        $penilaians = $mobil->relationLoaded('penilaians')
            ? $mobil->penilaians->keyBy('kriteria_id')
            : $mobil->penilaians()->get()->keyBy('kriteria_id');

        foreach ($criteria as $kriteria) {
            $penilaian = $penilaians->get($kriteria->id);

            if (! $penilaian) {
                $alasan[] = "{$kriteria->kode} belum dinilai.";
                continue;
            }

            if (! is_numeric($penilaian->nilai)) {
                $alasan[] = "{$kriteria->kode} bukan angka.";
                continue;
            }

            if ($penilaian->status_verifikasi !== 'terverifikasi') {
                $alasan[] = "{$kriteria->kode} belum terverifikasi.";
            }

            if (trim((string) $penilaian->sumber_data) === '') {
                $alasan[] = "{$kriteria->kode} belum memiliki sumber data.";
            }
        }

        return array_values(array_unique($alasan));
    }

    /**
     * @param  Collection<int, Kriteria>  $criteria
     */
    public function siap(Mobil $mobil, Collection $criteria): bool
    {
        return $this->alasan($mobil, $criteria) === [];
    }

    /**
     * @param  Collection<int, Mobil>  $cars
     * @return array<int, string>
     */
    public function catatanKomparabilitas(Collection $cars): array
    {
        $catatan = [];
        $standar = $cars->pluck('standar_jarak')->filter()->unique();
        $kondisiDc = $cars
            ->filter(fn (Mobil $mobil) => $mobil->waktu_pengisian !== null)
            ->map(fn (Mobil $mobil) => implode('|', [
                $mobil->dc_soc_mulai ?? '-',
                $mobil->dc_soc_akhir ?? '-',
                $mobil->dc_daya_kw !== null ? (float) $mobil->dc_daya_kw : '-',
            ]))
            ->unique();

        if ($standar->count() > 1) {
            $catatan[] = 'Jarak tempuh memakai standar berbeda ('.implode(', ', $standar->all()).'). Angka tidak dikonversi; bandingkan dengan mempertimbangkan standar pengujiannya.';
        }

        if ($kondisiDc->count() > 1) {
            $catatan[] = 'Waktu pengisian DC diukur pada rentang SOC atau daya charger berbeda. Angka tidak disetarakan; periksa label kondisi pada setiap kendaraan.';
        }

        return $catatan;
    }
}
