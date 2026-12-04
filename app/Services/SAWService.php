<?php

namespace App\Services;

use App\Exceptions\SAWException;
use App\Models\Kriteria;
use Illuminate\Support\Collection;

class SAWService
{
    public const TOLERANSI_BOBOT = 0.0001;

    public const TOLERANSI_NILAI_SAMA = 0.000000001;

    /**
     * Validate the active criteria before any matrix is built.
     *
     * @param  Collection<int, Kriteria|array<string, mixed>>  $criteria
     *
     * @throws SAWException
     */
    public function validateCriteria(Collection $criteria): void
    {
        $normalized = $this->normalizeCriteria($criteria);
        $total = array_sum(array_column($normalized, 'bobot'));

        if (abs($total - 1.0) > self::TOLERANSI_BOBOT) {
            throw new SAWException(sprintf(
                'Total bobot kriteria aktif harus 1,0000. Total saat ini %s. Perbaiki bobot sebelum menghitung.',
                number_format($total, 4, ',', '.')
            ));
        }
    }

    /**
     * Calculate SAW values without rounding intermediate results.
     *
     * @param  Collection<int, Kriteria|array<string, mixed>>  $criteria
     * @param  array<int, array{id:int|string, label:string, values:array<string, int|float|string>, meta?:array<string, mixed>}>  $alternatives
     * @return array<string, mixed>
     *
     * @throws SAWException
     */
    public function calculate(Collection $criteria, array $alternatives): array
    {
        $criteriaData = $this->normalizeCriteria($criteria);
        $this->validateCriteria($criteria);

        if ($alternatives === []) {
            throw new SAWException('Tidak ada alternatif yang dapat dihitung.');
        }

        $weights = [];
        foreach ($criteriaData as $criterion) {
            $weights[$criterion['kode']] = $criterion['bobot'];
        }

        $matrix = [];
        $labels = [];

        foreach ($alternatives as $alternative) {
            if (! isset($alternative['id'], $alternative['label'], $alternative['values'])) {
                throw new SAWException('Struktur alternatif tidak lengkap. Setiap alternatif membutuhkan id, label, dan values.');
            }

            $key = (string) $alternative['id'];
            if (isset($matrix[$key])) {
                throw new SAWException("Alternatif dengan id {$key} muncul lebih dari sekali.");
            }

            $values = [];
            foreach ($criteriaData as $criterion) {
                $kode = $criterion['kode'];

                if (! array_key_exists($kode, $alternative['values'])) {
                    throw new SAWException("Nilai kriteria {$kode} untuk alternatif {$alternative['label']} belum tersedia.");
                }

                $raw = $alternative['values'][$kode];
                if (! is_numeric($raw)) {
                    throw new SAWException("Nilai kriteria {$kode} untuk alternatif {$alternative['label']} bukan angka.");
                }

                $value = (float) $raw;
                if (! is_finite($value)) {
                    throw new SAWException("Nilai kriteria {$kode} untuk alternatif {$alternative['label']} tidak valid.");
                }
                if ($value < 0) {
                    throw new SAWException("Nilai kriteria {$kode} untuk alternatif {$alternative['label']} tidak boleh negatif.");
                }
                if ($criterion['jenis'] === 'cost' && $value <= 0) {
                    throw new SAWException("Nilai kriteria cost {$kode} untuk alternatif {$alternative['label']} harus lebih dari 0.");
                }

                $values[$kode] = $value;
            }

            $matrix[$key] = $values;
            $labels[$key] = $alternative['label'];
        }

        $max = [];
        $min = [];
        foreach ($criteriaData as $criterion) {
            $kode = $criterion['kode'];
            $column = array_column(
                array_map(fn (array $values) => ['nilai' => $values[$kode]], $matrix),
                'nilai'
            );

            $max[$kode] = max($column);
            $min[$kode] = min($column);

            if ($criterion['jenis'] === 'benefit' && $max[$kode] <= 0) {
                throw new SAWException("Nilai maksimum kriteria benefit {$kode} harus lebih dari 0.");
            }
            if ($criterion['jenis'] === 'cost' && $min[$kode] <= 0) {
                throw new SAWException("Nilai minimum kriteria cost {$kode} harus lebih dari 0.");
            }
        }

        $normalized = [];
        $weighted = [];
        $preferences = [];

        foreach ($matrix as $key => $values) {
            foreach ($criteriaData as $criterion) {
                $kode = $criterion['kode'];
                $normalized[$key][$kode] = $criterion['jenis'] === 'benefit'
                    ? $values[$kode] / $max[$kode]
                    : $min[$kode] / $values[$kode];

                $weighted[$key][$kode] = $normalized[$key][$kode] * $weights[$kode];
            }

            $preferences[$key] = array_sum($weighted[$key]);
        }

        $orderedKeys = array_keys($matrix);
        usort($orderedKeys, function (string $a, string $b) use ($preferences, $labels) {
            $comparison = $preferences[$b] <=> $preferences[$a];

            return $comparison !== 0 ? $comparison : strnatcasecmp($labels[$a], $labels[$b]);
        });

        $ranking = [];
        $previousPreference = null;
        $previousRank = 0;

        foreach ($orderedKeys as $index => $key) {
            $preference = $preferences[$key];
            if ($previousPreference !== null && abs($preference - $previousPreference) <= self::TOLERANSI_NILAI_SAMA) {
                $rank = $previousRank;
            } else {
                $rank = $index + 1;
            }

            $ranking[] = [
                'id' => $this->originalId($alternatives, $key),
                'label' => $labels[$key],
                'nilai_preferensi' => $preference,
                'peringkat' => $rank,
            ];

            $previousPreference = $preference;
            $previousRank = $rank;
        }

        $alternativeDetails = [];
        foreach ($alternatives as $alternative) {
            $key = (string) $alternative['id'];
            $rank = null;
            foreach ($ranking as $row) {
                if ((string) $row['id'] === $key) {
                    $rank = $row['peringkat'];
                    break;
                }
            }

            $alternativeDetails[$key] = [
                'id' => $alternative['id'],
                'label' => $alternative['label'],
                'meta' => $alternative['meta'] ?? [],
                'values' => $matrix[$key],
                'normalized' => $normalized[$key],
                'weighted' => $weighted[$key],
                'preference' => $preferences[$key],
                'peringkat' => $rank,
            ];
        }

        return [
            'criteria' => $criteriaData,
            'weights' => $weights,
            'alternatives' => $alternativeDetails,
            'max' => $max,
            'min' => $min,
            'ranking' => $ranking,
            'total_bobot' => array_sum($weights),
        ];
    }

