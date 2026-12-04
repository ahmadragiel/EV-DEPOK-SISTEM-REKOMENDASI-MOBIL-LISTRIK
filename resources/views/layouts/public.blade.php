<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="theme-color" content="#0B1F3A">
    <meta name="description" content="@yield('meta_description', 'EV Depok membantu warga Depok memilih mobil listrik terverifikasi dengan metode SAW berdasarkan anggaran, jarak tempuh, garansi kendaraan, layanan purna jual, dan waktu pengisian DC.')">
    <meta property="og:site_name" content="EV Depok">
    <meta property="og:type" content="website">
    <meta property="og:title" content="@yield('title', 'Rekomendasi mobil listrik Depok') | EV Depok">
    <meta property="og:description" content="@yield('meta_description', 'Sistem rekomendasi mobil listrik untuk Depok dengan data bersumber dan perhitungan SAW yang terbuka.')">
    <meta property="og:image" content="{{ asset('images/brand/ev-depok-logo.svg') }}">
    <meta name="twitter:card" content="summary_large_image">
    <title>@yield('title', 'EV Depok') | EV Depok</title>
    <link rel="icon" href="{{ asset('favicon.svg') }}" type="image/svg+xml">
    <link rel="apple-touch-icon" href="{{ asset('images/brand/ev-depok-symbol.svg') }}">
    @vite(['resources/css/app.scss', 'resources/js/app.js'])
</head>
<body class="site-body d-flex flex-column min-vh-100">
    <a class="skip-link" href="#konten-utama">Lewati ke konten utama</a>

    <nav class="navbar navbar-expand-lg navbar-ev" aria-label="Navigasi utama">
        <div class="container-ev">
            <a class="navbar-brand" href="{{ route('home') }}" aria-label="EV Depok, beranda">
                <img class="brand-logo" src="{{ asset('images/brand/ev-depok-logo.svg') }}" alt="EV Depok" width="203" height="54">
            </a>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navUtama" aria-controls="navUtama" aria-expanded="false" aria-label="Buka navigasi">
                <i class="bi bi-list" aria-hidden="true"></i>
                <span>Menu</span>
            </button>

            <div class="collapse navbar-collapse" id="navUtama">
                <ul class="navbar-nav ms-auto align-items-lg-center gap-lg-1">
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}" @if (request()->routeIs('home')) aria-current="page" @endif>Beranda</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('katalog.*', 'mobil.*') ? 'active' : '' }}" href="{{ route('katalog.index') }}" @if (request()->routeIs('katalog.*', 'mobil.*')) aria-current="page" @endif>Katalog</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('rekomendasi.*') ? 'active' : '' }}" href="{{ route('rekomendasi.create') }}" @if (request()->routeIs('rekomendasi.*')) aria-current="page" @endif>Rekomendasi</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('metode') ? 'active' : '' }}" href="{{ route('metode') }}" @if (request()->routeIs('metode')) aria-current="page" @endif>Metode SAW</a>
                    </li>
                    <li class="nav-item ms-lg-2">
                        <a class="nav-link nav-admin" href="{{ route('admin.dashboard') }}">
                            <i class="bi bi-shield-lock" aria-hidden="true"></i>Admin
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    @include('partials.flash')

    <main id="konten-utama" class="flex-grow-1">
        @yield('content')
    </main>

    <footer class="footer-ev">
        <div class="container-ev">
            <div class="footer-grid">
                <div class="footer-brand-col">
                    <a class="footer-brand" href="{{ route('home') }}" aria-label="EV Depok, beranda">
                        <span class="brand-plate">
                            <img class="footer-logo" src="{{ asset('images/brand/ev-depok-logo.svg') }}" alt="EV Depok" width="180" height="48">
                        </span>
                    </a>
                    <p>Alat bantu keputusan untuk warga Depok. Nilai dan peringkat dihitung dari kriteria yang bobotnya dapat diperiksa, dengan data yang bersumber dari produsen atau distributor resmi.</p>
                    <p class="mb-0">Selalu periksa harga, ketersediaan, dan ketentuan resmi terbaru sebelum membeli.</p>
                </div>
                <div>
                    <h3>Jelajahi</h3>
                    <ul>
                        <li><a href="{{ route('katalog.index') }}">Katalog mobil</a></li>
                        <li><a href="{{ route('rekomendasi.create') }}">Mulai rekomendasi</a></li>
                        <li><a href="{{ route('metode') }}">Metode SAW</a></li>
                    </ul>
                </div>
                <div>
                    <h3>Untuk pengelola</h3>
                    <ul>
                        <li><a href="{{ route('admin.login') }}">Masuk administrator</a></li>
                        <li><a href="{{ route('metode') }}#perhitungan">Contoh perhitungan</a></li>
                        <li><a href="{{ route('home') }}#batasan">Batasan data</a></li>
                    </ul>
                </div>
            </div>
            <div class="footer-bottom">
                <span>&copy; {{ date('Y') }} EV Depok. Proyek akademik RPL.</span>
                <span>Tanpa akun pembeli. Tanpa data pribadi yang disimpan.</span>
            </div>
        </div>
    </footer>
</body>
</html>
