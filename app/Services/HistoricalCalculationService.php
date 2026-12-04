<?php

namespace App\Services;

use App\Models\PermintaanRekomendasi;

class HistoricalCalculationService
{
    /**
     * Rebuild the display structure from the snapshots saved with a request.
     *
     * @return array<string, mixed>
     */
    public function fromRequest(PermintaanRekomendasi $permintaan): array
    {
        $permintaan->loadMissing('hasilRekomendasis');

        $criteria = $permintaan->snapshot_kriteria ?? [];
        $weights = [];
        foreach ($criteria as $criterion) {
            $weights[$criterion['kode']] = (float) $criterion['bobot'];
        }

        $alternatives = [];
        $max = [];
        $min = [];

        foreach ($criteria as $criterion) {
            $max[$criterion['kode']] = null;
            $min[$criterion['kode']] = null;
        }

        foreach ($permintaan->hasilRekomendasis as $hasil) {
            $snapshot = $hasil->snapshot ?? [];
            $values = $snapshot['nilai'] ?? [];

            $alternatives[(string) $hasil->mobil_id] = [
                'id' => $hasil->mobil_id,
                'label' => $snapshot['mobil']['kode'] ?? $snapshot['mobil']['nama_lengkap'] ?? 'Mobil #'.$hasil->mobil_id,
                'meta' => $snapshot['mobil'] ?? [],
                'values' => $values,
                'normalized' => $snapshot['normalisasi'] ?? [],
                'weighted' => $snapshot['kontribusi'] ?? [],
                'preference' => (float) $hasil->nilai_preferensi,
                'peringkat' => $hasil->peringkat,
            ];

            foreach ($criteria as $criterion) {
                $kode = $criterion['kode'];
                if (! array_key_exists($kode, $values)) {
                    continue;
                }

                $value = (float) $values[$kode];
                $max[$kode] = $max[$kode] === null ? $value : max($max[$kode], $value);
                $min[$kode] = $min[$kode] === null ? $value : min($min[$kode], $value);
            }
        }

        $ranking = collect($alternatives)
            ->sortBy([
                ['peringkat', 'asc'],
                ['preference', 'desc'],
                ['label', 'asc'],
            ])
            ->map(fn (array $alternative) => [
                'id' => $alternative['id'],
                'label' => $alternative['label'],
                'nilai_preferensi' => $alternative['preference'],
                'peringkat' => $alternative['peringkat'],
            ])
            ->values()
            ->all();

        return [
            'criteria' => $criteria,
            'weights' => $weights,
            'alternatives' => $alternatives,
            'max' => $max,
            'min' => $min,
            'ranking' => $ranking,
            'total_bobot' => array_sum($weights),
        ];
    }
}
