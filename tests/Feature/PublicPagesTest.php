<?php

namespace Tests\Feature;

use App\Models\Mobil;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PublicPagesTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed();
    }

    public function test_home_page_uses_real_catalog_data(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('EV Depok')
            ->assertSee('images/brand/ev-depok-logo.svg')
            ->assertSee('Mulai rekomendasi')
            ->assertSee('Kriteria aktif')
            ->assertSee('Wuling New Cloud EV Lite');
    }

    public function test_catalog_lists_verified_vehicles_and_searches_by_code(): void
    {
        $this->get('/katalog')
            ->assertOk()
            ->assertSee('Wuling New Cloud EV Lite')
            ->assertSee('Chery E5 Regular')
            ->assertSee('Hyundai IONIQ 5 Prime Long Range')
            ->assertSee('Wuling New BinguoEV Lite');

        $this->get('/katalog?q=CHERY-E5')
            ->assertOk()
            ->assertSee('Chery E5 Regular')
            ->assertDontSee('Wuling New Cloud EV Lite')
            ->assertDontSee('Hyundai IONIQ 5 Prime Long Range');
    }

    public function test_catalog_filters_by_budget_and_range_standard(): void
    {
        $this->get('/katalog?harga_max=420')
            ->assertOk()
            ->assertSee('Wuling New Cloud EV Lite')
            ->assertSee('Chery E5 Regular')
            ->assertDontSee('Hyundai IONIQ 5 Prime Long Range');

        $this->get('/katalog?standar_jarak=CLTC')
            ->assertOk()
            ->assertSee('Wuling New Cloud EV Lite')
            ->assertDontSee('Chery E5 Regular');
    }

    public function test_verified_vehicle_detail_discloses_price_and_range_status(): void
    {
        $mobil = Mobil::query()->where('kode_alternatif', 'BINGUO-LITE')->firstOrFail();

        $this->get(route('mobil.show', $mobil))
            ->assertOk()
            ->assertSee('Wuling New BinguoEV Lite')
            ->assertSee('Harga perlu verifikasi')
            ->assertSee('CLTC');
    }

    public function test_draft_and_inactive_vehicles_are_not_publicly_accessible(): void
    {
        $draft = Mobil::factory()->draft()->create([
            'kode_alternatif' => 'DRAFT-1',
            'slug' => 'draft-1',
        ]);

        $this->get(route('mobil.show', $draft))->assertNotFound();

        $inactive = Mobil::query()->where('kode_alternatif', 'CLOUD-LITE')->firstOrFail();
        $inactive->update(['is_aktif' => false]);

        $this->get(route('mobil.show', $inactive))->assertNotFound();
    }

    public function test_chery_detail_keeps_range_standards_and_dc_conditions_separate(): void
    {
        $mobil = Mobil::query()->where('kode_alternatif', 'CHERY-E5')->firstOrFail();

        $this->get(route('mobil.show', $mobil))
            ->assertOk()
            ->assertSee('430 km WLTP')
            ->assertSee('505 km NEDC')
            ->assertSee('30–80% · 28 menit')
            ->assertSee('Daya charger belum tersedia');
    }

    public function test_draft_vehicle_is_not_listed_in_public_catalog(): void
    {
        Mobil::factory()->draft()->create([
            'kode_alternatif' => 'DRAFT-CATALOG',
            'merek' => 'Fixture',
            'model' => 'Draft Private Listing',
            'slug' => 'draft-catalog',
        ]);

        $this->get('/katalog')
            ->assertOk()
            ->assertDontSee('DRAFT-CATALOG')
            ->assertDontSee('Draft Private Listing');
    }

    public function test_method_page_explains_current_criteria_and_mixed_range_standards(): void
    {
        $this->get('/metode-saw')
            ->assertOk()
            ->assertSee('Simple Additive Weighting')
            ->assertSee('Garansi kendaraan')
            ->assertSee('Perbandingan lintas standar');
    }

    public function test_public_recommendation_form_has_current_filters(): void
    {
        $this->get('/rekomendasi')
            ->assertOk()
            ->assertSee('Hitung rekomendasi')
            ->assertSee('Batas anggaran')
            ->assertSee('Standar jarak');
    }
}
