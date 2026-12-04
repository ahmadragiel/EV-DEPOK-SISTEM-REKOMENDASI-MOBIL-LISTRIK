<?php

namespace App\Console\Commands;

use App\Models\Admin;
use Illuminate\Console\Command;

class CreateAdmin extends Command
{
    protected $signature = 'admin:create
                            {--nama= : Nama administrator}
                            {--username= : Username administrator}';

    protected $description = 'Membuat akun administrator pertama dengan password yang Anda tentukan sendiri';

    public function handle(): int
    {
        $nama = trim((string) ($this->option('nama') ?: $this->ask('Nama administrator')));
        $username = trim((string) ($this->option('username') ?: $this->ask('Username administrator')));

        if ($nama === '' || $username === '') {
            $this->error('Nama dan username wajib diisi.');

            return self::FAILURE;
        }

        if (! preg_match('/^[A-Za-z0-9._-]+$/', $username)) {
            $this->error('Username hanya boleh berisi huruf, angka, titik, garis bawah, atau tanda hubung.');

            return self::FAILURE;
        }

        if (Admin::query()->where('username', $username)->exists()) {
            $this->error('Username sudah digunakan. Pilih username lain.');

            return self::FAILURE;
        }

        $password = (string) $this->secret('Password (minimal 8 karakter)');
        $confirmation = (string) $this->secret('Ulangi password');

        if (strlen($password) < 8) {
            $this->error('Password minimal 8 karakter.');

            return self::FAILURE;
        }

        if ($password !== $confirmation) {
            $this->error('Konfirmasi password tidak sama.');

            return self::FAILURE;
        }

        $admin = Admin::create([
            'nama' => $nama,
            'username' => $username,
            'password' => $password,
        ]);

        $this->info("Administrator {$admin->username} berhasil dibuat. Simpan password Anda di tempat aman.");

        return self::SUCCESS;
    }
}
