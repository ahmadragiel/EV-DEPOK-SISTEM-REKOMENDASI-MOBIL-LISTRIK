<?php

namespace Tests\Feature;

use App\Exceptions\SAWException;
use App\Models\Kriteria;
use App\Models\Mobil;
use App\Models\Penilaian;
use App\Models\PermintaanRekomendasi;
use App\Services\HistoricalCalculationService;
use App\Services\RecommendationService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RecommendationServiceTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed();
    }

    /** @param array<string, mixed> $overrides */
    private function filters(array $overrides = []): array
    {
        return array_merge([
            'batas_anggaran' => 1_000_000_000,
            'jarak_minimum' => 300,
            'preferensi_baterai' => null,
            'standar_jarak' => null,
            'wilayah' => 'Kota Depok',
        ], $overrides);
    }

    public function test_recommendation_uses_only_saw_ready_official_vehicles(): void
    {
        $permintaan = app(RecommendationService::class)->recommend($this->filters());

        $this->assertInstanceOf(PermintaanRekomendasi::class, $permintaan);
        $this->assertSame(3, $permintaan->total_alternatif);
        $this->assertCount(5, $permintaan->snapshot_kriteria);

        $hasil = $permintaan->hasilRekomendasis()->orderBy('peringkat')->get();
        $this->assertSame(
            ['CHERY-E5', 'CLOUD-LITE', 'IONIQ5-PRIME-LR'],
            $hasil->map(fn ($row) => $row->snapshot['mobil']['kode'])->all()
        );
        $this->assertEqualsWithDelta(0.9164204614, (float) $hasil[0]->nilai_preferensi, 0.0000001);
        $this->assertEqualsWithDelta(0.8540852391, (float) $hasil[1]->nilai_preferensi, 0.0000001);
        $this->assertEqualsWithDelta(0.7712125661, (float) $hasil[2]->nilai_preferensi, 0.0000001);

        $this->assertSame('BINGUO-LITE', $permintaan->meta['skipped'][0]['kode']);
        $this->assertSame('perlu_verifikasi', Mobil::query()->where('kode_alternatif', 'BINGUO-LITE')->value('status_harga'));
        $this->assertStringContainsString('Harga masih perlu verifikasi', $permintaan->meta['skipped'][0]['alasan']);
        $this->assertNull($permintaan->meta['filters']['standar_jarak']);
        $this->assertNotEmpty($permintaan->meta['catatan_komparabilitas']);

        $this->assertDatabaseCount('permintaan_rekomendasis', 1);
        $this->assertDatabaseCount('hasil_rekomendasis', 3);
    }

    public function test_snapshot_survives_vehicle_and_assessment_changes(): void
    {
        $permintaan = app(RecommendationService::class)->recommend($this->filters());
        $before = app(HistoricalCalculationService::class)->fromRequest($permintaan);
        $chery = collect($before['ranking'])->firstWhere('label', 'CHERY-E5');
        $hargaSebelum = $before['alternatives'][(string) $chery['id']]['meta']['harga'];

        Mobil::query()->where('kode_alternatif', 'CHERY-E5')->update(['harga' => 999_000_000]);

        $after = app(HistoricalCalculationService::class)->fromRequest($permintaan->fresh());
        $cheryAfter = collect($after['ranking'])->firstWhere('label', 'CHERY-E5');

        $this->assertSame($hargaSebelum, $after['alternatives'][(string) $cheryAfter['id']]['meta']['harga']);
        $this->assertEqualsWithDelta($chery['nilai_preferensi'], $cheryAfter['nilai_preferensi'], 0.0000000001);
    }

    public function test_budget_distance_battery_and_range_standard_filters_apply(): void
    {
        $budget = app(RecommendationService::class)->recommend($this->filters([
            'batas_anggaran' => 418_000_000,
            'jarak_minimum' => 400,
        ]));
        $this->assertSame(['CLOUD-LITE'], $budget->hasilRekomendasis->map(fn ($row) => $row->snapshot['mobil']['kode'])->all());

        $range = app(RecommendationService::class)->recommend($this->filters([
            'batas_anggaran' => 1_000_000_000,
            'standar_jarak' => 'WLTP',
        ]));
        $this->assertSame(['CHERY-E5', 'IONIQ5-PRIME-LR'], $range->hasilRekomendasis->map(fn ($row) => $row->snapshot['mobil']['kode'])->all());

        $battery = app(RecommendationService::class)->recommend($this->filters([
            'preferensi_baterai' => 'LFP',
        ]));
        $this->assertSame(['CHERY-E5', 'CLOUD-LITE'], $battery->hasilRekomendasis->map(fn ($row) => $row->snapshot['mobil']['kode'])->all());
    }

    public function test_incomplete_or_unverified_assessment_is_skipped_with_reason(): void
    {
        $cloud = Mobil::query()->where('kode_alternatif', 'CLOUD-LITE')->firstOrFail();
        $c3 = Kriteria::query()->where('kode', 'C3')->firstOrFail();
        Penilaian::query()->where('mobil_id', $cloud->id)->where('kriteria_id', $c3->id)->delete();

        $permintaan = app(RecommendationService::class)->recommend($this->filters());
        $cloudSkipped = collect($permintaan->meta['skipped'])->firstWhere('kode', 'CLOUD-LITE');
        $this->assertNotNull($cloudSkipped);
        $this->assertStringContainsString('C3', $cloudSkipped['alasan']);
        $this->assertSame(2, $permintaan->total_alternatif);

        $chery = Mobil::query()->where('kode_alternatif', 'CHERY-E5')->firstOrFail();
        $c1 = Kriteria::query()->where('kode', 'C1')->firstOrFail();
        Penilaian::query()->where('mobil_id', $chery->id)->where('kriteria_id', $c1->id)
            ->update(['status_verifikasi' => 'belum_verifikasi', 'tanggal_verifikasi' => null]);

        $next = app(RecommendationService::class)->recommend($this->filters());
        $cherySkipped = collect($next->meta['skipped'])->firstWhere('kode', 'CHERY-E5');
        $this->assertNotNull($cherySkipped);
        $this->assertStringContainsString('C1', $cherySkipped['alasan']);
    }

    public function test_admin_preview_includes_skipped_vehicles_and_never_persists(): void
    {
        $preview = app(RecommendationService::class)->preview();

        $this->assertSame(4, $preview['filtered_count']);
        $this->assertCount(3, $preview['result']['ranking']);
        $this->assertSame('BINGUO-LITE', $preview['skipped'][0]['kode']);
        $this->assertStringContainsString('Harga masih perlu verifikasi', $preview['skipped'][0]['alasan']);
        $this->assertDatabaseCount('permintaan_rekomendasis', 0);
    }

    public function test_comparability_notes_cover_mixed_range_and_dc_conditions(): void
    {
        $permintaan = app(RecommendationService::class)->recommend($this->filters());

        $this->assertStringContainsString('standar berbeda', implode(' ', $permintaan->meta['catatan_komparabilitas']));
        $this->assertStringContainsString('SOC atau daya charger berbeda', implode(' ', $permintaan->meta['catatan_komparabilitas']));

        $chery = collect($permintaan->hasilRekomendasis)->firstWhere('snapshot.mobil.kode', 'CHERY-E5');
        $this->assertSame(30, $chery->snapshot['mobil']['dc_soc_mulai']);
        $this->assertSame(80, $chery->snapshot['mobil']['dc_soc_akhir']);
        $this->assertNull($chery->snapshot['mobil']['dc_daya_kw']);
    }

    public function test_price_change_affects_future_filters_without_rewriting_existing_snapshot(): void
    {
        $service = app(RecommendationService::class);
        $filters = $this->filters(['batas_anggaran' => 600_000_000, 'jarak_minimum' => 350]);
        $before = $service->recommend($filters);
        $cloud = $before->hasilRekomendasis->firstWhere('snapshot.mobil.kode', 'CLOUD-LITE');

        Mobil::query()->where('kode_alternatif', 'CLOUD-LITE')->update(['harga' => 999_000_000]);

        $after = $service->recommend($filters);

        $this->assertSame('415000000.00', number_format($cloud->snapshot['mobil']['harga'], 2, '.', ''));
        $this->assertSame(['CHERY-E5'], $after->hasilRekomendasis->map(fn ($row) => $row->snapshot['mobil']['kode'])->all());
    }

    public function test_invalid_weights_block_calculation_without_persisting_a_request(): void
    {
        Kriteria::query()->where('kode', 'C1')->update(['bobot' => 0.4]);

        try {
            app(RecommendationService::class)->recommend($this->filters());
            $this->fail('Perhitungan harus menolak total bobot selain 1,0000.');
        } catch (SAWException $exception) {
            $this->assertStringContainsString('1,0000', $exception->getMessage());
        }

        $this->assertDatabaseCount('permintaan_rekomendasis', 0);
    }

    public function test_empty_filtered_dataset_persists_request_with_explanation(): void
    {
        $permintaan = app(RecommendationService::class)->recommend($this->filters([
            'batas_anggaran' => 100_000_000,
        ]));

        $this->assertSame(0, $permintaan->total_alternatif);
        $this->assertStringContainsString('Tidak ada mobil terverifikasi', $permintaan->meta['empty_reason']);
        $this->assertDatabaseCount('permintaan_rekomendasis', 1);
        $this->assertDatabaseCount('hasil_rekomendasis', 0);
    }
}
