<?php

namespace Tests\Feature;

use App\Models\Admin;
use App\Models\Mobil;
use App\Models\MobilGambar;
use App\Models\MobilSumberData;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminMobilTest extends TestCase
{
    use RefreshDatabase;

    private Admin $admin;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed();
        $this->admin = Admin::factory()->create(['username' => 'adminmobil']);
    }

    /** @return array<string, mixed> */
    private function verifiedPayload(array $overrides = []): array
    {
        return array_merge([
            'kode_alternatif' => 'UJI-01',
            'merek' => 'Merek Fixture',
            'model' => 'Model Fixture',
            'varian' => 'Standar',
            'harga' => 480_000_000,
            'status_harga' => 'terverifikasi',
            'tanggal_harga' => today()->toDateString(),
            'kota_harga' => 'Depok',
            'jarak_tempuh' => 420,
            'standar_jarak' => 'WLTP',
            'kapasitas_baterai' => 55.5,
            'tipe_baterai' => 'LFP',
            'daya_motor_kw' => 100,
            'tenaga_hp' => 136,
            'torsi_nm' => 200,
            'penggerak' => 'FWD',
            'garansi_kendaraan_tahun' => 5,
            'garansi_kendaraan_km' => 120_000,
            'garansi_baterai' => 8,
            'garansi_baterai_km' => 160_000,
            'waktu_pengisian' => 32,
            'dc_soc_mulai' => 30,
            'dc_soc_akhir' => 80,
            'dc_daya_kw' => 50,
            'konektor' => 'CCS2',
            'skor_layanan' => 4,
            'jumlah_dealer_depok' => 1,
            'deskripsi' => 'Spesifikasi fixture untuk pengujian validasi.',
            'sumber_data' => 'Fixture pengujian, bukan data katalog',
            'url_sumber' => 'https://example.test/vehicle',
            'sumber_utama' => 'Fixture pengujian',
            'url_sumber_utama' => 'https://example.test/vehicle',
            'tanggal_akses' => today()->toDateString(),
            'tanggal_verifikasi' => today()->toDateString(),
            'terakhir_diperiksa' => today()->toDateString(),
            'kedaluwarsa_data' => today()->addMonths(3)->toDateString(),
            'status_verifikasi' => 'terverifikasi',
            'is_aktif' => '1',
        ], $overrides);
    }

    private function pngFile(string $name = 'fixture.png'): UploadedFile
    {
        $png = base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mP8/x8AAusB9Wl2nK0AAAAASUVORK5CYII=');

        return UploadedFile::fake()->createWithContent($name, $png);
    }

    public function test_index_and_create_pages_are_available_with_verified_catalog(): void
    {
        $this->actingAs($this->admin)
            ->get(route('admin.mobil.index'))
            ->assertOk()
            ->assertSee('Data mobil')
            ->assertSee('CLOUD-LITE');

        $this->actingAs($this->admin)
            ->get(route('admin.mobil.create'))
            ->assertOk()
            ->assertSee('Tambah mobil')
            ->assertSee('Standar jarak utama');
    }

    public function test_admin_can_create_a_verified_vehicle_and_price_history(): void
    {
        $response = $this->actingAs($this->admin)
            ->post(route('admin.mobil.store'), $this->verifiedPayload());

        $mobil = Mobil::query()->where('kode_alternatif', 'UJI-01')->firstOrFail();

        $response->assertRedirect(route('admin.mobil.show', $mobil));
        $this->assertSame('terverifikasi', $mobil->status_verifikasi);
        $this->assertSame('terverifikasi', $mobil->status_harga);
        $this->assertSame($this->admin->id, $mobil->admin_id);
        $this->assertDatabaseHas('mobil_harga_riwayats', [
            'mobil_id' => $mobil->id,
            'harga' => 480_000_000,
            'kota' => 'Depok',
            'status' => 'terverifikasi',
        ]);
    }

    public function test_vehicle_verification_requires_complete_specs_and_primary_source(): void
    {
        $this->actingAs($this->admin)
            ->from(route('admin.mobil.create'))
            ->post(route('admin.mobil.store'), $this->verifiedPayload([
                'sumber_utama' => '',
                'url_sumber_utama' => '',
                'tanggal_akses' => '',
                'standar_jarak' => '',
                'dc_soc_mulai' => '',
            ]))
            ->assertSessionHasErrors([
                'sumber_utama',
                'url_sumber_utama',
                'tanggal_akses',
                'standar_jarak',
                'dc_soc_mulai',
            ]);

        $this->assertDatabaseMissing('mobils', ['kode_alternatif' => 'UJI-01']);
    }

    public function test_incomplete_vehicle_can_be_saved_as_draft_without_invented_access_dates(): void
    {
        $this->actingAs($this->admin)
            ->post(route('admin.mobil.store'), $this->verifiedPayload([
                'kode_alternatif' => 'DRAFT-01',
                'status_harga' => 'perlu_verifikasi',
                'tanggal_harga' => '',
                'kota_harga' => '',
                'tanggal_akses' => '',
                'tanggal_verifikasi' => '',
                'terakhir_diperiksa' => '',
                'status_verifikasi' => 'draft',
            ]))
            ->assertRedirect();

        $mobil = Mobil::query()->where('kode_alternatif', 'DRAFT-01')->firstOrFail();
        $this->assertSame('draft', $mobil->status_verifikasi);
        $this->assertNull($mobil->tanggal_akses);
        $this->assertNull($mobil->terakhir_diperiksa);
        $this->assertDatabaseMissing('mobil_harga_riwayats', ['mobil_id' => $mobil->id]);
    }

    public function test_missing_required_identity_and_invalid_code_are_rejected(): void
    {
        $this->actingAs($this->admin)
            ->from(route('admin.mobil.create'))
            ->post(route('admin.mobil.store'), [])
            ->assertSessionHasErrors(['merek', 'model', 'varian', 'harga', 'jarak_tempuh', 'status_harga', 'status_verifikasi']);

        $this->actingAs($this->admin)
            ->from(route('admin.mobil.create'))
            ->post(route('admin.mobil.store'), $this->verifiedPayload(['kode_alternatif' => 'tidak valid!']))
            ->assertSessionHasErrors('kode_alternatif');
    }

    public function test_duplicate_alternative_code_and_variant_are_rejected(): void
    {
        $this->actingAs($this->admin)
            ->from(route('admin.mobil.create'))
            ->post(route('admin.mobil.store'), $this->verifiedPayload(['kode_alternatif' => 'CLOUD-LITE']))
            ->assertSessionHasErrors('kode_alternatif');

        $this->actingAs($this->admin)
            ->from(route('admin.mobil.create'))
            ->post(route('admin.mobil.store'), $this->verifiedPayload([
                'kode_alternatif' => 'VARIAN-DUPLIKAT',
                'merek' => 'Wuling',
                'model' => 'New Cloud EV',
                'varian' => 'Lite',
            ]))
            ->assertSessionHasErrors('varian');
    }

    public function test_admin_can_edit_vehicle_and_price_change_creates_history(): void
    {
        $mobil = Mobil::query()->where('kode_alternatif', 'CLOUD-LITE')->firstOrFail();

        $this->actingAs($this->admin)
            ->get(route('admin.mobil.edit', $mobil))
            ->assertOk()
            ->assertSee('Edit CLOUD-LITE');

        $payload = $this->verifiedPayload([
            'kode_alternatif' => 'CLOUD-LITE',
            'merek' => 'Wuling',
            'model' => 'New Cloud EV',
            'varian' => 'Lite',
            'harga' => 420_000_000,
            'kota_harga' => 'Depok',
        ]);

        $this->actingAs($this->admin)
            ->put(route('admin.mobil.update', $mobil), $payload)
            ->assertRedirect(route('admin.mobil.show', $mobil));

        $this->assertSame('420000000.00', $mobil->fresh()->harga);
        $this->assertSame('wuling-new-cloud-ev-lite', $mobil->fresh()->slug);
        $this->assertDatabaseHas('mobil_harga_riwayats', [
            'mobil_id' => $mobil->id,
            'harga' => 420_000_000,
            'kota' => 'Depok',
        ]);
    }

    public function test_review_refuses_incomplete_vehicle_verification_and_saves_freshness_for_draft(): void
    {
        $mobil = Mobil::factory()->draft()->create([
            'kode_alternatif' => 'DRAFT-REVIEW',
            'slug' => 'draft-review',
            'status_harga' => 'perlu_verifikasi',
            'standar_jarak' => null,
            'dc_soc_mulai' => null,
        ]);

        $this->actingAs($this->admin)
            ->from(route('admin.mobil.show', $mobil))
            ->patch(route('admin.mobil.review', $mobil), [
                'terakhir_diperiksa' => today()->toDateString(),
                'kedaluwarsa_data' => today()->addMonth()->toDateString(),
                'status_verifikasi' => 'terverifikasi',
                'status_harga' => 'perlu_verifikasi',
            ])
            ->assertSessionHasErrors(['sumber_data', 'standar_jarak', 'dc_soc_mulai']);

        $this->assertSame('draft', $mobil->fresh()->status_verifikasi);

        $this->actingAs($this->admin)
            ->patch(route('admin.mobil.review', $mobil), [
                'terakhir_diperiksa' => today()->toDateString(),
                'kedaluwarsa_data' => today()->addMonth()->toDateString(),
                'status_verifikasi' => 'draft',
                'status_harga' => 'perlu_verifikasi',
            ])
            ->assertRedirect();

        $this->assertSame(today()->toDateString(), $mobil->fresh()->terakhir_diperiksa->toDateString());
    }

    public function test_gallery_requires_source_and_license_and_keeps_a_primary_image(): void
    {
        Storage::fake('public');
        $mobil = Mobil::factory()->create(['kode_alternatif' => 'GALLERY-1', 'slug' => 'gallery-1']);

        $this->actingAs($this->admin)
            ->from(route('admin.mobil.show', $mobil))
            ->post(route('admin.mobil.gambar.store', $mobil), [
                'gambar' => $this->pngFile(),
                'alt_text' => 'Gambar fixture kendaraan',
            ])
            ->assertSessionHasErrors(['sumber', 'lisensi']);

        $this->actingAs($this->admin)
            ->post(route('admin.mobil.gambar.store', $mobil), [
                'gambar' => $this->pngFile(),
                'alt_text' => 'Gambar fixture kendaraan',
                'sumber' => 'Fixture pengujian',
                'url_sumber' => 'https://example.test/image',
                'lisensi' => 'Hak penggunaan fixture pengujian',
                'urutan' => 1,
            ])
            ->assertRedirect();

        $utama = $mobil->fresh()->gambars()->firstOrFail();
        $this->assertTrue($utama->is_utama);
        $this->assertSame($utama->path, $mobil->fresh()->gambar);
        Storage::disk('public')->assertExists($utama->path);

        $this->actingAs($this->admin)
            ->get(route('admin.mobil.show', $mobil))
            ->assertOk()
            ->assertSee('Gambar fixture kendaraan')
            ->assertSee('Hak penggunaan fixture pengujian');

        $this->actingAs($this->admin)
            ->delete(route('admin.mobil.gambar.destroy', [$mobil, $utama]))
            ->assertRedirect();

        $this->assertDatabaseMissing('mobil_gambars', ['id' => $utama->id]);
        $this->assertNull($mobil->fresh()->gambar);
        Storage::disk('public')->assertMissing($utama->path);
    }

    public function test_gallery_metadata_order_and_primary_image_can_be_updated(): void
    {
        Storage::fake('public');
        $mobil = Mobil::factory()->create(['kode_alternatif' => 'GALLERY-UPDATE', 'slug' => 'gallery-update']);
        $metadata = [
            'alt_text' => 'Gambar sisi depan fixture',
            'sumber' => 'Fixture pengujian',
            'url_sumber' => 'https://example.test/image',
            'lisensi' => 'Hak penggunaan fixture pengujian',
            'urutan' => 1,
        ];

        $this->actingAs($this->admin)
            ->post(route('admin.mobil.gambar.store', $mobil), array_merge($metadata, ['gambar' => $this->pngFile('depan.png')]))
            ->assertRedirect();
        $utamaLama = $mobil->fresh()->gambars()->firstOrFail();

        $this->actingAs($this->admin)
            ->post(route('admin.mobil.gambar.store', $mobil), array_merge($metadata, [
                'alt_text' => 'Gambar kabin fixture',
                'urutan' => 2,
                'gambar' => $this->pngFile('kabin.png'),
            ]))
            ->assertRedirect();
        $gambarBaru = MobilGambar::query()->where('mobil_id', $mobil->id)->latest('id')->firstOrFail();

        $this->actingAs($this->admin)
            ->put(route('admin.mobil.gambar.update', [$mobil, $gambarBaru]), array_merge($metadata, [
                'alt_text' => 'Gambar kabin fixture yang diperbarui',
                'urutan' => 1,
                'is_utama' => '1',
            ]))
            ->assertRedirect();

        $this->assertSame('Gambar kabin fixture yang diperbarui', $gambarBaru->fresh()->alt_text);
        $this->assertSame(1, $gambarBaru->fresh()->urutan);
        $this->assertTrue($gambarBaru->fresh()->is_utama);
        $this->assertFalse($utamaLama->fresh()->is_utama);
        $this->assertSame($gambarBaru->path, $mobil->fresh()->gambar);
    }

    public function test_gallery_primary_action_and_delete_keep_one_primary_image(): void
    {
        Storage::fake('public');
        $mobil = Mobil::factory()->create(['kode_alternatif' => 'GALLERY-PRIMARY', 'slug' => 'gallery-primary']);
        $metadata = [
            'sumber' => 'Fixture pengujian',
            'url_sumber' => 'https://example.test/image',
            'lisensi' => 'Hak penggunaan fixture pengujian',
        ];

        $this->actingAs($this->admin)
            ->post(route('admin.mobil.gambar.store', $mobil), array_merge($metadata, [
                'alt_text' => 'Gambar pertama',
                'urutan' => 1,
                'gambar' => $this->pngFile('pertama.png'),
            ]))
            ->assertRedirect();
        $first = $mobil->fresh()->gambars()->firstOrFail();

        $this->actingAs($this->admin)
            ->post(route('admin.mobil.gambar.store', $mobil), array_merge($metadata, [
                'alt_text' => 'Gambar kedua',
                'urutan' => 2,
                'gambar' => $this->pngFile('kedua.png'),
            ]))
            ->assertRedirect();
        $second = MobilGambar::query()->where('mobil_id', $mobil->id)->latest('id')->firstOrFail();

        $this->assertTrue($first->fresh()->is_utama);
        $this->assertFalse($second->fresh()->is_utama);

        $this->actingAs($this->admin)
            ->patch(route('admin.mobil.gambar.utama', [$mobil, $first]))
            ->assertRedirect();

        $this->assertTrue($first->fresh()->is_utama);
        $this->assertFalse($second->fresh()->is_utama);

        $this->actingAs($this->admin)
            ->patch(route('admin.mobil.gambar.utama', [$mobil, $second]))
            ->assertRedirect();

        $this->assertFalse($first->fresh()->is_utama);
        $this->assertTrue($second->fresh()->is_utama);
        $this->assertSame($second->path, $mobil->fresh()->gambar);

        $this->actingAs($this->admin)
            ->delete(route('admin.mobil.gambar.destroy', [$mobil, $second]))
            ->assertRedirect();

        $this->assertTrue($first->fresh()->is_utama);
        $this->assertSame($first->path, $mobil->fresh()->gambar);
        $this->assertSame(1, $mobil->fresh()->gambars()->where('is_utama', true)->count());
    }

    public function test_per_attribute_source_can_be_created_updated_and_deleted(): void
    {
        $mobil = Mobil::factory()->create(['kode_alternatif' => 'SOURCE-1', 'slug' => 'source-1']);
        $payload = [
            'atribut' => 'jarak_tempuh',
            'nilai' => '420 km WLTP',
            'nama_sumber' => 'Fixture pengujian',
            'url' => 'https://example.test/range',
            'tanggal_akses' => today()->toDateString(),
            'tanggal_publikasi' => null,
            'status' => 'terverifikasi',
            'catatan' => 'Fixture pengujian, bukan data katalog.',
        ];

        $this->actingAs($this->admin)
            ->post(route('admin.mobil.sumber.store', $mobil), $payload)
            ->assertRedirect();

        $sumber = MobilSumberData::query()->where('mobil_id', $mobil->id)->firstOrFail();

        $this->actingAs($this->admin)
            ->put(route('admin.mobil.sumber.update', [$mobil, $sumber]), array_merge($payload, [
                'nilai' => '421 km WLTP',
            ]))
            ->assertRedirect();
        $this->assertSame('421 km WLTP', $sumber->fresh()->nilai);

        $this->actingAs($this->admin)
            ->delete(route('admin.mobil.sumber.destroy', [$mobil, $sumber]))
            ->assertRedirect();
        $this->assertDatabaseMissing('mobil_sumber_data', ['id' => $sumber->id]);
    }

    public function test_admin_can_deactivate_and_reactivate_without_deleting_vehicle(): void
    {
        $mobil = Mobil::query()->where('kode_alternatif', 'CLOUD-LITE')->firstOrFail();

        $this->actingAs($this->admin)
            ->patch(route('admin.mobil.nonaktif', $mobil))
            ->assertRedirect();
        $this->assertFalse($mobil->fresh()->is_aktif);
        $this->assertDatabaseHas('mobils', ['id' => $mobil->id]);

        $this->actingAs($this->admin)
            ->patch(route('admin.mobil.aktifkan', $mobil))
            ->assertRedirect();
        $this->assertTrue($mobil->fresh()->is_aktif);
    }

    public function test_detail_explains_saw_eligibility_without_legacy_labels(): void
    {
        $binguo = Mobil::query()->where('kode_alternatif', 'BINGUO-LITE')->firstOrFail();
        $this->actingAs($this->admin)
            ->get(route('admin.mobil.show', $binguo))
            ->assertOk()
            ->assertSee('Nilai kriteria')
            ->assertSee('Harga masih perlu verifikasi')
            ->assertDontSee('DATA SIMULASI');
    }
}
