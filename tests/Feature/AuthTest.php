<?php

namespace Tests\Feature;

use App\Models\Admin;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;
use Tests\TestCase;

class AuthTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): Admin
    {
        return Admin::factory()->create([
            'nama' => 'Admin Pengujian',
            'username' => 'adminuji',
            'password' => 'password123',
        ]);
    }

    public function test_login_page_is_available_for_guests(): void
    {
        $this->get('/admin/login')
            ->assertOk()
            ->assertSee('Masuk administrator')
            ->assertSee('Username')
            ->assertSee('Password');
    }

    public function test_admin_can_login_with_valid_credentials(): void
    {
        $admin = $this->admin();

        $response = $this->post('/admin/login', [
            'username' => 'adminuji',
            'password' => 'password123',
        ]);

        $response->assertRedirect(route('admin.dashboard'));
        $this->assertAuthenticatedAs($admin);
        $this->assertNotNull($admin->fresh()->last_login_at);
    }

    public function test_invalid_credentials_are_rejected_without_authentication(): void
    {
        $this->admin();

        $response = $this->from('/admin/login')->post('/admin/login', [
            'username' => 'adminuji',
            'password' => 'password-salah',
        ]);

        $response->assertRedirect('/admin/login');
        $response->assertSessionHasErrors('username');
        $this->assertGuest();
    }

    public function test_login_is_throttled_after_five_failed_attempts(): void
    {
        $this->admin();

        for ($attempt = 0; $attempt < 5; $attempt++) {
            $this->post('/admin/login', [
                'username' => 'adminuji',
                'password' => 'password-salah',
            ])->assertSessionHasErrors('username');
        }

        $response = $this->post('/admin/login', [
            'username' => 'adminuji',
            'password' => 'password123',
        ]);

        $response->assertSessionHasErrors('username');
        $this->assertGuest();
        $this->assertStringContainsString(
            'Terlalu banyak percobaan masuk',
            session('errors')->first('username')
        );

        RateLimiter::clear('adminuji|127.0.0.1');
    }

    public function test_authenticated_admin_is_redirected_away_from_login_page(): void
    {
        $this->actingAs($this->admin())
            ->get('/admin/login')
            ->assertRedirect();
    }

    public function test_guest_is_redirected_to_admin_login_from_protected_pages(): void
    {
        foreach ([
            '/admin',
            '/admin/mobil',
            '/admin/mobil/create',
            '/admin/kriteria',
            '/admin/subkriteria',
            '/admin/penilaian',
            '/admin/perhitungan',
            '/admin/riwayat',
            '/admin/pengaturan',
        ] as $path) {
            $this->get($path)->assertRedirect(route('admin.login'));
        }
    }

    public function test_admin_can_open_dashboard(): void
    {
        $this->actingAs($this->admin())
            ->get('/admin')
            ->assertOk()
            ->assertSee('Ringkasan kerja')
            ->assertSee('Admin Pengujian');
    }

    public function test_admin_can_logout(): void
    {
        $admin = $this->admin();

        $this->actingAs($admin)
            ->post('/admin/logout')
            ->assertRedirect(route('home'));

        $this->assertGuest();
    }

    public function test_password_is_stored_as_a_hash(): void
    {
        $admin = $this->admin();

        $this->assertNotSame('password123', $admin->password);
        $this->assertTrue(Hash::check('password123', $admin->password));
    }
}
