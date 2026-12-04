<?php

namespace Tests\Unit;

use App\Exceptions\SAWException;
use App\Services\SAWService;
use Illuminate\Support\Collection;
use Tests\TestCase;

class SAWServiceTest extends TestCase
{
    private SAWService $saw;

    protected function setUp(): void
    {
        parent::setUp();

        $this->saw = new SAWService();
    }

    /**
     * @return Collection<int, array<string, mixed>>
     */
    private function criteria(): Collection
    {
        return collect([
            ['kode' => 'C1', 'nama_kriteria' => 'Harga pembelian', 'jenis' => 'cost', 'bobot' => 0.30, 'satuan' => 'Rp'],
            ['kode' => 'C2', 'nama_kriteria' => 'Jarak tempuh', 'jenis' => 'benefit', 'bobot' => 0.25, 'satuan' => 'km'],
            ['kode' => 'C3', 'nama_kriteria' => 'Garansi baterai', 'jenis' => 'benefit', 'bobot' => 0.15, 'satuan' => 'tahun'],
            ['kode' => 'C4', 'nama_kriteria' => 'Dukungan layanan purna jual', 'jenis' => 'benefit', 'bobot' => 0.15, 'satuan' => 'skor'],
            ['kode' => 'C5', 'nama_kriteria' => 'Waktu pengisian DC', 'jenis' => 'cost', 'bobot' => 0.15, 'satuan' => 'menit'],
        ]);
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    private function alternatives(): array
    {
        return [
            [
                'id' => 1,
                'label' => 'ALT-1',
                'values' => ['C1' => 450_000_000, 'C2' => 410, 'C3' => 8, 'C4' => 4, 'C5' => 35],
            ],
            [
                'id' => 2,
                'label' => 'ALT-2',
                'values' => ['C1' => 380_000_000, 'C2' => 360, 'C3' => 8, 'C4' => 3, 'C5' => 45],
            ],
            [
                'id' => 3,
                'label' => 'ALT-3',
                'values' => ['C1' => 520_000_000, 'C2' => 480, 'C3' => 7, 'C4' => 5, 'C5' => 30],
            ],
        ];
    }

    public function test_reproduces_reference_ranking_and_values(): void
    {
        $result = $this->saw->calculate($this->criteria(), $this->alternatives());

        $this->assertSame(['ALT-3', 'ALT-1', 'ALT-2'], array_column($result['ranking'], 'label'));

        $byLabel = collect($result['ranking'])->keyBy('label');

        $this->assertEqualsWithDelta(0.900481, $byLabel['ALT-3']['nilai_preferensi'], 0.000001);
        $this->assertEqualsWithDelta(0.865446, $byLabel['ALT-1']['nilai_preferensi'], 0.000001);
        $this->assertEqualsWithDelta(0.827500, $byLabel['ALT-2']['nilai_preferensi'], 0.000001);

        $this->assertSame(1, $byLabel['ALT-3']['peringkat']);
        $this->assertSame(2, $byLabel['ALT-1']['peringkat']);
        $this->assertSame(3, $byLabel['ALT-2']['peringkat']);
        $this->assertEqualsWithDelta(1.0, $result['total_bobot'], 0.0000001);
    }

    public function test_does_not_round_normalized_values(): void
    {
        $criteria = collect([
            ['kode' => 'C1', 'nama_kriteria' => 'Harga', 'jenis' => 'cost', 'bobot' => 1.0, 'satuan' => 'Rp'],
        ]);

        $result = $this->saw->calculate($criteria, [
            ['id' => 1, 'label' => 'A', 'values' => ['C1' => 450]],
            ['id' => 2, 'label' => 'B', 'values' => ['C1' => 380]],
        ]);

        $normalized = $result['alternatives']['1']['normalized']['C1'];

        $this->assertEqualsWithDelta(380 / 450, $normalized, 0.000000000001);
        $this->assertNotSame(0.844444, $normalized);
        $this->assertSame($normalized, $result['alternatives']['1']['weighted']['C1']);
    }

    public function test_equal_preferences_share_rank_and_next_rank_skips(): void
    {
        $criteria = collect([
            ['kode' => 'C1', 'nama_kriteria' => 'Nilai', 'jenis' => 'benefit', 'bobot' => 1.0, 'satuan' => 'skor'],
        ]);

        $result = $this->saw->calculate($criteria, [
            ['id' => 1, 'label' => 'A', 'values' => ['C1' => 10]],
            ['id' => 2, 'label' => 'B', 'values' => ['C1' => 10]],
            ['id' => 3, 'label' => 'C', 'values' => ['C1' => 5]],
        ]);

        $this->assertSame(['A', 'B', 'C'], array_column($result['ranking'], 'label'));
        $this->assertSame([1, 1, 3], array_column($result['ranking'], 'peringkat'));
    }

    public function test_rejects_weights_that_do_not_total_one(): void
    {
        $criteria = collect([
            ['kode' => 'C1', 'nama_kriteria' => 'Harga', 'jenis' => 'cost', 'bobot' => 0.4, 'satuan' => 'Rp'],
            ['kode' => 'C2', 'nama_kriteria' => 'Jarak', 'jenis' => 'benefit', 'bobot' => 0.5, 'satuan' => 'km'],
        ]);

        $this->expectException(SAWException::class);
        $this->expectExceptionMessageMatches('/1,0000/');

        $this->saw->calculate($criteria, [
            ['id' => 1, 'label' => 'A', 'values' => ['C1' => 100, 'C2' => 10]],
        ]);
    }

    public function test_accepts_weight_total_at_tolerance_boundary(): void
    {
        $criteria = collect([
            ['kode' => 'C1', 'nama_kriteria' => 'Harga', 'jenis' => 'cost', 'bobot' => 0.9999, 'satuan' => 'Rp'],
        ]);

        $this->saw->validateCriteria($criteria);

        $this->expectNotToPerformAssertions();
    }

    public function test_rejects_missing_criterion_value(): void
    {
        $this->expectException(SAWException::class);
        $this->expectExceptionMessageMatches('/C2/');

        $this->saw->calculate($this->criteria(), [
            ['id' => 1, 'label' => 'ALT-1', 'values' => ['C1' => 450_000_000, 'C3' => 8, 'C4' => 4, 'C5' => 35]],
        ]);
    }

    public function test_rejects_non_numeric_criterion_value(): void
    {
        $this->expectException(SAWException::class);
        $this->expectExceptionMessageMatches('/bukan angka/');

        $this->saw->calculate($this->criteria(), [
            ['id' => 1, 'label' => 'ALT-1', 'values' => ['C1' => 450_000_000, 'C2' => 'belum ada', 'C3' => 8, 'C4' => 4, 'C5' => 35]],
        ]);
    }

    public function test_rejects_negative_values(): void
    {
        $this->expectException(SAWException::class);
        $this->expectExceptionMessageMatches('/negatif/');

        $this->saw->calculate($this->criteria(), [
            ['id' => 1, 'label' => 'ALT-1', 'values' => ['C1' => 450_000_000, 'C2' => -1, 'C3' => 8, 'C4' => 4, 'C5' => 35]],
        ]);
    }

    public function test_rejects_zero_cost_value_to_prevent_division_by_zero(): void
    {
        $this->expectException(SAWException::class);
        $this->expectExceptionMessageMatches('/lebih dari 0/');

        $this->saw->calculate($this->criteria(), [
            ['id' => 1, 'label' => 'ALT-1', 'values' => ['C1' => 0, 'C2' => 410, 'C3' => 8, 'C4' => 4, 'C5' => 35]],
        ]);
    }

    public function test_rejects_benefit_column_with_zero_maximum(): void
    {
        $criteria = collect([
            ['kode' => 'C1', 'nama_kriteria' => 'Nilai', 'jenis' => 'benefit', 'bobot' => 1.0, 'satuan' => 'skor'],
        ]);

        $this->expectException(SAWException::class);
        $this->expectExceptionMessageMatches('/maksimum kriteria benefit/');

        $this->saw->calculate($criteria, [
            ['id' => 1, 'label' => 'A', 'values' => ['C1' => 0]],
            ['id' => 2, 'label' => 'B', 'values' => ['C1' => 0]],
        ]);
    }

    public function test_rejects_duplicate_alternative_ids(): void
    {
        $this->expectException(SAWException::class);
        $this->expectExceptionMessageMatches('/muncul lebih dari sekali/');

        $this->saw->calculate($this->criteria(), [
            ['id' => 1, 'label' => 'ALT-1', 'values' => ['C1' => 450_000_000, 'C2' => 410, 'C3' => 8, 'C4' => 4, 'C5' => 35]],
            ['id' => 1, 'label' => 'ALT-2', 'values' => ['C1' => 380_000_000, 'C2' => 360, 'C3' => 8, 'C4' => 3, 'C5' => 45]],
        ]);
    }

    public function test_rejects_empty_criteria(): void
    {
        $this->expectException(SAWException::class);
        $this->expectExceptionMessageMatches('/Belum ada kriteria aktif/');

        $this->saw->calculate(collect(), [
            ['id' => 1, 'label' => 'A', 'values' => []],
        ]);
    }
}
