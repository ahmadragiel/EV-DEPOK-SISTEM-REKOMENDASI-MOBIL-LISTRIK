<?php

namespace Tests\Feature;

use App\Models\Admin;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AdminCreateCommandTest extends TestCase
{
    use RefreshDatabase;

    public function test_command_creates_an_admin_with_a_hashed_password(): void
    {
        $this->artisan('admin:create', [
            '--nama' => 'Admin Perintah',
            '--username' => 'adminperintah',
        ])
            ->expectsQuestion('Password (minimal 8 karakter)', 'rahasia123')
            ->expectsQuestion('Ulangi password', 'rahasia123')
            ->expectsOutput('Administrator adminperintah berhasil dibuat. Simpan password Anda di tempat aman.')
            ->assertSuccessful();

        $admin = Admin::query()->where('username', 'adminperintah')->firstOrFail();

        $this->assertSame('Admin Perintah', $admin->nama);
        $this->assertNotSame('rahasia123', $admin->password);
        $this->assertTrue(Hash::check('rahasia123', $admin->password));
    }

    public function test_command_rejects_short_password(): void
    {
        $this->artisan('admin:create', [
            '--nama' => 'Admin Pendek',
            '--username' => 'adminpendek',
        ])
            ->expectsQuestion('Password (minimal 8 karakter)', 'pendek')
            ->expectsQuestion('Ulangi password', 'pendek')
            ->expectsOutput('Password minimal 8 karakter.')
            ->assertFailed();

        $this->assertDatabaseMissing('admins', ['username' => 'adminpendek']);
    }

    public function test_command_rejects_mismatched_password_confirmation(): void
    {
        $this->artisan('admin:create', [
            '--nama' => 'Admin Beda',
            '--username' => 'adminbeda',
        ])
            ->expectsQuestion('Password (minimal 8 karakter)', 'rahasia123')
            ->expectsQuestion('Ulangi password', 'rahasia456')
            ->expectsOutput('Konfirmasi password tidak sama.')
            ->assertFailed();

        $this->assertDatabaseMissing('admins', ['username' => 'adminbeda']);
    }

    public function test_command_rejects_duplicate_username(): void
    {
        Admin::factory()->create(['username' => 'sudahada']);

        $this->artisan('admin:create', [
            '--nama' => 'Admin Duplikat',
            '--username' => 'sudahada',
        ])
            ->expectsOutput('Username sudah digunakan. Pilih username lain.')
            ->assertFailed();
    }

    public function test_command_rejects_invalid_username(): void
    {
        $this->artisan('admin:create', [
            '--nama' => 'Admin Spasi',
            '--username' => 'nama dengan spasi',
        ])
            ->expectsOutput('Username hanya boleh berisi huruf, angka, titik, garis bawah, atau tanda hubung.')
            ->assertFailed();
    }
}
