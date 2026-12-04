<?php

namespace Tests\Feature;

use App\Models\Admin;
use App\Models\Kriteria;
use App\Models\Mobil;
use App\Services\RecommendationService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminPerhitunganRiwayatTest extends TestCase
{
    use RefreshDatabase;

    private Admin $admin;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed();
        $this->admin = Admin::factory()->create(['username' => 'adminhitung']);
    }

    /** @return array<string, mixed> */
    private function filters(): array
    {
        return [
            'batas_anggaran' => 1_000_000_000,
            'jarak_minimum' => 300,
            'preferensi_baterai' => null,
            'standar_jarak' => null,
            'wilayah' => 'Kota Depok',
        ];
    }

    public function test_preview_page_reports_ready_cars_and_weight_total(): void
    {
        $this->actingAs($this->admin)
            ->get(route('admin.perhitungan.index'))
            ->assertOk()
            ->assertSee('Pratinjau perhitungan SAW')
            ->assertSee('Mobil siap dihitung')
            ->assertSee('1,0000');
    }

    public function test_preview_shows_real_ranking_and_skipped_price_conflict_without_persisting(): void
    {
        $this->actingAs($this->admin)
            ->post(route('admin.perhitungan.preview'))
            ->assertOk()
            ->assertSee('Pratinjau peringkat')
            ->assertSee('CHERY-E5')
            ->assertSee('CLOUD-LITE')
            ->assertSee('IONIQ5-PRIME-LR')
            ->assertSee('BINGUO-LITE')
            ->assertSee('Harga masih perlu verifikasi')
            ->assertDontSee('DATA SIMULASI');

        $this->assertDatabaseCount('permintaan_rekomendasis', 0);
    }

    public function test_preview_lists_active_draft_vehicles_with_a_clear_reason(): void
    {
        Mobil::factory()->draft()->create([
            'kode_alternatif' => 'DRAFT-PREVIEW',
            'merek' => 'Fixture',
            'model' => 'Needs Review',
            'slug' => 'draft-preview',
        ]);

        $this->actingAs($this->admin)
            ->post(route('admin.perhitungan.preview'))
            ->assertOk()
            ->assertSee('DRAFT-PREVIEW')
            ->assertSee('Status kendaraan belum terverifikasi');

        $this->assertDatabaseCount('permintaan_rekomendasis', 0);
    }

    public function test_preview_is_blocked_when_active_weights_do_not_total_one(): void
    {
        Kriteria::query()->where('kode', 'C1')->update(['bobot' => 0.40]);

        $this->actingAs($this->admin)
            ->get(route('admin.perhitungan.index'))
            ->assertOk()
            ->assertSee('Perhitungan diblokir');

        $this->actingAs($this->admin)
            ->from(route('admin.perhitungan.index'))
            ->post(route('admin.perhitungan.preview'))
            ->assertRedirect(route('admin.perhitungan.index'))
            ->assertSessionHasErrors('perhitungan');

        $this->assertDatabaseCount('permintaan_rekomendasis', 0);
    }

    public function test_history_list_and_detail_use_persisted_snapshot(): void
    {
        $permintaan = app(RecommendationService::class)->recommend($this->filters());

        $this->actingAs($this->admin)
            ->get(route('admin.riwayat.index'))
            ->assertOk()
            ->assertSee('Riwayat rekomendasi')
            ->assertSee($permintaan->kode_permintaan);

        Mobil::query()->where('kode_alternatif', 'CHERY-E5')->update(['harga' => 999_000_000]);

        $this->actingAs($this->admin)
            ->get(route('admin.riwayat.show', $permintaan))
            ->assertOk()
            ->assertSee('Peringkat tersimpan')
            ->assertSee('CHERY-E5')
            ->assertSee('Rp 419,9 juta')
            ->assertDontSee('Rp 999 juta');
    }

    public function test_history_can_be_searched_by_request_code(): void
    {
        $service = app(RecommendationService::class);
        $first = $service->recommend($this->filters());
        $second = $service->recommend($this->filters(['batas_anggaran' => 850_000_000]));

        $this->actingAs($this->admin)
            ->get(route('admin.riwayat.index', ['q' => substr($first->kode_permintaan, -4)]))
            ->assertOk()
            ->assertSee($first->kode_permintaan)
            ->assertDontSee($second->kode_permintaan);
    }
}
