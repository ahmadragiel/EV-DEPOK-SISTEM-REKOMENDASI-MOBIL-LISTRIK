<?php

namespace App\Services;

use App\Exceptions\RecommendationException;
use App\Models\HasilRekomendasi;
use App\Models\Kriteria;
use App\Models\Mobil;
use App\Models\PermintaanRekomendasi;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class RecommendationService
{
    public function __construct(
        private readonly SAWService $saw,
        private readonly KelayakanMobilService $kelayakan,
    ) {
    }

    /**
     * Admin preview. Nothing is persisted.
     *
     * Saat $includeNonPublic true, kendaraan aktif yang masih draft atau belum
     * lengkap tetap ditampilkan sebagai alternatif yang dilewati agar alasan
     * ketidaklayakannya terlihat oleh pengelola.
     *
     * @return array<string, mixed>
     */
    public function preview(bool $includeNonPublic = true): array
    {
        $criteria = $this->activeCriteria();
        $this->saw->validateCriteria($criteria);

        $cars = $includeNonPublic
            ? Mobil::query()
                ->aktif()
                ->with(['penilaians', 'gambars'])
                ->orderByRaw('kode_alternatif IS NULL, kode_alternatif ASC')
                ->orderBy('id')
                ->get()
            : $this->baseQuery()->get();

        [$alternatives, $skipped] = $this->buildAlternatives($cars, $criteria);

        if ($alternatives === []) {
            throw new RecommendationException($this->emptyReason($cars->count(), $skipped));
        }

        $result = $this->saw->calculate($criteria, $alternatives);

        return [
            'criteria' => $criteria,
            'result' => $result,
            'skipped' => $skipped,
            'filtered_count' => $cars->count(),
            'catatan_komparabilitas' => $this->kelayakan->catatanKomparabilitas(
                $cars->filter(fn (Mobil $car) => $this->kelayakan->siap($car, $criteria))
            ),
        ];
    }

    /**
     * @param  array{batas_anggaran:int|float, jarak_minimum:int, preferensi_baterai?:string|null, wilayah:string}  $filters
     *
     * @throws RecommendationException
     */
    public function recommend(array $filters): PermintaanRekomendasi
    {
        $criteria = $this->activeCriteria();
        $this->saw->validateCriteria($criteria);

        $cars = $this->applyConsumerFilters($this->baseQuery(), $filters)->get();
        [$alternatives, $skipped] = $this->buildAlternatives($cars, $criteria);

        $emptyReason = null;
        $result = null;

        if ($alternatives === []) {
            $emptyReason = $this->emptyReason($cars->count(), $skipped);
        } else {
            $result = $this->saw->calculate($criteria, $alternatives);
        }

        $eligibleCars = $cars->filter(fn (Mobil $car) => $this->kelayakan->siap($car, $criteria));

        $criteriaSnapshot = $this->criteriaSnapshot($criteria);
        $meta = [
            'filters' => [
                'batas_anggaran' => (float) $filters['batas_anggaran'],
                'jarak_minimum' => (int) $filters['jarak_minimum'],
                'preferensi_baterai' => $filters['preferensi_baterai'] ?: null,
                'standar_jarak' => $filters['standar_jarak'] ?? null,
                'wilayah' => $filters['wilayah'],
            ],
            'filtered_count' => $cars->count(),
            'eligible_count' => $eligibleCars->count(),
            'skipped' => $skipped,
            'empty_reason' => $emptyReason,
            'catatan_komparabilitas' => $this->kelayakan->catatanKomparabilitas($eligibleCars),
            'calculated_at' => now()->toIso8601String(),
        ];

        return DB::transaction(function () use ($filters, $criteriaSnapshot, $meta, $result) {
            $permintaan = PermintaanRekomendasi::create([
                'kode_permintaan' => $this->generateRequestCode(),
                'tanggal_permintaan' => now(),
                'batas_anggaran' => $filters['batas_anggaran'],
                'jarak_minimum' => $filters['jarak_minimum'],
                'preferensi_baterai' => $filters['preferensi_baterai'] ?: null,
                'wilayah' => $filters['wilayah'],
                'total_alternatif' => $result === null ? 0 : count($result['alternatives']),
                'snapshot_kriteria' => $criteriaSnapshot,
                'meta' => $meta,
            ]);

            if ($result === null) {
                return $permintaan;
            }

            foreach ($result['ranking'] as $row) {
                $detail = $result['alternatives'][(string) $row['id']];

                HasilRekomendasi::create([
                    'permintaan_rekomendasi_id' => $permintaan->id,
                    'mobil_id' => $row['id'],
                    'nilai_preferensi' => $row['nilai_preferensi'],
                    'peringkat' => $row['peringkat'],
                    'snapshot' => [
                        'mobil' => $detail['meta'],
                        'nilai' => $detail['values'],
                        'normalisasi' => $detail['normalized'],
                        'kontribusi' => $detail['weighted'],
                        'nilai_preferensi' => $detail['preference'],
                        'peringkat' => $detail['peringkat'],
                        'criteria' => $criteriaSnapshot,
                        'weights' => $result['weights'],
                    ],
                ]);
            }

            return $permintaan;
        });
    }

    /**
     * @return Collection<int, Kriteria>
     */
    private function activeCriteria(): Collection
    {
        return Kriteria::query()->aktif()->orderBy('kode')->get();
    }

    private function baseQuery(): Builder
    {
        return Mobil::query()
            ->tampilPublik()
            ->with(['penilaians', 'gambars'])
            ->orderByRaw('kode_alternatif IS NULL, kode_alternatif ASC')
            ->orderBy('id');
    }

    /**
     * @param  array{batas_anggaran:int|float, jarak_minimum:int, preferensi_baterai?:string|null, wilayah:string}  $filters
     */
    private function applyConsumerFilters(Builder $query, array $filters): Builder
    {
        $query->where('harga', '<=', $filters['batas_anggaran'])
            ->where('jarak_tempuh', '>=', $filters['jarak_minimum']);

        if (! empty($filters['preferensi_baterai'])) {
            $query->whereNotNull('tipe_baterai')
                ->whereRaw('LOWER(tipe_baterai) = LOWER(?)', [$filters['preferensi_baterai']]);
        }

        if (! empty($filters['standar_jarak'])) {
            $query->where('standar_jarak', $filters['standar_jarak']);
        }

        return $query;
    }

    /**
     * @param  Collection<int, Mobil>  $cars
     * @param  Collection<int, Kriteria>  $criteria
     * @return array{0: array<int, array<string, mixed>>, 1: array<int, array<string, mixed>>}
     */
    private function buildAlternatives(Collection $cars, Collection $criteria): array
    {
        $alternatives = [];
        $skipped = [];

        foreach ($cars as $car) {
            $alasan = $this->kelayakan->alasan($car, $criteria);

            if ($alasan !== []) {
                $skipped[] = [
                    'id' => $car->id,
                    'nama' => $car->nama_lengkap,
                    'kode' => $car->kode_label,
                    'alasan' => implode(' ', $alasan),
                ];
                continue;
            }

            $penilaians = $car->penilaians->keyBy('kriteria_id');
            $values = [];

            foreach ($criteria as $criterion) {
                $values[$criterion->kode] = (float) $penilaians->get($criterion->id)->nilai;
            }

            $alternatives[] = [
                'id' => $car->id,
                'label' => $car->kode_label,
                'values' => $values,
                'meta' => $this->carSnapshot($car),
            ];
        }

        return [$alternatives, $skipped];
    }

    /**
     * @return array<string, mixed>
     */
    private function carSnapshot(Mobil $car): array
    {
        return [
            'id' => $car->id,
            'kode' => $car->kode_label,
            'nama_lengkap' => $car->nama_lengkap,
            'merek' => $car->merek,
            'model' => $car->model,
            'varian' => $car->varian,
            'slug' => $car->slug,
            'harga' => (float) $car->harga,
            'status_harga' => $car->status_harga,
            'jarak_tempuh' => $car->jarak_tempuh,
            'standar_jarak' => $car->standar_jarak,
            'jarak_tempuh_alternatif' => $car->jarak_tempuh_alternatif,
            'standar_jarak_alternatif' => $car->standar_jarak_alternatif,
            'kapasitas_baterai' => $car->kapasitas_baterai !== null ? (float) $car->kapasitas_baterai : null,
            'tipe_baterai' => $car->tipe_baterai,
            'garansi_baterai' => $car->garansi_baterai,
            'garansi_kendaraan_tahun' => $car->garansi_kendaraan_tahun,
            'garansi_kendaraan_km' => $car->garansi_kendaraan_km,
            'waktu_pengisian' => $car->waktu_pengisian !== null ? (float) $car->waktu_pengisian : null,
            'dc_soc_mulai' => $car->dc_soc_mulai,
            'dc_soc_akhir' => $car->dc_soc_akhir,
            'dc_daya_kw' => $car->dc_daya_kw !== null ? (float) $car->dc_daya_kw : null,
            'skor_layanan' => $car->skor_layanan,
            'gambar' => $car->gambar,
            'gambar_url' => $car->gambar_url,
            'status_verifikasi' => $car->status_verifikasi,
        ];
    }

    /**
     * @param  Collection<int, Kriteria>  $criteria
     * @return array<int, array<string, mixed>>
     */
    private function criteriaSnapshot(Collection $criteria): array
    {
        return $criteria->map(fn (Kriteria $criterion) => [
            'id' => $criterion->id,
            'kode' => $criterion->kode,
            'nama' => $criterion->nama_kriteria,
            'jenis' => $criterion->jenis,
            'bobot' => (float) $criterion->bobot,
            'satuan' => $criterion->satuan,
        ])->values()->all();
    }

    /**
     * @param  array<int, array<string, mixed>>  $skipped
     */
    private function emptyReason(int $filteredCount, array $skipped): string
    {
        if ($filteredCount === 0) {
            return 'Tidak ada mobil terverifikasi yang memenuhi filter anggaran, jarak tempuh, dan preferensi baterai.';
        }

        if ($skipped !== []) {
            return 'Mobil yang lolos filter belum memenuhi syarat data lengkap dan terverifikasi, sehingga tidak dihitung. Periksa rincian data yang dilewati.';
        }

        return 'Tidak ada alternatif yang dapat dihitung.';
    }

    private function generateRequestCode(): string
    {
        do {
            $code = 'REQ-'.now()->format('Ymd').'-'.Str::upper(Str::random(4));
        } while (PermintaanRekomendasi::query()->where('kode_permintaan', $code)->exists());

        return $code;
    }
}
