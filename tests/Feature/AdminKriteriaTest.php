<?php

namespace Tests\Feature;

use App\Models\Admin;
use App\Models\Kriteria;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminKriteriaTest extends TestCase
{
    use RefreshDatabase;

    private Admin $admin;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed();
        $this->admin = Admin::factory()->create(['username' => 'adminkriteria']);
    }

    public function test_kriteria_page_lists_criteria_and_total_weight(): void
    {
        $this->actingAs($this->admin)
            ->get('/admin/kriteria')
            ->assertOk()
            ->assertSee('Kriteria dan bobot')
            ->assertSee('C1')
            ->assertSee('C5')
            ->assertSee('1,0000');
    }

    public function test_admin_can_update_weights_when_total_is_one(): void
    {
        $ids = Kriteria::query()->pluck('id', 'kode');

        $response = $this->actingAs($this->admin)
            ->put('/admin/kriteria/bobot', [
                'bobot' => [
                    $ids['C1'] => 0.25,
                    $ids['C2'] => 0.25,
                    $ids['C3'] => 0.20,
                    $ids['C4'] => 0.15,
                    $ids['C5'] => 0.15,
                ],
            ]);

        $response->assertRedirect(route('admin.kriteria.index'));
        $response->assertSessionHasNoErrors();
        $this->assertSame('0.2500', Kriteria::query()->where('kode', 'C1')->value('bobot'));
        $this->assertEqualsWithDelta(1.0, (float) Kriteria::query()->aktif()->sum('bobot'), 0.00001);
    }

    public function test_weight_total_other_than_one_is_rejected(): void
    {
        $ids = Kriteria::query()->pluck('id', 'kode');

        $response = $this->actingAs($this->admin)
            ->from('/admin/kriteria')
            ->put('/admin/kriteria/bobot', [
                'bobot' => [
                    $ids['C1'] => 0.30,
                    $ids['C2'] => 0.25,
                    $ids['C3'] => 0.15,
                    $ids['C4'] => 0.15,
                    $ids['C5'] => 0.10,
                ],
            ]);

        $response->assertRedirect('/admin/kriteria');
        $response->assertSessionHasErrors('bobot');
        $this->assertSame('0.1500', Kriteria::query()->where('kode', 'C5')->value('bobot'));
    }

    public function test_admin_can_create_a_criterion_without_breaking_existing_total(): void
    {
        $response = $this->actingAs($this->admin)
            ->post('/admin/kriteria', [
                'kode' => 'C6',
                'nama_kriteria' => 'Kriteria tambahan',
                'jenis' => 'benefit',
                'bobot' => 0,
                'satuan' => 'skor',
                'deskripsi' => 'Kriteria uji.',
                'is_aktif' => '0',
            ]);

        $response->assertRedirect(route('admin.kriteria.index'));
        $this->assertDatabaseHas('kriterias', ['kode' => 'C6', 'is_aktif' => false]);
        $this->assertEqualsWithDelta(1.0, (float) Kriteria::query()->aktif()->sum('bobot'), 0.00001);
    }

    public function test_kode_must_be_alphanumeric_and_unique(): void
    {
        $this->actingAs($this->admin)
            ->from('/admin/kriteria/create')
            ->post('/admin/kriteria', [
                'kode' => 'C 7',
                'nama_kriteria' => 'Kriteria uji',
                'jenis' => 'benefit',
                'bobot' => 0,
            ])
            ->assertSessionHasErrors('kode');

        $this->actingAs($this->admin)
            ->from('/admin/kriteria/create')
            ->post('/admin/kriteria', [
                'kode' => 'C1',
                'nama_kriteria' => 'Duplikat',
                'jenis' => 'benefit',
                'bobot' => 0,
            ])
            ->assertSessionHasErrors('kode');
    }

    public function test_edit_page_is_available(): void
    {
        $kriteria = Kriteria::query()->where('kode', 'C1')->firstOrFail();

        $this->actingAs($this->admin)
            ->get('/admin/kriteria/'.$kriteria->id.'/edit')
            ->assertOk()
            ->assertSee('Edit C1');
    }

    public function test_admin_can_update_a_criterion(): void
    {
        $kriteria = Kriteria::query()->where('kode', 'C4')->firstOrFail();

        $this->actingAs($this->admin)
            ->put('/admin/kriteria/'.$kriteria->id, [
                'kode' => 'C4',
                'nama_kriteria' => 'Dukungan layanan purna jual',
                'jenis' => 'benefit',
                'bobot' => 0.15,
                'satuan' => 'skor',
                'deskripsi' => 'Deskripsi diperbarui.',
                'is_aktif' => '1',
            ])
            ->assertRedirect(route('admin.kriteria.index'));

        $this->assertSame('Deskripsi diperbarui.', $kriteria->fresh()->deskripsi);
    }

    public function test_toggle_is_blocked_when_it_would_change_total_weight(): void
    {
        $kriteria = Kriteria::query()->where('kode', 'C1')->firstOrFail();

        $response = $this->actingAs($this->admin)
            ->from('/admin/kriteria')
            ->patch('/admin/kriteria/'.$kriteria->id.'/toggle');

        $response->assertRedirect('/admin/kriteria');
        $response->assertSessionHasErrors('kriteria');
        $this->assertTrue($kriteria->fresh()->is_aktif);
    }
}
