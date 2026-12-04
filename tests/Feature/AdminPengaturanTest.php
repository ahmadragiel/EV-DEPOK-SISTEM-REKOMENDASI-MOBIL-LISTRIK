<?php

namespace Tests\Feature;

use App\Models\Admin;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AdminPengaturanTest extends TestCase
{
    use RefreshDatabase;

    private Admin $admin;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = Admin::factory()->create([
            'nama' => 'Admin Awal',
            'username' => 'adminawal',
            'password' => 'password123',
        ]);
    }

    public function test_settings_page_is_available(): void
    {
        $this->actingAs($this->admin)
            ->get('/admin/pengaturan')
            ->assertOk()
            ->assertSee('Pengaturan akun')
            ->assertSee('Admin Awal')
            ->assertSee('adminawal');
    }

    public function test_admin_can_update_profile(): void
    {
        $this->actingAs($this->admin)
            ->put('/admin/pengaturan/profil', [
                'nama' => 'Admin Baru',
                'username' => 'adminbaru',
            ])
            ->assertRedirect(route('admin.pengaturan.index'));

        $this->assertSame('Admin Baru', $this->admin->fresh()->nama);
        $this->assertSame('adminbaru', $this->admin->fresh()->username);
    }

    public function test_profile_username_must_be_unique_and_valid(): void
    {
        Admin::factory()->create(['username' => 'sudahdipakai']);

        $this->actingAs($this->admin)
            ->from('/admin/pengaturan')
            ->put('/admin/pengaturan/profil', [
                'nama' => 'Admin Uji',
                'username' => 'sudahdipakai',
            ])
            ->assertSessionHasErrors('username');

        $this->actingAs($this->admin)
            ->from('/admin/pengaturan')
            ->put('/admin/pengaturan/profil', [
                'nama' => 'Admin Uji',
                'username' => 'nama dengan spasi',
            ])
            ->assertSessionHasErrors('username');
    }

    public function test_admin_can_change_password_with_correct_current_password(): void
    {
        $this->actingAs($this->admin)
            ->put('/admin/pengaturan/password', [
                'current_password' => 'password123',
                'password' => 'passwordbaru456',
                'password_confirmation' => 'passwordbaru456',
            ])
            ->assertRedirect(route('admin.pengaturan.index'));

        $this->assertTrue(Hash::check('passwordbaru456', $this->admin->fresh()->password));
        $this->assertFalse(Hash::check('password123', $this->admin->fresh()->password));
    }

    public function test_password_change_rejects_wrong_current_password_and_short_password(): void
    {
        $this->actingAs($this->admin)
            ->from('/admin/pengaturan')
            ->put('/admin/pengaturan/password', [
                'current_password' => 'salah',
                'password' => 'pendek',
                'password_confirmation' => 'pendek',
            ])
            ->assertSessionHasErrors(['current_password', 'password']);

        $this->assertTrue(Hash::check('password123', $this->admin->fresh()->password));
    }
}
