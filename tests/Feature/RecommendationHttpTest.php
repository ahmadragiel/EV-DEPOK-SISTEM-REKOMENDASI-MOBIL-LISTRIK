<?php

namespace Tests\Feature;

use App\Models\Kriteria;
use App\Models\Mobil;
use App\Models\PermintaanRekomendasi;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RecommendationHttpTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed();
    }

    /** @param array<string, mixed> $overrides */
    private function payload(array $overrides = []): array
    {
        return array_merge([
            'batas_anggaran_juta' => 600,
            'jarak_minimum' => 350,
            'preferensi_baterai' => '',
            'standar_jarak' => '',
            'wilayah' => 'Kota Depok',
        ], $overrides);
    }

    public function test_valid_request_redirects_to_real_vehicle_results(): void
    {
        $response = $this->post('/rekomendasi', $this->payload());
        $permintaan = PermintaanRekomendasi::query()->latest('id')->firstOrFail();

        $response->assertRedirect(route('rekomendasi.hasil', $permintaan));
        $this->assertSame(2, $permintaan->total_alternatif);
        $this->assertSame(600_000_000.0, (float) $permintaan->batas_anggaran);

        $this->get(route('rekomendasi.hasil', $permintaan))
            ->assertOk()
            ->assertSee('CHERY-E5')
            ->assertSee('CLOUD-LITE')
            ->assertSee('0,980195')
            ->assertSee('0,915000')
            ->assertSee('Perhatikan perbandingan.');
    }

    public function test_budget_is_converted_from_millions_to_rupiah_and_filters_catalog(): void
    {
        $this->post('/rekomendasi', $this->payload([
            'batas_anggaran_juta' => 416,
            'jarak_minimum' => 400,
        ]))->assertRedirect();

        $permintaan = PermintaanRekomendasi::query()->latest('id')->firstOrFail();

        $this->assertSame('416000000.00', $permintaan->batas_anggaran);
        $this->assertSame(1, $permintaan->total_alternatif);
        $this->assertSame('CLOUD-LITE', $permintaan->hasilRekomendasis()->first()->snapshot['mobil']['kode']);
    }

    public function test_validation_rejects_invalid_budget_distance_and_range_standard(): void
    {
        $this->from('/rekomendasi')
            ->post('/rekomendasi', $this->payload([
                'batas_anggaran_juta' => 0,
                'jarak_minimum' => 5000,
                'standar_jarak' => 'EPA',
            ]))
            ->assertRedirect('/rekomendasi')
            ->assertSessionHasErrors(['batas_anggaran', 'jarak_minimum', 'standar_jarak']);
    }

    public function test_unknown_battery_preference_is_rejected(): void
    {
        $this->from('/rekomendasi')
            ->post('/rekomendasi', $this->payload(['preferensi_baterai' => 'Tipe tidak tersedia']))
            ->assertSessionHasErrors('preferensi_baterai');
    }

    public function test_invalid_weights_block_public_calculation_without_storing_request(): void
    {
        Kriteria::query()->where('kode', 'C1')->update(['bobot' => 0.40]);

        $this->from('/rekomendasi')
            ->post('/rekomendasi', $this->payload())
            ->assertRedirect('/rekomendasi')
            ->assertSessionHasErrors('rekomendasi');

        $this->assertDatabaseCount('permintaan_rekomendasis', 0);
    }

    public function test_no_matching_vehicle_stores_an_empty_request_with_reason(): void
    {
        $this->post('/rekomendasi', $this->payload(['batas_anggaran_juta' => 100]))
            ->assertRedirect();

        $permintaan = PermintaanRekomendasi::query()->latest('id')->firstOrFail();
        $this->assertSame(0, $permintaan->total_alternatif);
        $this->assertStringContainsString('Tidak ada mobil terverifikasi', $permintaan->meta['empty_reason']);

        $this->get(route('rekomendasi.hasil', $permintaan))
            ->assertOk()
            ->assertSee('Belum ada alternatif yang dapat dihitung');
    }

    public function test_result_page_uses_saved_snapshot_after_master_price_changes(): void
    {
        $this->post('/rekomendasi', $this->payload())->assertRedirect();
        $permintaan = PermintaanRekomendasi::query()->latest('id')->firstOrFail();

        Mobil::query()->where('kode_alternatif', 'CHERY-E5')->update(['harga' => 999_000_000]);

        $this->get(route('rekomendasi.hasil', $permintaan))
            ->assertOk()
            ->assertSee('0,980195')
            ->assertSee('Rp 419,9 juta')
            ->assertDontSee('Rp 999 juta');
    }

    public function test_calculation_detail_shows_snapshot_matrices_and_comparison_warning(): void
    {
        $this->post('/rekomendasi', $this->payload())->assertRedirect();
        $permintaan = PermintaanRekomendasi::query()->latest('id')->firstOrFail();

        $this->get(route('rekomendasi.perhitungan', $permintaan))
            ->assertOk()
            ->assertSee('Matriks SAW')
            ->assertSee('Matriks normalisasi')
            ->assertSee('Kontribusi bobot')
            ->assertSee('0,980195')
            ->assertSee('CLTC')
            ->assertSee('WLTP');
    }

    public function test_unknown_request_code_returns_not_found(): void
    {
        $this->get('/rekomendasi/REQ-TIDAK-ADA/hasil')->assertNotFound();
        $this->get('/rekomendasi/REQ-TIDAK-ADA/perhitungan')->assertNotFound();
    }

    public function test_html_in_vehicle_name_is_escaped_on_public_detail(): void
    {
        $mobil = Mobil::factory()->create([
            'kode_alternatif' => 'XSS-1',
            'merek' => '<script>alert(1)</script>',
            'model' => 'Uji',
            'slug' => 'xss-1',
        ]);

        $this->get(route('mobil.show', $mobil))
            ->assertOk()
            ->assertDontSee('<script>alert(1)</script>', false)
            ->assertSee('&lt;script&gt;alert(1)&lt;/script&gt;', false);
    }
}