    /**
     * @param  Collection<int, Kriteria|array<string, mixed>>  $criteria
     * @return array<int, array{id:int|string|null, kode:string, nama:string, jenis:string, bobot:float, satuan:string}>
     *
     * @throws SAWException
     */
    private function normalizeCriteria(Collection $criteria): array
    {
        if ($criteria->isEmpty()) {
            throw new SAWException('Belum ada kriteria aktif. Aktifkan minimal satu kriteria sebelum menghitung.');
        }

        $result = [];
        $seen = [];

        foreach ($criteria as $criterion) {
            if ($criterion instanceof Kriteria) {
                $id = $criterion->id;
                $kode = trim((string) $criterion->kode);
                $nama = trim((string) $criterion->nama_kriteria);
                $jenis = strtolower(trim((string) $criterion->jenis));
                $bobot = (float) $criterion->bobot;
                $satuan = (string) ($criterion->satuan ?? '');
            } elseif (is_array($criterion)) {
                $id = $criterion['id'] ?? null;
                $kode = trim((string) ($criterion['kode'] ?? ''));
                $nama = trim((string) ($criterion['nama_kriteria'] ?? $criterion['nama'] ?? ''));
                $jenis = strtolower(trim((string) ($criterion['jenis'] ?? '')));
                $bobot = (float) ($criterion['bobot'] ?? 0);
                $satuan = (string) ($criterion['satuan'] ?? '');
            } else {
                throw new SAWException('Format kriteria tidak dikenali.');
            }

            if ($kode === '') {
                throw new SAWException('Kode kriteria tidak boleh kosong.');
            }
            if (isset($seen[$kode])) {
                throw new SAWException("Kode kriteria {$kode} digunakan lebih dari sekali.");
            }
            if (! in_array($jenis, ['cost', 'benefit'], true)) {
                throw new SAWException("Jenis kriteria {$kode} harus cost atau benefit.");
            }
            if (! is_finite($bobot) || $bobot < 0) {
                throw new SAWException("Bobot kriteria {$kode} tidak boleh negatif atau kosong.");
            }
            if ($bobot > 1) {
                throw new SAWException("Bobot kriteria {$kode} tidak boleh lebih dari 1.");
            }

            $seen[$kode] = true;
            $result[] = [
                'id' => $id,
                'kode' => $kode,
                'nama' => $nama !== '' ? $nama : $kode,
                'jenis' => $jenis,
                'bobot' => $bobot,
                'satuan' => $satuan,
            ];
        }

        usort($result, fn (array $a, array $b) => strnatcasecmp($a['kode'], $b['kode']));

        return $result;
    }

    /**
     * @param  array<int, array<string, mixed>>  $alternatives
     */
    private function originalId(array $alternatives, string $key): int|string
    {
        foreach ($alternatives as $alternative) {
            if ((string) $alternative['id'] === $key) {
                return $alternative['id'];
            }
        }

        return $key;
    }
}
