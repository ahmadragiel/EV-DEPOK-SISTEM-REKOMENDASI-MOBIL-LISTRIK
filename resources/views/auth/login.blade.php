<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="robots" content="noindex, nofollow">
    <meta name="theme-color" content="#0B1F3A">
    <title>Masuk administrator | EV Depok</title>
    <link rel="icon" href="{{ asset('favicon.svg') }}" type="image/svg+xml">
    <link rel="apple-touch-icon" href="{{ asset('images/brand/ev-depok-symbol.svg') }}">
    @vite(['resources/css/app.scss', 'resources/js/app.js'])
</head>
<body>
    <a class="skip-link" href="#konten-utama">Lewati ke konten utama</a>
    <main class="auth-page" id="konten-utama">
        <section class="auth-brand" aria-labelledby="judul-brand">
            <div class="auth-brand-top">
                <span class="brand-plate">
                    <img class="auth-logo" src="{{ asset('images/brand/ev-depok-logo.svg') }}" alt="EV Depok" width="195" height="52">
                </span>
            </div>
            <div>
                <span class="eyebrow on-dark">Panel administrator</span>
                <h1 id="judul-brand">Ruang kerja pengelola data.</h1>
                <p>Kelola kendaraan, galeri, sumber data, kriteria, dan penilaian. Jalankan perhitungan SAW dari data yang sudah diperiksa, lalu tinjau riwayatnya.</p>
            </div>
            <div class="auth-lead">
                <i class="bi bi-shield-lock" aria-hidden="true"></i>
                <div>
                    <strong>Akses terbatas.</strong> Tidak ada pendaftaran akun publik. Setiap perubahan data tercatat pada riwayat rekomendasi.
                </div>
            </div>
            <p class="auth-brand-foot mb-0">&copy; {{ date('Y') }} EV Depok. Proyek akademik RPL.</p>
        </section>

        <section class="auth-form-wrap">
            <div class="auth-form">
                <span class="eyebrow">Masuk</span>
                <h2>Masuk administrator</h2>
                <p>Gunakan akun yang dibuat melalui perintah <code>php artisan admin:create</code>.</p>

                @if ($errors->any())
                    <div class="alert alert-danger" role="alert">
                        <div class="d-flex align-items-start gap-2">
                            <i class="bi bi-exclamation-octagon-fill mt-1" aria-hidden="true"></i>
                            <div>
                                <strong>Masuk belum berhasil.</strong>
                                <ul class="mb-0 mt-1 ps-3">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        </div>
                    </div>
                @endif

                <form method="POST" action="{{ route('admin.login.store') }}" data-loading-form>
                    @csrf
                    <div class="mb-3">
                        <label class="form-label" for="username">Username</label>
                        <input class="form-control @error('username') is-invalid @enderror" type="text" id="username" name="username" value="{{ old('username') }}" autocomplete="username" required autofocus>
                        @error('username')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label" for="password">Password</label>
                        <div class="input-group">
                            <input class="form-control @error('password') is-invalid @enderror" type="password" id="password" name="password" autocomplete="current-password" required>
                            <button class="btn btn-outline-secondary" type="button" data-toggle-password="#password" aria-label="Tampilkan password" aria-pressed="false">
                                <i class="bi bi-eye" aria-hidden="true"></i>
                            </button>
                        </div>
                        @error('password')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-check mb-3">
                        <input class="form-check-input" type="checkbox" id="remember" name="remember" value="1" {{ old('remember') ? 'checked' : '' }}>
                        <label class="form-check-label" for="remember">Ingat saya di perangkat ini</label>
                    </div>

                    <button class="btn btn-primary w-100" type="submit" data-loading-label="Memeriksa akun...">
                        <i class="bi bi-box-arrow-in-right" aria-hidden="true"></i>
                        Masuk
                    </button>
                </form>

                <a class="auth-back" href="{{ route('home') }}">
                    <i class="bi bi-arrow-left" aria-hidden="true"></i>
                    Kembali ke situs publik
                </a>
            </div>
        </section>
    </main>
</body>
</html>
