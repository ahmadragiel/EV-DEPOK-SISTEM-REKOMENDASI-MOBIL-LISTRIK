<?php

namespace Tests\Feature;

use App\Models\Admin;
use App\Models\Kriteria;
use App\Models\Subkriteria;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminSubkriteriaTest extends TestCase
{
    use RefreshDatabase;

    private Admin $admin;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed();
        $this->admin = Admin::factory()->create(['username' => 'adminsub']);
    }

    public function test_subkriteria_page_lists_seeded_rubric(): void
    {
        $this->actingAs($this->admin)
            ->get('/admin/subkriteria')
            ->assertOk()
            ->assertSee('Subkriteria')
            ->assertSee('C4')
            ->assertSee('Dukungan layanan purna jual');
    }

    public function test_create_and_edit_pages_are_available(): void
    {
        $this->actingAs($this->admin)
            ->get('/admin/subkriteria/create')
            ->assertOk()
            ->assertSee('Tambah subkriteria');

        $subkriteria = Subkriteria::query()->firstOrFail();

        $this->actingAs($this->admin)
            ->get('/admin/subkriteria/'.$subkriteria->id.'/edit')
            ->assertOk()
            ->assertSee('Edit subkriteria');
    }

    public function test_admin_can_create_update_and_delete_a_rubric_row(): void
    {
        $kriteria = Kriteria::query()->where('kode', 'C2')->firstOrFail();

        $this->actingAs($this->admin)
            ->post('/admin/subkriteria', [
                'kriteria_id' => $kriteria->id,
                'skor' => 1,
                'deskripsi' => 'Rubrik uji untuk kriteria C2.',
            ])
            ->assertRedirect(route('admin.subkriteria.index'));

        $subkriteria = Subkriteria::query()
            ->where('kriteria_id', $kriteria->id)
            ->where('skor', 1)
            ->firstOrFail();

        $this->actingAs($this->admin)
            ->put('/admin/subkriteria/'.$subkriteria->id, [
                'kriteria_id' => $kriteria->id,
                'skor' => 2,
                'deskripsi' => 'Rubrik uji diperbarui.',
            ])
            ->assertRedirect(route('admin.subkriteria.index'));

        $this->assertSame(2, $subkriteria->fresh()->skor);
        $this->assertSame('Rubrik uji diperbarui.', $subkriteria->fresh()->deskripsi);

        $this->actingAs($this->admin)
            ->delete('/admin/subkriteria/'.$subkriteria->id)
            ->assertRedirect(route('admin.subkriteria.index'));

        $this->assertDatabaseMissing('subkriterias', ['id' => $subkriteria->id]);
    }

    public function test_duplicate_score_for_the_same_criterion_is_rejected(): void
    {
        $kriteria = Kriteria::query()->where('kode', 'C4')->firstOrFail();

        $this->actingAs($this->admin)
            ->from('/admin/subkriteria/create')
            ->post('/admin/subkriteria', [
                'kriteria_id' => $kriteria->id,
                'skor' => 5,
                'deskripsi' => 'Duplikat skor.',
            ])
            ->assertSessionHasErrors('skor');
    }

    public function test_score_outside_one_to_five_is_rejected(): void
    {
        $kriteria = Kriteria::query()->where('kode', 'C4')->firstOrFail();

        $this->actingAs($this->admin)
            ->from('/admin/subkriteria/create')
            ->post('/admin/subkriteria', [
                'kriteria_id' => $kriteria->id,
                'skor' => 6,
                'deskripsi' => 'Skor di luar rentang.',
            ])
            ->assertSessionHasErrors('skor');
    }

    public function test_index_can_filter_by_criterion(): void
    {
        $kriteria = Kriteria::query()->where('kode', 'C4')->firstOrFail();

        $this->actingAs($this->admin)
            ->get('/admin/subkriteria?kriteria_id='.$kriteria->id)
            ->assertOk()
            ->assertSee('Dukungan layanan purna jual');
    }
}
