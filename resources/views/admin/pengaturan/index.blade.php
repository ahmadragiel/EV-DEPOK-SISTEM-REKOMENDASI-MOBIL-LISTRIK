@extends('layouts.admin')

@section('title', 'Pengaturan akun')
@section('page-title', 'Pengaturan akun')

@section('content')
    @php use App\Support\Format; @endphp

    <div class="admin-page-head">
        <div>
            <h1>Pengaturan akun</h1>
            <p>Perbarui nama, username, dan password administrator. Tidak ada pendaftaran akun publik.</p>
        </div>
    </div>

    <div class="row g-3">
        <div class="col-xl-6">
            <div class="admin-card">
                <div class="admin-card-head">
                    <div>
                        <h2>Profil administrator</h2>
                        <p>Nama tampil di panel, username dipakai untuk masuk.</p>
                    </div>
                </div>

                <form method="POST" action="{{ route('admin.pengaturan.profil') }}" data-loading-form>
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label class="form-label" for="nama">Nama</label>
                        <input class="form-control @error('nama') is-invalid @enderror" type="text" id="nama" name="nama" value="{{ old('nama', $admin->nama) }}" maxlength="100" required>
                        @error('nama')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label" for="username">Username</label>
                        <input class="form-control @error('username') is-invalid @enderror" type="text" id="username" name="username" value="{{ old('username', $admin->username) }}" maxlength="50" required>
                        @error('username')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="form-actions">
                        <button class="btn btn-primary" type="submit" data-loading-label="Menyimpan profil...">Simpan profil</button>
                    </div>
                </form>
            </div>
        </div>

        <div class="col-xl-6">
            <div class="admin-card mb-3">
                <div class="admin-card-head">
                    <div>
                        <h2>Ubah password</h2>
                        <p>Minimal 8 karakter. Gunakan password yang tidak dipakai di layanan lain.</p>
                    </div>
                </div>

                <form method="POST" action="{{ route('admin.pengaturan.password') }}" data-loading-form>
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label class="form-label" for="current_password">Password saat ini</label>
                        <input class="form-control @error('current_password') is-invalid @enderror" type="password" id="current_password" name="current_password" autocomplete="current-password" required>
                        @error('current_password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label" for="password">Password baru</label>
                        <input class="form-control @error('password') is-invalid @enderror" type="password" id="password" name="password" autocomplete="new-password" required>
                        @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label" for="password_confirmation">Ulangi password baru</label>
                        <input class="form-control" type="password" id="password_confirmation" name="password_confirmation" autocomplete="new-password" required>
                    </div>

                    <div class="form-actions">
                        <button class="btn btn-primary" type="submit" data-loading-label="Mengubah password...">Ubah password</button>
                    </div>
                </form>
            </div>

            <div class="admin-card">
                <div class="admin-card-head">
                    <div>
                        <h2>Informasi akun</h2>
                        <p>Data sesi dan akses.</p>
                    </div>
                </div>

                <table class="spec-table mb-0">
                    <tbody>
                        <tr>
                            <th scope="row">Username</th>
                            <td>{{ $admin->username }}</td>
                        </tr>
                        <tr>
                            <th scope="row">Login terakhir</th>
                            <td>{{ $admin->last_login_at ? Format::tanggalWaktu($admin->last_login_at) : 'Belum tercatat' }}</td>
                        </tr>
                        <tr>
                            <th scope="row">Peran</th>
                            <td>Administrator</td>
                        </tr>
                    </tbody>
                </table>

                <form method="POST" action="{{ route('admin.logout') }}" class="mt-3">
                    @csrf
                    <button class="btn btn-outline-danger" type="submit">
                        <i class="bi bi-box-arrow-right" aria-hidden="true"></i>
                        Keluar dari akun
                    </button>
                </form>
            </div>
        </div>
    </div>
@endsection
