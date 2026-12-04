<?php

namespace Tests\Feature;

use App\Models\Admin;
use App\Models\Kriteria;
use App\Models\Mobil;
use App\Models\Penilaian;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminPenilaianTest extends TestCase
{
    use RefreshDatabase;

    private Admin $admin;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed();
        $this->admin = Admin::factory()->create(['username' => 'adminpenilaian']);
    }

    /** @param array<string, mixed> $overrides */
    private function payload(Mobil $mobil, Kriteria $kriteria, array $overrides = []): array
    {
        return array_merge([
            'mobil_id' => $mobil->id,
            'kriteria_id' => $kriteria->id,
            'nilai' => $kriteria->kode === 'C1' ? 500_000_000 : 4,
            'sumber_data' => 'Fixture pengujian, bukan data katalog',
            'url_sumber' => 'https://example.test/assessment',
            'tanggal_verifikasi' => today()->toDateString(),
            'catatan' => 'Fixture pengujian.',
            'status_verifikasi' => 'terverifikasi',
        ], $overrides);
    }

    private function testVehicle(): Mobil
    {
        return Mobil::factory()->create([
            'kode_alternatif' => 'TEST-PENILAIAN',
            'slug' => 'test-penilaian',
        ]);
    }

    public function test_penilaian_page_is_available(): void
    {
        $this->actingAs($this->admin)
            ->get(route('admin.penilaian.index'))
            ->assertOk()
            ->assertSee('Penilaian')
            ->assertSee('Total penilaian');
    }

    public function test_admin_can_create_verified_assessment_with_source(): void
    {
        $mobil = $this->testVehicle();
        $kriteria = Kriteria::query()->where('kode', 'C1')->firstOrFail();

        $this->actingAs($this->admin)
            ->post(route('admin.penilaian.store'), $this->payload($mobil, $kriteria))
            ->assertRedirect(route('admin.penilaian.index'))
            ->assertSessionHasNoErrors();

        $this->assertDatabaseHas('penilaians', [
            'mobil_id' => $mobil->id,
            'kriteria_id' => $kriteria->id,
            'status_verifikasi' => 'terverifikasi',
            'nilai' => 500_000_000,
        ]);
    }

    public function test_duplicate_vehicle_criterion_pair_is_rejected(): void
    {
        $mobil = $this->testVehicle();
        $kriteria = Kriteria::query()->where('kode', 'C1')->firstOrFail();
        Penilaian::create($this->payload($mobil, $kriteria));

        $this->actingAs($this->admin)
            ->from(route('admin.penilaian.create'))
            ->post(route('admin.penilaian.store'), $this->payload($mobil, $kriteria))
            ->assertSessionHasErrors('kriteria_id');
    }

    public function test_unverified_assessment_is_saved_without_verification_date(): void
    {
        $mobil = Mobil::factory()->draft()->create([
            'kode_alternatif' => 'DRAFT-PEN',
            'slug' => 'draft-pen',
        ]);
        $kriteria = Kriteria::query()->where('kode', 'C2')->firstOrFail();

        $this->actingAs($this->admin)
            ->post(route('admin.penilaian.store'), $this->payload($mobil, $kriteria, [
                'nilai' => 420,
                'status_verifikasi' => 'belum_verifikasi',
                'tanggal_verifikasi' => null,
            ]))
            ->assertRedirect(route('admin.penilaian.index'));

        $penilaian = Penilaian::query()->where('mobil_id', $mobil->id)->where('kriteria_id', $kriteria->id)->firstOrFail();
        $this->assertSame('belum_verifikasi', $penilaian->status_verifikasi);
        $this->assertNull($penilaian->tanggal_verifikasi);
    }

    public function test_verified_assessment_requires_date_and_source(): void
    {
        $mobil = $this->testVehicle();
        $kriteria = Kriteria::query()->where('kode', 'C1')->firstOrFail();

        $this->actingAs($this->admin)
            ->from(route('admin.penilaian.create'))
            ->post(route('admin.penilaian.store'), $this->payload($mobil, $kriteria, [
                'sumber_data' => '',
                'tanggal_verifikasi' => null,
            ]))
            ->assertSessionHasErrors(['sumber_data', 'tanggal_verifikasi']);
    }

    public function test_zero_value_for_cost_criterion_is_rejected(): void
    {
        $mobil = $this->testVehicle();
        $kriteria = Kriteria::query()->where('kode', 'C1')->firstOrFail();

        $this->actingAs($this->admin)
            ->from(route('admin.penilaian.create'))
            ->post(route('admin.penilaian.store'), $this->payload($mobil, $kriteria, ['nilai' => 0]))
            ->assertSessionHasErrors('nilai');
    }

    public function test_index_filters_unverified_assessments(): void
    {
        $mobil = Mobil::factory()->draft()->create([
            'kode_alternatif' => 'FILTER-PEN',
            'merek' => 'Fixture',
            'model' => 'Needs Review',
            'slug' => 'filter-pen',
        ]);
        $kriteria = Kriteria::query()->where('kode', 'C2')->firstOrFail();
        Penilaian::create($this->payload($mobil, $kriteria, [
            'nilai' => 420,
            'status_verifikasi' => 'belum_verifikasi',
            'tanggal_verifikasi' => null,
        ]));

        $this->actingAs($this->admin)
            ->get(route('admin.penilaian.index', ['status' => 'belum_verifikasi']))
            ->assertOk()
            ->assertSee('FILTER-PEN')
            ->assertSee('Belum verifikasi')
            ->assertSee('2 penilaian cocok');
    }

    public function test_admin_can_edit_and_delete_assessment(): void
    {
        $mobil = $this->testVehicle();
        $kriteria = Kriteria::query()->where('kode', 'C1')->firstOrFail();
        $penilaian = Penilaian::create($this->payload($mobil, $kriteria));

        $this->actingAs($this->admin)
            ->get(route('admin.penilaian.edit', $penilaian))
            ->assertOk()
            ->assertSee('Edit penilaian');

        $this->actingAs($this->admin)
            ->put(route('admin.penilaian.update', $penilaian), $this->payload($mobil, $kriteria, ['nilai' => 490_000_000]))
            ->assertRedirect(route('admin.penilaian.index'));
        $this->assertSame('490000000.0000', $penilaian->fresh()->nilai);

        $this->actingAs($this->admin)
            ->delete(route('admin.penilaian.destroy', $penilaian))
            ->assertRedirect(route('admin.penilaian.index'));
        $this->assertDatabaseMissing('penilaians', ['id' => $penilaian->id]);
    }
}
